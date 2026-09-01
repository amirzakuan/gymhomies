@extends('app')

@section('content')
<div class="card">
  <h2>Real-Time Exercise Form Analyzer</h2>

  <!-- Webcam Feed & Skeleton Rendering Canvas -->
  <div style="position: relative; width: 640px; height: 480px; margin: 0 auto;">
    <video id="webcam" width="640" height="480" autoplay style="display:none;"></video>
    <canvas id="output_canvas" width="640" height="480"></canvas>
  </div>

  <!-- Real-time HUD -->
  <div style="margin-top: 1rem; text-align: center;">
    <p>Angle: <span id="angle-val">0</span>°</p>
    <p>Reps: <span id="rep-val">0</span></p>
    <p id="feedback" style="color: yellow; font-weight: bold;">Get into position...</p>
  </div>

  <button onclick="startCamera()" class="btn">Start Session</button>
  <button onclick="saveSession()" class="btn btn-danger">Finish & Save</button>
</div>

<!-- Load MediaPipe Pose via CDN -->
<script src="https://cdn.jsdelivr.net/npm/@mediapipe/camera_utils/camera_utils.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/@mediapipe/pose/pose.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/@mediapipe/drawing_utils/drawing_utils.js" crossorigin="anonymous"></script>

<script>
  let repCount = 0;
  let stage = "down";
  let camera = null;

  // Calculate 2D angle between three keypoints (e.g. shoulder, elbow, wrist)
  function getAngle(p1, p2, p3) {
    const radians = Math.atan2(p3.y - p2.y, p3.x - p2.x) - Math.atan2(p1.y - p2.y, p1.x - p2.x);
    let angle = Math.abs((radians * 180.0) / Math.PI);
    if (angle > 180.0) angle = 360 - angle;
    return Math.round(angle);
  }

  const videoElement = document.getElementById('webcam');
  const canvasElement = document.getElementById('output_canvas');
  const canvasCtx = canvasElement.getContext('2d');

  // Create pose detector with MediaPipe
  const pose = new Pose({
    locateFile: (file) => `https://cdn.jsdelivr.net/npm/@mediapipe/pose/${file}`
  });

  pose.setOptions({
    modelComplexity: 1,
    smoothLandmarks: true,
    minDetectionConfidence: 0.5,
    minTrackingConfidence: 0.5
  });

  // Handle pose detection results
  pose.onResults((results) => {
    canvasCtx.save();
    canvasCtx.clearRect(0, 0, canvasElement.width, canvasElement.height);

    // Draw the video frame
    if (results.image) {
      canvasCtx.drawImage(results.image, 0, 0, canvasElement.width, canvasElement.height);
    }

    if (results.poseLandmarks && results.poseLandmarks.length > 0) {
      try {
        // Get keypoints: Shoulder (11/12), Elbow (13/14), Wrist (15/16)
        // Using right arm: Shoulder(12), Elbow(14), Wrist(16)
        const shoulder = results.poseLandmarks[12];
        const elbow = results.poseLandmarks[14];
        const wrist = results.poseLandmarks[16];

        if (shoulder && elbow && wrist) {
          const angle = getAngle(shoulder, elbow, wrist);
          document.getElementById('angle-val').innerText = angle;

          // Simple Bicep Curl Form Logic
          if (angle > 160) {
            stage = "down";
            document.getElementById('feedback').innerText = "Curl up!";
          }
          if (angle < 40 && stage === "down") {
            stage = "up";
            repCount++;
            document.getElementById('rep-val').innerText = repCount;
            document.getElementById('feedback').innerText = "Good rep! Lower down slowly.";
          }
        }

        // Draw skeleton connections
        const connections = [
          [11, 12], [12, 14], [14, 16], // Left arm
          [11, 13], [13, 15] // Right arm (main focus)
        ];

        // Draw connections
        connections.forEach(([start, end]) => {
          const p1 = results.poseLandmarks[start];
          const p2 = results.poseLandmarks[end];
          if (p1.visibility > 0.5 && p2.visibility > 0.5) {
            canvasCtx.strokeStyle = '#00FF00';
            canvasCtx.lineWidth = 3;
            canvasCtx.beginPath();
            canvasCtx.moveTo(p1.x * canvasElement.width, p1.y * canvasElement.height);
            canvasCtx.lineTo(p2.x * canvasElement.width, p2.y * canvasElement.height);
            canvasCtx.stroke();
          }
        });

        // Draw keypoints
        results.poseLandmarks.forEach((landmark) => {
          if (landmark.visibility > 0.5) {
            canvasCtx.fillStyle = '#00FF00';
            canvasCtx.beginPath();
            canvasCtx.arc(
              landmark.x * canvasElement.width,
              landmark.y * canvasElement.height,
              5,
              0,
              2 * Math.PI
            );
            canvasCtx.fill();
          }
        });
      } catch (error) {
        console.error('Error processing pose landmarks:', error);
      }
    }
    canvasCtx.restore();
  });

  function startCamera() {
    try {
      console.log('Starting camera...');
      document.getElementById('feedback').innerText = "Camera starting...";

      camera = new Camera(videoElement, {
        onFrame: async () => {
          try {
            await pose.send({ image: videoElement });
          } catch (error) {
            console.error('Error sending frame to pose detector:', error);
          }
        },
        width: 640,
        height: 480
      });

      camera.start();
      document.getElementById('feedback').innerText = "Camera active! Get into position...";
      console.log('Camera started successfully');
    } catch (error) {
      console.error('Failed to start camera:', error);
      document.getElementById('feedback').innerText = "Camera error: " + error.message;
      alert('Camera error: Make sure you allow camera access.\n' + error.message);
    }
  }

  // Send completed metrics to Laravel backend
  function saveSession() {
    if (repCount === 0) {
      alert('No reps detected! Please do some exercises first.');
      return;
    }

    document.getElementById('feedback').innerText = "Saving workout...";

    fetch("{{ route('workout.save') }}", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "Accept": "application/json",
        "X-CSRF-TOKEN": "{{ csrf_token() }}"
      },
      body: JSON.stringify({
        exercise_name: 'Bicep Curl (AI Detected)',
        sets: 1,
        reps: repCount,
        notes: 'Detected via pose detection camera'
      })
    })
    .then(res => {
      console.log('Response status:', res.status);
      console.log('Response headers:', res.headers);
      if (!res.ok) {
        throw new Error(`HTTP error! status: ${res.status}`);
      }
      return res.json();
    })
    .then(data => {
      console.log('Response data:', data);
      if (data && data.status === 'success') {
        alert('Workout session saved successfully! ' + repCount + ' reps recorded.');
        window.location.href = "{{ route('dashboard') }}";
      } else {
        alert('Error saving workout: ' + (data.message || 'Unknown error'));
      }
    })
    .catch(err => {
      console.error('Fetch error:', err);
      document.getElementById('feedback').innerText = "Save failed!";
      alert('Failed to save workout: ' + err.message);
    });
  }
</script>
@endsection
