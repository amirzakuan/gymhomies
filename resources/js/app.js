const FORM_TARGETS = {
    'Bicep Curl': {
        minimumAngle: 30,
        maximumAngle: 170,
        angleTolerance: 30,
        postureTarget: 0,
        postureTolerance: 15,
        postureLimit: 50,
    },
    'Shoulder Press': {
        minimumAngle: 30,
        maximumAngle: 170,
        angleTolerance: 30,
        postureTarget: 180,
        postureTolerance: 15,
        postureLimit: 50,
    },
    Squat: {
        minimumAngle: 90,
        maximumAngle: 170,
        angleTolerance: 30,
        postureTarget: 180,
        postureTolerance: 20,
        postureLimit: 60,
    },
};

export function calculateFormAccuracy({
    exercise,
    angle,
    minimumObservedAngle,
    maximumObservedAngle,
    postureAngle,
}) {
    const target = FORM_TARGETS[exercise];

    if (!target) {
        throw new RangeError(`Unsupported exercise: ${exercise}`);
    }

    const angleDeviation = Math.max(
        target.minimumAngle - angle,
        0,
        angle - target.maximumAngle,
    );
    const angleScore = Math.max(
        0,
        100 - (angleDeviation / target.angleTolerance) * 100,
    );
    const targetRange = target.maximumAngle - target.minimumAngle;
    const observedRange = Math.max(
        0,
        Math.min(maximumObservedAngle, target.maximumAngle)
            - Math.max(minimumObservedAngle, target.minimumAngle),
    );
    const rangeScore = Math.min(100, (observedRange / targetRange) * 100);
    const postureDeviation = Math.abs(postureAngle - target.postureTarget);
    const postureScore = Math.max(
        0,
        100
            - (Math.max(0, postureDeviation - target.postureTolerance)
                / (target.postureLimit - target.postureTolerance))
                * 100,
    );

    return {
        accuracy: Math.round(
            angleScore * 0.45 + rangeScore * 0.35 + postureScore * 0.2,
        ),
        angle: Math.round(angleScore),
        range: Math.round(rangeScore),
        posture: Math.round(postureScore),
    };
}

if (typeof window !== 'undefined') {
    window.calculateFormAccuracy = calculateFormAccuracy;
}
