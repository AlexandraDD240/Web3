import './bootstrap';
import '../sass/styles.scss';
import * as bootstrap from 'bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const modalEl    = document.getElementById('bookModal');
    const modalBody  = document.getElementById('bookModalBody');
    const modalTitle = document.getElementById('bookModalTitle');
    const bsModal    = modalEl ? new bootstrap.Modal(modalEl) : null;

    let currentIndex = 0;
    let booksOrder = [];

    // собираем кнопки "Подробнее"
    const buttons = Array.from(document.querySelectorAll('[data-modal-url]'));
    booksOrder = buttons.map(btn => btn.dataset.modalUrl);

    buttons.forEach((btn, idx) => {
        btn.addEventListener('click', async (e) => {
            e.preventDefault();
            currentIndex = idx;
            await loadAndShow(btn.dataset.modalUrl);
        });
    });

    async function loadAndShow(url) {
        if (!modalBody || !bsModal) return;

        const response = await fetch(url);
        const html = await response.text();
        modalBody.innerHTML = html;

        const heading = modalBody.querySelector('h3');
        if (heading && modalTitle) {
            modalTitle.textContent = heading.textContent;
        }

        modalBody.querySelectorAll('[data-bs-toggle="popover"]').forEach(el => {
            new bootstrap.Popover(el);
        });

        bsModal.show();
    }

    // навигация по стрелкам
    document.addEventListener('keydown', async (e) => {
        if (!document.body.classList.contains('modal-open')) return;
        if (!booksOrder.length) return;

        if (e.key === 'ArrowRight') {
            currentIndex = (currentIndex + 1) % booksOrder.length;
            await loadAndShow(booksOrder[currentIndex]);
        } else if (e.key === 'ArrowLeft') {
            currentIndex = (currentIndex - 1 + booksOrder.length) % booksOrder.length;
            await loadAndShow(booksOrder[currentIndex]);
        }
    });

    // тост — если хочешь оставить
    const toastEl = document.getElementById('loadToast');
    if (toastEl) {
        const toast = new bootstrap.Toast(toastEl);
        // можно повесить на другую кнопку, чтобы не мешать "Загрузить"
        const toastBtn = document.getElementById('toastButton');
        if (toastBtn) {
            toastBtn.addEventListener('click', () => toast.show());
        }
    }
});
