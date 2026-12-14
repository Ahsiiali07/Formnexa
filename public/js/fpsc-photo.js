(() => {
    const field = name => document.getElementById('fpsc-' + name);
    const fileInput = field('file');
    const preview = field('preview');
    const controls = field('controls');
    const download = field('download');
    const status = field('status');
    const zoom = field('zoom');
    const horizontal = field('horizontal');
    const vertical = field('vertical');
    let photo;
    let revision = 0;
    let timer;
    let resultUrl;

    function invalidate() {
        revision++;
        clearTimeout(timer);
        download.hidden = true;
        download.removeAttribute('href');
        if (resultUrl) URL.revokeObjectURL(resultUrl);
        resultUrl = null;
    }

    function paint(canvas) {
        const scale = Math.max(canvas.width / photo.naturalWidth, canvas.height / photo.naturalHeight) * zoom.value / 100;
        const width = canvas.width / scale;
        const height = canvas.height / scale;
        const x = (photo.naturalWidth - width) * horizontal.value / 100;
        const y = (photo.naturalHeight - height) * vertical.value / 100;
        const ctx = canvas.getContext('2d');
        ctx.fillStyle = '#fff';
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        ctx.drawImage(photo, x, y, width, height, 0, 0, canvas.width, canvas.height);
    }

    async function encode(version) {
        try {
            const canvas = document.createElement('canvas');
            for (const width of [420, 350, 280, 210, 140]) {
                if (version !== revision) return;
                canvas.width = width;
                canvas.height = width * 9 / 7;
                paint(canvas);
                for (const quality of [0.92, 0.82, 0.72, 0.6, 0.48]) {
                    const blob = await new Promise(resolve => canvas.toBlob(resolve, 'image/jpeg', quality));
                    if (version !== revision) return;
                    if (!blob || blob.type !== 'image/jpeg') throw new Error();
                    if (blob.size >= 30000) continue;
                    resultUrl = URL.createObjectURL(blob);
                    download.href = resultUrl;
                    download.hidden = false;
                    status.textContent = blob.size.toLocaleString() + ' bytes · ' + canvas.width + ' × ' + canvas.height + ' px';
                    return;
                }
            }
            throw new Error();
        } catch {
            if (version === revision) status.textContent = 'Could not create a JPEG under 30 KB. Try a different photo.';
        }
    }

    function refresh() {
        invalidate();
        paint(preview);
        status.textContent = 'Preparing JPEG…';
        const version = revision;
        timer = setTimeout(() => encode(version), 100);
    }

    controls.addEventListener('input', refresh);
    fileInput.addEventListener('change', async () => {
        invalidate();
        const version = revision;
        controls.disabled = true;
        photo = null;
        preview.hidden = true;
        field('placeholder').hidden = false;
        status.textContent = '';
        const file = fileInput.files[0];
        if (!file) return;
        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
            status.textContent = 'Choose a JPG, PNG or WebP image.';
            return;
        }
        const source = URL.createObjectURL(file);
        status.textContent = 'Opening photo…';
        try {
            const image = new Image();
            image.src = source;
            await image.decode();
            if (version !== revision) return;
            photo = image;
            zoom.value = 100;
            horizontal.value = vertical.value = 50;
            field('placeholder').hidden = true;
            preview.hidden = false;
            controls.disabled = false;
            refresh();
        } catch {
            if (version === revision) status.textContent = 'This photo could not be opened. Try another image.';
        } finally {
            URL.revokeObjectURL(source);
        }
    });
})();
