@extends('layouts.app')

@section('scripts')
  <script src="https://cdn.jsdelivr.net/npm/@mediapipe/camera_utils/camera_utils.js" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/@mediapipe/drawing_utils/drawing_utils.js" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/@mediapipe/pose/pose.js" crossorigin="anonymous"></script>
@endsection

@section('content')
<div class="card">
  <h2 style="margin-bottom: 1rem;">GymHomies Workout Engine</h2>

  <label for="exercise-select">Select Target Exercise:</label>
  <select id="exercise-select" onchange="resetTracker()">
    <option value="Dumbbell Curl">Dumbbell Curl</option>
    <option value="Shoulder Press">Shoulder Press</option>
    <option value="Squat">Squat</option>
  </select>

  <div style="position: relative; width: 640px; height: 480px; margin: 0 auto 1.5rem auto;">
    <video id="input_video" width="640" height="480" autoplay style="display:none;"></video>
    <canvas id="output_canvas" width="640" height="480"></canvas>
  </div>

  <div style="display: flex; justify-content: space-around; background: #2a2a2a; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
    <div>Joint Angle: <span id="angle_display" style="color: var(--primary); font-weight: bold;">0</span>°</div>
    <div>Reps Completed: <span id="rep_counter" style="color: var(--primary); font-weight: bold;">0</span></div>
  </div>

  <div style="text-align: center;">
    <button id="start-btn" class="btn" onclick="startSession()">Start Camera</button>
    <button id="stop-btn" class="btn btn-danger" style="display:none;" onclick="stopAndSaveSession()">Finish & Save Session</button>
  </div>
</div>

<script>
  let cameraStream = null;
  let repCount = 0;
  let stage = "down";

  function calculateAngle(p1, p2, p3) {
    const v1 = { x: p1.x - p2.x, y: p1.y - p2.y };
    const v2 = { x: p3.x - p2.x, y: p3.y - p2.y };
    const dot = (v1.x * v2.x) + (v1.y * v2.y);
    const mag1 = Math.sqrt(v1.x**2 + v1.y**2);
    const mag2 = Math.sqrt(v2.x**2 + v2.y**2);
    if (mag1 * mag2 === 0) return 0;
    return Math.round(Math.acos(Math.max(-1, Math.min(1, dot / (mag1 * mag2)))) * (180 / Math.PI));
  }

  function resetTracker() {
    repCount = 0;
    stage = "down";
    document.getElementById('rep_counter').innerText = 0;
  }

  const videoElement = document.getElementById('input_video');
  const canvasElement = document.getElementById('output_canvas');
  const canvasCtx = canvasElement.getContext('2d');

  const pose = new Pose({
    locateFile: (file) => `https://cdn.jsdelivr.net/npm/@mediapipe/pose/${file}`
  });

  pose.setOptions({ modelComplexity: 1, smoothLandmarks: true, minDetectionConfidence: 0.5 });

  pose.onResults((results) => {
    canvasCtx.save();
    canvasCtx.clearRect(0, 0, canvasElement.width, canvasElement.height);
    canvasCtx.drawImage(results.image, 0, 0, canvasElement.width, canvasElement.height);

    if (results.poseLandmarks) {
      const selected = document.getElementById('exercise-select').value;
      let angle = 0;

      if (selected === "Dumbbell Curl") {
        angle = calculateAngle(results.poseLandmarks[12], results.poseLandmarks[14], results.poseLandmarks[16]);
        if (angle > 160) stage = "down";
        if (angle < 40 && stage === "down") { stage = "up"; repCount++; }
      } else if (selected === "Shoulder Press") {
        angle = calculateAngle(results.poseLandmarks[24], results.poseLandmarks[12], results.poseLandmarks[14]);
        if (angle < 80) stage = "down";
        if (angle > 150 && stage === "down") { stage = "up"; repCount++; }
      } else if (selected === "Squat") {
        angle = calculateAngle(results.poseLandmarks[24], results.poseLandmarks[26], results.poseLandmarks[28]);
        if (angle > 160) stage = "up";
        if (angle < 90 && stage === "up") { stage = "down"; repCount++; }
      }

      document.getElementById('angle_display').innerText = angle;
      document.getElementById('rep_counter').innerText = repCount;

      drawConnectors(canvasCtx, results.poseLandmarks, POSE_CONNECTIONS, { color: '#00FF00', lineWidth: 3 });
      drawLandmarks(canvasCtx, results.poseLandmarks, { color: '#FFF', fillColor: '#00FF00', radius: 3 });
    }
    canvasCtx.restore();
  });

  function startSession() {
    document.getElementById('start-btn').style.display = 'none';
    document.getElementById('stop-btn').style.display = 'inline-block';

    cameraStream = new Camera(videoElement, {
      onFrame: async () => { await pose.send({ image: videoElement }); },
      width: 640, height: 480
    });
    cameraStream.start();
  }

  function stopAndSaveSession() {
    if (cameraStream) cameraStream.stop();

    const selectedExercise = document.getElementById('exercise-select').value;
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    fetch("{{ route('workout.save') }}", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "X-CSRF-TOKEN": csrfToken
      },
      body: JSON.stringify({
        exercise_type: selectedExercise,
        reps: repCount
      })
    })
    .then(res => res.json())
    .then(data => {
      alert(data.message);
      window.location.href = "{{ route('dashboard') }}";
    });
  }
</script>
@endsection
