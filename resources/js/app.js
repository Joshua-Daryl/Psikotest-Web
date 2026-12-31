import axios from 'axios';

window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

const csrfMeta = document.querySelector('meta[name="csrf-token"]');
if (csrfMeta) {
    window.axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfMeta.getAttribute('content');
}

/**
 * Exam Proctoring Guard: Tab switch, blur, copy-paste, right-click,
 * screenshot shortcut attempt & periodic webcam snapshot uploader.
 */
window.initExamProctor = function (config) {
    const {
        violationUrl,
        snapshotUrl,
        heartbeatUrl,
        snapshotIntervalSeconds = 45,
        onWarning = () => {},
    } = config;

    let stream = null;
    const videoEl = document.getElementById('proctor-webcam');
    const canvasEl = document.createElement('canvas');

    const reportViolation = async (eventType, description) => {
        try {
            const res = await window.axios.post(violationUrl, { event_type: eventType, description });
            if (res.data?.warning) {
                onWarning(res.data.warning, res.data.violation_count);
            }
        } catch (err) {
            console.warn('Violation report skipped', err);
        }
    };

    // Tab switch / visibility change (FR-23)
    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            reportViolation('tab_switch', 'Peserta meninggalkan tab atau meminimalkan browser.');
        }
    });

    // Window blur
    window.addEventListener('blur', () => {
        reportViolation('window_blur', 'Jendela tes kehilangan fokus.');
    });

    // Block copy, cut, paste & context menu (FR-24)
    ['copy', 'cut', 'paste'].forEach((evt) => {
        document.addEventListener(evt, (e) => {
            e.preventDefault();
            reportViolation('copy_attempt', `Percobaan ${evt} selama tes.`);
        });
    });

    document.addEventListener('contextmenu', (e) => {
        e.preventDefault();
        reportViolation('right_click', 'Klik kanan diblokir saat tes.');
    });

    // Detect PrintScreen / screenshot shortcuts (FR-24)
    document.addEventListener('keyup', (e) => {
        if (e.key === 'PrintScreen') {
            reportViolation('screenshot_attempt', 'Tombol PrintScreen terdeteksi.');
        }
    });

    // Webcam setup + periodic snapshot (FR-22)
    const startCamera = async () => {
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia || !videoEl) {
            return;
        }
        try {
            stream = await navigator.mediaDevices.getUserMedia({ video: { width: 320, height: 240 }, audio: false });
            videoEl.srcObject = stream;
        } catch (err) {
            reportViolation('face_missing', 'Kamera tidak dapat diakses selama sesi berlangsung.');
        }
    };

    const uploadSnapshot = async () => {
        if (!videoEl || !stream || videoEl.readyState < 2) {
            return;
        }
        try {
            canvasEl.width = 320;
            canvasEl.height = 240;
            const ctx = canvasEl.getContext('2d');
            ctx.drawImage(videoEl, 0, 0, 320, 240);
            const dataUri = canvasEl.toDataURL('image/jpeg', 0.65);
            await window.axios.post(snapshotUrl, { image: dataUri, detected_faces: 1 });
        } catch (err) {
            console.warn('Snapshot skipped', err);
        }
    };

    startCamera();
    const snapshotTimer = setInterval(uploadSnapshot, Math.max(15, snapshotIntervalSeconds) * 1000);
    const heartbeatTimer = setInterval(() => {
        window.axios.post(heartbeatUrl).catch(() => {});
    }, 30000);

    window.addEventListener('beforeunload', () => {
        clearInterval(snapshotTimer);
        clearInterval(heartbeatTimer);
        if (stream) {
            stream.getTracks().forEach((t) => t.stop());
        }
    });
};
