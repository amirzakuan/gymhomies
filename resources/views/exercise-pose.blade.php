@extends('app')

@section('content')
<div class="card">
  <h2>Real-Time Exercise Form Analyzer</h2>

  <div style="margin-bottom: 1.5rem; text-align: center;">
    <label for="exercise-select" style="font-weight: bold; margin-right: 0.5rem;">Target Exercise:</label>
    <select id="exercise-select" onchange="resetTracker(); updateDumbbellWeightVisibility();" style="padding: 0.5rem 1rem; border-radius: 4px; background: #2a2a2a; color: #fff; border: 1px solid #444;">
      <option value="Bicep Curl">Bicep Curl</option>
      <option value="Shoulder Press">Shoulder Press</option>
      <option value="Squat">Squat</option>
    </select>
  </div>

  <div id="dumbbell-weight-group" style="max-width: 24rem; margin: 0 auto 1rem;">
    <label for="dumbbell-weight" style="font-weight: bold;">Dumbbell weight (lbs)</label>
    <input id="dumbbell-weight" type="number" min="0.01" max="999999.99" step="0.01" inputmode="decimal" placeholder="Optional">
  </div>

  <div style="position: relative; width: 640px; height: 480px; margin: 0 auto;">
    <video id="webcam" width="640" height="480" autoplay style="display:none;"></video>
    <canvas id="output_canvas" width="640" height="480"></canvas>
  </div>

  <div style="margin-top: 1rem; text-align: center;">
    <p>Angle: <span id="angle-val" style="color: #00FF00; font-weight: bold;">0</span>°</p>
    <p>Reps: <span id="rep-val" style="color: #00FF00; font-weight: bold;">0</span></p>
    <p>Form accuracy: <span id="accuracy-val" style="color: #00FF00; font-weight: bold;">--</span></p>
    <p style="color: #aaa; font-size: 0.9rem;">
      Angle match: <span id="angle-score">--</span>%
      &nbsp;|&nbsp; Range: <span id="range-score">--</span>%
      &nbsp;|&nbsp; Posture: <span id="posture-score">--</span>%
    </p>
    <p style="color: #aaa; font-size: 0.8rem;">
      Target endpoints: curl 30° flexed / 170° extended; press 30° lowered / 170° overhead;
      squat 90° depth / 170° standing.
      Score weights: angle 45%, range 35%, posture 20%.
    </p>
    <p id="feedback" style="color: yellow; font-weight: bold;">Get into position...</p>
  </div>

  <div style="text-align: center; margin-top: 1rem;">
    <button onclick="startCamera()" class="btn">Start Session</button>
    <button onclick="saveSession()" class="btn btn-danger">Finish & Save</button>
  </div>
</div>

@vite('resources/js/app.js')
<script src="https://cdn.jsdelivr.net/npm/@mediapipe/camera_utils/camera_utils.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/@mediapipe/pose/pose.js" crossorigin="anonymous"></script>

