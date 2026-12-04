{{-- Reusable Admin Payment Screenshot Preview Modal --}}
<div id="screenshot_lightbox_modal" class="hidden fixed inset-0 z-50 bg-slate-950/85 backdrop-blur-sm flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="screenshot_modal_title">
    <div class="relative max-w-2xl w-full rounded-2xl bg-[#0e1424] border border-amber-500/40 shadow-2xl overflow-hidden">
        <div class="flex items-center justify-between px-5 py-3.5 border-b border-slate-800 bg-slate-900/70">
            <div>
                <h3 id="screenshot_modal_title" class="text-sm font-bold text-slate-100">UPI Payment Screenshot</h3>
                <p id="screenshot_modal_subtitle" class="text-[11px] font-mono text-amber-400 mt-0.5"></p>
            </div>
            <div class="flex items-center gap-2">
                <a id="screenshot_modal_download" href="#" download="payment-screenshot.jpg"
                    class="px-3 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-semibold transition">
                    Download
                </a>
                <button type="button" onclick="closeScreenshotModal()"
                    class="w-8 h-8 rounded-lg bg-slate-800 hover:bg-rose-500/20 text-slate-300 hover:text-rose-300 font-bold text-sm transition" aria-label="Close modal">
                    &times;
                </button>
            </div>
        </div>
        <div class="p-4 bg-slate-950/90 flex items-center justify-center max-h-[75vh] overflow-auto">
            <img id="screenshot_modal_img" src="" alt="Uploaded payment screenshot" class="max-h-[68vh] w-auto rounded-lg border border-slate-800 shadow-lg object-contain">
        </div>
    </div>
</div>

<script>
    window.openScreenshotModal = function (triggerEl) {
        const src = triggerEl?.getAttribute('data-screenshot-src') || '';
        const title = triggerEl?.getAttribute('data-screenshot-title') || 'UPI Payment Screenshot';
        const subtitle = triggerEl?.getAttribute('data-screenshot-subtitle') || '';
        const filename = triggerEl?.getAttribute('data-screenshot-filename') || 'payment-screenshot.jpg';
        if (!src) return;

        const modal = document.getElementById('screenshot_lightbox_modal');
        const img = document.getElementById('screenshot_modal_img');
        const titleEl = document.getElementById('screenshot_modal_title');
        const subEl = document.getElementById('screenshot_modal_subtitle');
        const dlEl = document.getElementById('screenshot_modal_download');

        if (img) img.src = src;
        if (titleEl) titleEl.textContent = title;
        if (subEl) subEl.textContent = subtitle;
        if (dlEl) {
            dlEl.href = src;
            dlEl.setAttribute('download', filename);
        }
        modal?.classList.remove('hidden');
    };

    window.closeScreenshotModal = function () {
        document.getElementById('screenshot_lightbox_modal')?.classList.add('hidden');
    };

    document.getElementById('screenshot_lightbox_modal')?.addEventListener('click', function (e) {
        if (e.target === this) {
            window.closeScreenshotModal();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            window.closeScreenshotModal();
        }
    });
</script>
