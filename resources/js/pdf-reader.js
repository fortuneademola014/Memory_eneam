import * as pdfjsLib from 'pdfjs-dist';

pdfjsLib.GlobalWorkerOptions.workerSrc = new URL(
    'pdfjs-dist/build/pdf.worker.min.mjs',
    import.meta.url,
).toString();

const reader = document.querySelector('[data-pdf-reader]');

if (reader) {
    const canvas = reader.querySelector('canvas');
    const context = canvas.getContext('2d');
    const pageInput = reader.querySelector('[data-page-input]');
    const totalLabel = reader.querySelector('[data-total-pages]');
    const status = reader.querySelector('[data-reader-status]');
    const previous = reader.querySelector('[data-previous]');
    const next = reader.querySelector('[data-next]');
    let documentProxy;
    let pageNumber = Number(reader.dataset.lastPage) || 1;
    let zoom = 1;
    let renderTask;

    function showError(message) {
        status.textContent = message;
        status.classList.remove('hidden');
    }

    async function saveProgress(totalPages) {
        const response = await fetch(reader.dataset.progressUrl, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': reader.dataset.csrf,
                Accept: 'application/json',
            },
            body: JSON.stringify({ page: pageNumber, total_pages: totalPages }),
        });

        if (!response.ok) {
            throw new Error('La progression de lecture n’a pas pu être enregistrée.');
        }
    }

    async function renderPage() {
        if (!documentProxy) return;
        status.classList.add('hidden');
        renderTask?.cancel();

        try {
            const page = await documentProxy.getPage(pageNumber);
            const initialViewport = page.getViewport({ scale: 1 });
            const fitScale = Math.min(1.5, (reader.clientWidth - 32) / initialViewport.width);
            const viewport = page.getViewport({ scale: Math.max(0.5, fitScale) * zoom });
            const pixelRatio = window.devicePixelRatio || 1;

            canvas.width = Math.floor(viewport.width * pixelRatio);
            canvas.height = Math.floor(viewport.height * pixelRatio);
            canvas.style.width = `${Math.floor(viewport.width)}px`;
            canvas.style.height = `${Math.floor(viewport.height)}px`;
            context.setTransform(pixelRatio, 0, 0, pixelRatio, 0, 0);

            renderTask = page.render({ canvasContext: context, viewport });
            await renderTask.promise;
            pageInput.value = String(pageNumber);
            totalLabel.textContent = String(documentProxy.numPages);
            previous.disabled = pageNumber <= 1;
            next.disabled = pageNumber >= documentProxy.numPages;
            await saveProgress(documentProxy.numPages);
        } catch (error) {
            if (error?.name !== 'RenderingCancelledException') {
                showError(error instanceof Error ? error.message : 'Le PDF ne peut pas être affiché.');
            }
        }
    }

    previous.addEventListener('click', () => {
        if (pageNumber > 1) {
            pageNumber -= 1;
            renderPage();
        }
    });

    next.addEventListener('click', () => {
        if (documentProxy && pageNumber < documentProxy.numPages) {
            pageNumber += 1;
            renderPage();
        }
    });

    pageInput.addEventListener('change', () => {
        const requestedPage = Number(pageInput.value);
        if (documentProxy && requestedPage >= 1 && requestedPage <= documentProxy.numPages) {
            pageNumber = requestedPage;
            renderPage();
        }
    });

    reader.querySelector('[data-zoom-in]').addEventListener('click', () => {
        zoom = Math.min(2, zoom + 0.2);
        renderPage();
    });

    reader.querySelector('[data-zoom-out]').addEventListener('click', () => {
        zoom = Math.max(0.6, zoom - 0.2);
        renderPage();
    });

    window.addEventListener('resize', () => renderPage());

    pdfjsLib.getDocument({
        url: reader.dataset.pdfUrl,
        withCredentials: true,
        isEvalSupported: false,
    }).promise.then((pdf) => {
        documentProxy = pdf;
        pageNumber = Math.min(pageNumber, pdf.numPages);
        return renderPage();
    }).catch((error) => {
        showError(error instanceof Error ? error.message : 'Le PDF ne peut pas être chargé.');
    });
}
