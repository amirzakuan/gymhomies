@extends('app')

@section('content')
<section class="card">
  <header class="page-heading">
    <div>
      <span class="note">Move with control</span>
      <h1>Form Analyzer</h1>
    </div>
  </header>

  <div class="camera-controls">
    <label class="f" for="exercise-select">Target Exercise
      <select id="exercise-select" onchange="resetTracker(); updateDumbbellWeightVisibility();">
      <option value="Bicep Curl">Bicep Curl</option>
      <option value="Shoulder Press">Shoulder Press</option>
      <option value="Squat">Squat</option>
      </select>
    </label>
  </div>

  <div id="dumbbell-weight-group" class="camera-weight">
    <label class="f" for="dumbbell-weight">Dumbbell weight (lbs) <small>Optional</small>
      <input id="dumbbell-weight" type="number" min="0.01" max="999999.99" step="0.01" inputmode="decimal" placeholder="Optional">
    </label>
  </div>

  <div class="camera-layout">
    <div>
      <div class="camera-stage">
        <video id="webcam" width="640" height="480" autoplay playsinline></video>
        <canvas id="output_canvas" width="640" height="480"></canvas>
        <span class="camera-chip">Angle <span id="angle-val">0</span>°</span>
        <span class="camera-chip reps">Reps <span id="rep-val">0</span></span>
        <span id="inference-status" class="camera-chip backend" role="status" aria-live="polite">GPU / CPU initializing</span>
      </div>
      <p id="feedback" class="camera-feedback" role="status" aria-live="polite">Get into position...</p>
      <p class="camera-privacy">Your video stays on this device. Camera footage isn't uploaded or stored; only your exercise, one set, reps, and optional weight are saved.</p>
    </div>

    <aside class="camera-stats" aria-label="Live workout metrics">
      <div><span class="lbl">Form Accuracy</span><p class="camera-metric"><span id="accuracy-val">--</span></p></div>
      <div><span class="lbl">Joint Angle</span><p class="camera-metric"><span id="angle-summary">0</span>°</p></div>
      <div><span class="lbl">Reps</span><p class="camera-metric"><span id="rep-summary">0</span></p></div>
      <div class="score-list" aria-label="Form scores">
        <div class="score-row"><span>Angle · 45%</span><div class="score-track"><span id="angle-bar" class="score-fill"></span></div><span><span id="angle-score">--</span>%</span></div>
        <div class="score-row"><span>Range · 35%</span><div class="score-track"><span id="range-bar" class="score-fill"></span></div><span><span id="range-score">--</span>%</span></div>
        <div class="score-row"><span>Posture · 20%</span><div class="score-track"><span id="posture-bar" class="score-fill"></span></div><span><span id="posture-score">--</span>%</span></div>
      </div>
      <p class="muted">Targets: curls 30°–170°, press 30°–170°, squat 90°–170°.</p>
    </aside>
  </div>

  <div class="actions camera-actions">
    <button onclick="startCamera()" class="btn pri" type="button">Start Session</button>
    <button onclick="saveSession()" class="btn dng" type="button">Finish &amp; Save</button>
  </div>
</section>

@vite('resources/js/app.js')
<script src="https://cdn.jsdelivr.net/npm/@mediapipe/camera_utils/camera_utils.js" crossorigin="anonymous"></script>

