import '../sass/styles.scss';
import * as bootstrap from 'bootstrap';
import { showBookModal } from './books.js';

// обработка кликов по "Подробнее"
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-book-id]').forEach(btn => {
        btn.addEventListener('click', () => {
            const id = btn.dataset.bookId;
            showBookModal(id);
        });
    });
});
