<script>
window.joygiversCompressScreenshot = window.joygiversCompressScreenshot || function (file, maxDimension = 1080) {
    if (!file) return Promise.resolve(null);

    const safeBase = (file.name || 'payment-screenshot')
        .replace(/\.[^/.]+$/, '')
        .replace(/[^a-zA-Z0-9._-]/g, '_')
        .slice(0, 120) || 'payment-screenshot';
    const outName = safeBase + '.jpg';

    return new Promise((resolve) => {
        const objectUrl = (window.URL || window.webkitURL)?.createObjectURL?.(file);
        const img = new Image();

        function cleanup() {
            if (objectUrl && (window.URL || window.webkitURL)?.revokeObjectURL) {
                try { (window.URL || window.webkitURL).revokeObjectURL(objectUrl); } catch {}
            }
        }

        function fallbackRaw() {
            const reader = new FileReader();
            reader.onload = () => resolve({ file, dataUrl: String(reader.result || ''), name: file.name || outName });
            reader.onerror = () => resolve({ file, dataUrl: '', name: file.name || outName });
            reader.readAsDataURL(file);
        }

        img.onload = () => {
            try {
                const srcW = img.naturalWidth || img.width || 0;
                const srcH = img.naturalHeight || img.height || 0;
                if (srcW <= 0 || srcH <= 0) {
                    cleanup();
                    fallbackRaw();
                    return;
                }

                const scale = Math.min(1, maxDimension / Math.max(srcW, srcH));
                const dstW = Math.max(1, Math.round(srcW * scale));
                const dstH = Math.max(1, Math.round(srcH * scale));

                const canvas = document.createElement('canvas');
                canvas.width = dstW;
                canvas.height = dstH;
                const ctx = canvas.getContext('2d');
                if (!ctx) {
                    cleanup();
                    fallbackRaw();
                    return;
                }

                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, dstW, dstH);
                ctx.drawImage(img, 0, 0, dstW, dstH);
                cleanup();

                let dataUrl = canvas.toDataURL('image/jpeg', 0.78);
                if (dataUrl.length > 520000) {
                    dataUrl = canvas.toDataURL('image/jpeg', 0.62);
                }
                if (dataUrl.length > 720000) {
                    dataUrl = canvas.toDataURL('image/jpeg', 0.48);
                }

                canvas.toBlob((blob) => {
                    if (!blob) {
                        resolve({ file, dataUrl, name: outName });
                        return;
                    }
                    const compressedFile = new File([blob], outName, {
                        type: 'image/jpeg',
                        lastModified: Date.now(),
                    });
                    resolve({ file: compressedFile, dataUrl, name: outName });
                }, 'image/jpeg', dataUrl.length > 520000 ? 0.62 : 0.78);
            } catch {
                cleanup();
                fallbackRaw();
            }
        };

        img.onerror = () => {
            cleanup();
            fallbackRaw();
        };

        if (objectUrl) {
            img.src = objectUrl;
        } else {
            const reader = new FileReader();
            reader.onload = (ev) => { img.src = String(ev.target?.result || ''); };
            reader.onerror = () => resolve({ file, dataUrl: '', name: file.name || outName });
            reader.readAsDataURL(file);
        }
    });
};

window.joygiversSwapInputFile = window.joygiversSwapInputFile || function (fileInput, newFile) {
    if (!fileInput || !newFile) return false;
    try {
        if (typeof DataTransfer === 'undefined') return false;
        const dt = new DataTransfer();
        dt.items.add(newFile);
        fileInput.files = dt.files;
        return fileInput.files && fileInput.files.length === 1 && fileInput.files[0].size === newFile.size;
    } catch {
        return false;
    }
};
</script>