<script>
  let repCount = 0;
  let stage = "down";
  let camera = null;
  let poseLandmarker = null;
  let poseLandmarkerPromise = null;
  let minimumObservedAngle = null;
  let maximumObservedAngle = null;
  let inferenceBackend = "Pose model";
  let lastInferenceStatus = "";
  const tasksVisionVersion = "0.10.21";
  const poseModelUrl = "https://storage.googleapis.com/mediapipe-models/pose_landmarker/pose_landmarker_lite/float16/1/pose_landmarker_lite.task";

  function updateInferenceStatus(message) {
    if (message !== lastInferenceStatus) {
      document.getElementById('inference-status').innerText = message;
      lastInferenceStatus = message;
    }
  }

  async function initializePoseLandmarker() {
    if (poseLandmarkerPromise) {
      return poseLandmarkerPromise;
    }

    poseLandmarkerPromise = (async () => {
      const visionTasksUrl = `https://cdn.jsdelivr.net/npm/@mediapipe/tasks-vision@${tasksVisionVersion}/vision_bundle.mjs`;
      const wasmRootUrl = `https://cdn.jsdelivr.net/npm/@mediapipe/tasks-vision@${tasksVisionVersion}/wasm`;
      const { FilesetResolver, PoseLandmarker } = await import(visionTasksUrl);
      const vision = await FilesetResolver.forVisionTasks(wasmRootUrl);
      const options = {
        baseOptions: { modelAssetPath: poseModelUrl },
        runningMode: "VIDEO",
        numPoses: 1,
        minPoseDetectionConfidence: 0.5,
        minPosePresenceConfidence: 0.5,
        minTrackingConfidence: 0.5
      };

      try {
        poseLandmarker = await PoseLandmarker.createFromOptions(vision, {
          ...options,
          baseOptions: { ...options.baseOptions, delegate: "GPU" }
        });
        inferenceBackend = "GPU";
        updateInferenceStatus("GPU · waiting for pose");
      } catch (gpuError) {
        console.warn("GPU pose inference could not be initialized; using CPU instead.", gpuError);

        try {
          poseLandmarker = await PoseLandmarker.createFromOptions(vision, {
            ...options,
            baseOptions: { ...options.baseOptions, delegate: "CPU" }
          });
          inferenceBackend = "CPU";
          updateInferenceStatus("CPU fallback · waiting for pose");
        } catch (cpuError) {
          poseLandmarkerPromise = null;
          throw new Error(`Pose inference could not start on GPU or CPU: ${cpuError.message}`);
        }
      }

      return poseLandmarker;
    })();

    return poseLandmarkerPromise;
  }

  // Calculate 2D angle between three keypoints
  function getAngle(p1, p2, p3) {
    const radians = Math.atan2(p3.y - p2.y, p3.x - p2.x) - Math.atan2(p1.y - p2.y, p1.x - p2.x);
    let angle = Math.abs((radians * 180.0) / Math.PI);
    if (angle > 180.0) angle = 360 - angle;
    return Math.round(angle);
  }

  function resetTracker() {
    repCount = 0;
    stage = document.getElementById('exercise-select').value === "Shoulder Press"
      ? "up"
      : "down";
    minimumObservedAngle = null;
    maximumObservedAngle = null;
    document.getElementById('rep-val').innerText = 0;
    document.getElementById('rep-summary').innerText = 0;
    document.getElementById('angle-val').innerText = 0;
    document.getElementById('angle-summary').innerText = 0;
    document.getElementById('accuracy-val').innerText = "--";
    document.getElementById('angle-score').innerText = "--";
    document.getElementById('range-score').innerText = "--";
    document.getElementById('posture-score').innerText = "--";
    document.getElementById('angle-bar').style.width = "0%";
    document.getElementById('range-bar').style.width = "0%";
    document.getElementById('posture-bar').style.width = "0%";
    document.getElementById('feedback').innerText = "Switched exercise. Get into position!";
  }

  function isVisible(landmark) {
    return Boolean(
      landmark
      && Number.isFinite(landmark.x)
      && Number.isFinite(landmark.y)
      && (landmark.visibility == null || landmark.visibility >= 0.5)
    );
  }

  function getShoulderPressSide(landmarks) {
    const sides = [
      {
        shoulder: landmarks[11],
        elbow: landmarks[13],
        wrist: landmarks[15],
        hip: landmarks[23],
        knee: landmarks[25],
      },
      {
        shoulder: landmarks[12],
        elbow: landmarks[14],
        wrist: landmarks[16],
        hip: landmarks[24],
        knee: landmarks[26],
      },
    ];
    const visibleSides = sides.filter((side) =>
      [side.shoulder, side.elbow, side.wrist].every(isVisible)
    );

    return visibleSides.sort((first, second) =>
      [second.shoulder, second.elbow, second.wrist].reduce(
        (score, landmark) => score + (landmark.visibility ?? 1),
        0,
      ) - [first.shoulder, first.elbow, first.wrist].reduce(
        (score, landmark) => score + (landmark.visibility ?? 1),
        0,
      )
    )[0] ?? null;
  }

  function updateDumbbellWeightVisibility() {
    const usesDumbbells = document.getElementById('exercise-select').value !== "Squat";
    document.getElementById('dumbbell-weight-group').hidden = !usesDumbbells;
  }

  const videoElement = document.getElementById('webcam');
  const canvasElement = document.getElementById('output_canvas');
  const canvasCtx = canvasElement.getContext('2d');

  function handlePoseResults(results) {
    canvasCtx.save();
    canvasCtx.clearRect(0, 0, canvasElement.width, canvasElement.height);
    canvasCtx.drawImage(videoElement, 0, 0, canvasElement.width, canvasElement.height);

    const poseLandmarks = results.landmarks && results.landmarks[0];
    if (!poseLandmarks || poseLandmarks.length === 0) {
      updateInferenceStatus(`${inferenceBackend} · no pose detected`);
      document.getElementById('feedback').innerText = "No pose detected. Center yourself and keep the required joints in view.";
    } else {
      try {
        const landmarks = poseLandmarks;
        const selectedExercise = document.getElementById('exercise-select').value;
        const shoulderPressSide = selectedExercise === "Shoulder Press"
          ? getShoulderPressSide(landmarks)
          : null;
        const requiredLandmarkIndices = selectedExercise === "Bicep Curl"
          ? [12, 14, 16]
          : [24, 26, 28];
        const hasRequiredLandmarks = selectedExercise === "Shoulder Press"
          ? shoulderPressSide !== null
          : requiredLandmarkIndices.every((index) => isVisible(landmarks[index]));
        updateInferenceStatus(
          hasRequiredLandmarks
            ? `${inferenceBackend} · pose detected`
            : `${inferenceBackend} · move fully into view`
        );
        let angle = 0;
        let hasAngle = false;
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
          if ([shoulder, elbow, wrist].every(isVisible)) {
            angle = getAngle(shoulder, elbow, wrist);
            hasAngle = true;
            if (angle >= 140) {
              stage = "down";
              document.getElementById('feedback').innerText = "Curl up!";
            }
            if (angle <= 70 && stage === "down") {
              stage = "up";
              repCount++;
              document.getElementById('feedback').innerText = "Good curl! Lower down slowly.";
            }
          }
          if ([hip, shoulder, elbow].every(isVisible)) {
            postureAngle = getAngle(hip, shoulder, elbow);
          }

        } else if (selectedExercise === "Shoulder Press") {
          if (shoulderPressSide) {
            angle = getAngle(
              shoulderPressSide.shoulder,
              shoulderPressSide.elbow,
              shoulderPressSide.wrist,
            );
            hasAngle = true;
            if (angle <= 110) {
              stage = "down";
            }
            if (angle >= 150 && stage === "down") {
              stage = "up";
              repCount++;
            }
            if (stage === "down") {
              document.getElementById('feedback').innerText = "Press up until your arms are extended.";
            } else {
              document.getElementById('feedback').innerText = "Rep counted. Lower the weight with control.";
            }
            if ([shoulderPressSide.hip, shoulderPressSide.shoulder, shoulderPressSide.knee].every(isVisible)) {
              postureAngle = getAngle(
                shoulderPressSide.shoulder,
                shoulderPressSide.hip,
                shoulderPressSide.knee,
              );
            }
          }

        } else if (selectedExercise === "Squat") {
          // Right Leg: Hip (24), Knee (26), Ankle (28)
          const hip = landmarks[24];
          const knee = landmarks[26];
          const ankle = landmarks[28];

          const shoulder = landmarks[12];
          if ([hip, knee, ankle].every(isVisible)) {
            angle = getAngle(hip, knee, ankle);
            hasAngle = true;
            if (angle >= 150) {
              stage = "up";
              document.getElementById('feedback').innerText = "Squat down!";
            }
            if (angle <= 100 && stage === "up") {
              stage = "down";
              repCount++;
              document.getElementById('feedback').innerText = "Good depth! Drive up.";
            }
          }
          if ([shoulder, hip, knee].every(isVisible)) {
            postureAngle = getAngle(shoulder, hip, knee);
          }
        }

        // Update HUD
        document.getElementById('rep-val').innerText = repCount;
        document.getElementById('rep-summary').innerText = repCount;
        if (hasAngle) {
          document.getElementById('angle-val').innerText = angle;
          document.getElementById('angle-summary').innerText = angle;
        }

        if (hasAngle) {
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

          const accuracyElement = document.getElementById('accuracy-val');
          accuracyElement.innerText = `${score.accuracy}%`;
          document.getElementById('angle-score').innerText = score.angle;
          document.getElementById('range-score').innerText = score.range;
          document.getElementById('posture-score').innerText = score.posture ?? "--";
          document.getElementById('angle-bar').style.width = `${score.angle}%`;
          document.getElementById('range-bar').style.width = `${score.range}%`;
          document.getElementById('posture-bar').style.width = `${score.posture ?? 0}%`;

          if (score.posture !== null && score.posture < 70) {
            document.getElementById('feedback').innerText = selectedExercise === "Bicep Curl"
              ? "Keep your upper arm still; avoid swinging."
              : "Keep your torso upright.";
          } else if (score.posture === null) {
            document.getElementById('feedback').innerText = "Arm tracking active. Move your full torso into view for posture scoring.";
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
          document.getElementById('posture-score').innerText = "--";
          document.getElementById('posture-bar').style.width = "0%";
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
          if (isVisible(p1) && isVisible(p2)) {
            canvasCtx.strokeStyle = '#F5F5F5';
            canvasCtx.lineWidth = 3;
            canvasCtx.beginPath();
            canvasCtx.moveTo(p1.x * canvasElement.width, p1.y * canvasElement.height);
            canvasCtx.lineTo(p2.x * canvasElement.width, p2.y * canvasElement.height);
            canvasCtx.stroke();
          }
        });

        // Draw joint points
        landmarks.forEach((landmark) => {
          if (isVisible(landmark)) {
            canvasCtx.fillStyle = '#FF1F3D';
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
  }

  async function startCamera() {
    try {
      document.getElementById('feedback').innerText = "Camera starting...";
      updateInferenceStatus("Initializing GPU pose inference...");
      await initializePoseLandmarker();

      camera = new Camera(videoElement, {
        onFrame: async () => {
          if (videoElement.readyState >= HTMLMediaElement.HAVE_CURRENT_DATA) {
            try {
              const results = poseLandmarker.detectForVideo(videoElement, performance.now());
              handlePoseResults(results);
            } catch (error) {
              console.error('Pose inference failed:', error);
              updateInferenceStatus(`Pose inference error: ${error.message}`);
              document.getElementById('feedback').innerText = "Pose tracking stopped. Try restarting the session.";
            }
          }
        },
        width: 640,
        height: 480
      });

      await camera.start();
      document.getElementById('feedback').innerText = "Camera active! Get into position...";
    } catch (error) {
      console.error('Failed to start camera:', error);
      updateInferenceStatus(error.message);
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
