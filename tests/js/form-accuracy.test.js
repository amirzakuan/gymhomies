import test from 'node:test';
import assert from 'node:assert/strict';
import { calculateFormAccuracy } from '../../resources/js/app.js';

test('bicep curl uses a strict maximum angle target', () => {
    const score = calculateFormAccuracy({
        exercise: 'Bicep Curl',
        angle: 160,
        minimumObservedAngle: 55,
        maximumObservedAngle: 160,
        postureAngle: 180,
    });

    assert.equal(score.angle, 50);
});

test('shoulder press requires the posture and angle targets', () => {
    const score = calculateFormAccuracy({
        exercise: 'Shoulder Press',
        angle: 170,
        minimumObservedAngle: 100,
        maximumObservedAngle: 170,
        postureAngle: 180,
    });

    assert.equal(score.angle, 100);
    assert.equal(score.posture, 100);
});

test('squat rejects partial observed range', () => {
    const score = calculateFormAccuracy({
        exercise: 'Squat',
        angle: 120,
        minimumObservedAngle: 120,
        maximumObservedAngle: 150,
        postureAngle: 180,
    });

    assert.ok(score.range < 40);
});