<script>
  let repCount = 0;
  let stage = "down";
  let camera = null;
  let minimumObservedAngle = null;
  let maximumObservedAngle = null;

  // Calculate 2D angle between three keypoints
  function getAngle(p1, p2, p3) {
    const radians = Math.atan2(p3.y - p2.y, p3.x - p2.x) - Math.atan2(p1.y - p2.y, p1.x - p2.x);
    let angle = Math.abs((radians * 180.0) / Math.PI);
    if (angle > 180.0) angle = 360 - angle;
    return Math.round(angle);
  }

  function resetTracker() {
    repCount = 0;
    stage = "down";
    minimumObservedAngle = null;
    maximumObservedAngle = null;
    document.getElementById('rep-val').innerText = 0;
    document.getElementById('angle-val').innerText = 0;
    document.getElementById('accuracy-val').innerText = "--";
    document.getElementById('angle-score').innerText = "--";
    document.getElementById('range-score').innerText = "--";
    document.getElementById('posture-score').innerText = "--";
    document.getElementById('feedback').innerText = "Switched exercise. Get into position!";
  }

  function isVisible(landmark) {
    return landmark && landmark.visibility >= 0.5;
  }

  function updateDumbbellWeightVisibility() {
    const usesDumbbells = document.getElementById('exercise-select').value !== "Squat";
    document.getElementById('dumbbell-weight-group').hidden = !usesDumbbells;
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
        const landmarks = results.poseLandmarks;
        const selectedExercise = document.getElementById('exercise-select').value;
        let angle = 0;
        let postureAngle = null;

        // ----------------------------------------------------
        // 1. DYNAMIC EXERCISE LOGIC
        // ----------------------------------------------------
        if (selectedExercise === "Bicep Curl") {
          // Right Arm: Shoulder (12), Elbow (14), Wrist (16)
          const shoulder = landmarks[12];
          const elbow = landmarks[14];
          const wrist = landmarks[16];

          const hip = landmarks[24];
          if ([shoulder, elbow, wrist, hip].every(isVisible)) {
            angle = getAngle(shoulder, elbow, wrist);
            postureAngle = getAngle(hip, shoulder, elbow);
            if (angle > 160) {
              stage = "down";
              document.getElementById('feedback').innerText = "Curl up!";
            }
            if (angle < 40 && stage === "down") {
              stage = "up";
              repCount++;
              document.getElementById('feedback').innerText = "Good curl! Lower down slowly.";
            }
          }

        } else if (selectedExercise === "Shoulder Press") {
          // Right Side: Hip (24), Shoulder (12), Elbow (14)
          const hip = landmarks[24];
          const shoulder = landmarks[12];
          const elbow = landmarks[14];

          const knee = landmarks[26];
          if ([hip, shoulder, elbow, knee].every(isVisible)) {
            angle = getAngle(hip, shoulder, elbow);
            postureAngle = getAngle(shoulder, hip, knee);
            if (angle < 80) {
              stage = "down";
              document.getElementById('feedback').innerText = "Press up overhead!";
            }
            if (angle > 150 && stage === "down") {
              stage = "up";
              repCount++;
              document.getElementById('feedback').innerText = "Great lock out! Lower back down.";
            }
          }

        } else if (selectedExercise === "Squat") {
          // Right Leg: Hip (24), Knee (26), Ankle (28)
          const hip = landmarks[24];
          const knee = landmarks[26];
          const ankle = landmarks[28];

          const shoulder = landmarks[12];
          if ([hip, knee, ankle, shoulder].every(isVisible)) {
            angle = getAngle(hip, knee, ankle);
            postureAngle = getAngle(shoulder, hip, knee);
            if (angle > 160) {
              stage = "up";
              document.getElementById('feedback').innerText = "Squat down!";
            }
            if (angle < 90 && stage === "up") {
              stage = "down";
              repCount++;
              document.getElementById('feedback').innerText = "Good depth! Drive up.";
            }
          }
        }

        // Update HUD
        document.getElementById('rep-val').innerText = repCount;

        if (postureAngle !== null) {
          minimumObservedAngle = minimumObservedAngle === null
            ? angle
            : Math.min(minimumObservedAngle, angle);
          maximumObservedAngle = maximumObservedAngle === null
            ? angle
            : Math.max(maximumObservedAngle, angle);

          const score = window.calculateFormAccuracy({
            exercise: selectedExercise,
            angle,
            minimumObservedAngle,
            maximumObservedAngle,
            postureAngle,
          });

          document.getElementById('angle-val').innerText = angle;
          const accuracyElement = document.getElementById('accuracy-val');
          accuracyElement.innerText = `${score.accuracy}%`;
          accuracyElement.style.color = score.accuracy >= 80
            ? '#00FF00'
            : score.accuracy >= 60 ? '#ffcc00' : '#ff3333';
          document.getElementById('angle-score').innerText = score.angle;
          document.getElementById('range-score').innerText = score.range;
          document.getElementById('posture-score').innerText = score.posture;

          if (score.posture < 70) {
            document.getElementById('feedback').innerText = selectedExercise === "Bicep Curl"
              ? "Keep your upper arm still; avoid swinging."
              : "Keep your torso upright.";
          } else if (score.range < 70) {
            document.getElementById('feedback').innerText = selectedExercise === "Squat"
              ? "Increase squat depth and stand fully to complete the range."
              : "Move through a fuller range of motion.";
          } else if (score.angle < 70) {
            document.getElementById('feedback').innerText = "Move closer to the target joint angle.";
          } else {
            document.getElementById('feedback').innerText = "Good form. Keep the movement controlled.";
          }
        } else {
          document.getElementById('feedback').innerText = "Move fully into view to score your form.";
        }

        // ----------------------------------------------------
        // 2. SKELETON RENDERING
        // ----------------------------------------------------
        const connections = [
          [11, 12], [12, 14], [14, 16], // Right Arm
          [11, 13], [13, 15],           // Left Arm
          [12, 24], [11, 23], [23, 24], // Torso
          [24, 26], [26, 28],           // Right Leg
          [23, 25], [25, 27]            // Left Leg
        ];

        // Draw bone connections
        connections.forEach(([start, end]) => {
          const p1 = landmarks[start];
          const p2 = landmarks[end];
          if (p1 && p2 && p1.visibility > 0.5 && p2.visibility > 0.5) {
            canvasCtx.strokeStyle = '#00FF00';
            canvasCtx.lineWidth = 3;
            canvasCtx.beginPath();
            canvasCtx.moveTo(p1.x * canvasElement.width, p1.y * canvasElement.height);
            canvasCtx.lineTo(p2.x * canvasElement.width, p2.y * canvasElement.height);
            canvasCtx.stroke();
          }
        });

        // Draw joint points
        landmarks.forEach((landmark) => {
          if (landmark.visibility > 0.5) {
            canvasCtx.fillStyle = '#00FF00';
            canvasCtx.beginPath();
            canvasCtx.arc(
              landmark.x * canvasElement.width,
              landmark.y * canvasElement.height,
              5, 0, 2 * Math.PI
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
    } catch (error) {
      console.error('Failed to start camera:', error);
      document.getElementById('feedback').innerText = "Camera error: " + error.message;
      alert('Camera error: Make sure you allow camera access.\n' + error.message);
    }
  }

  // Send completed metrics to Laravel backend
  function saveSession() {
    if (repCount === 0) {
      alert('No reps detected! Please complete some exercises first.');
      return;
    }

    const selectedExercise = document.getElementById('exercise-select').value;
    const dumbbellWeightInput = document.getElementById('dumbbell-weight');
    const dumbbellWeight = dumbbellWeightInput.value === ''
      ? null
      : Number(dumbbellWeightInput.value);

    if (selectedExercise !== "Squat" && !dumbbellWeightInput.checkValidity()) {
      dumbbellWeightInput.reportValidity();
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
        exercise_name: selectedExercise + ' (AI Detected)',
        sets: 1,
        reps: repCount,
        weight: selectedExercise === "Squat" ? null : dumbbellWeight,
        notes: 'Tracked via MediaPipe pose detection camera'
      })
    })
    .then(res => {
      if (!res.ok) throw new Error(`HTTP error! status: ${res.status}`);
      return res.json();
    })
    .then(data => {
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
