<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'Библиотека фантастов' }}</title>

    @vite(['resources/sass/styles.scss', 'resources/js/app.js'])

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous"
        referrerpolicy="no-referrer"
    >
</head>
<body>

<header class="mb-4">
    <nav class="navbar navbar-expand-lg custom-navbar">
        <div class="container-xl d-flex align-items-center justify-content-between">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('books.index') }}">
                <span class="logo-box">
                    <img
                        src="https://sun6-22.userapi.com/s/v1/ig2/m7AJrngzbJk-zOMkUorR-E46ZeM-kaXZZpxnLhvpmlYEWXeRtQjnzWBafpGUygxGAc_3Pg-auDqLXZQ0ZV7yWcgV.jpg?size=997x997&quality=95&crop=3,0,997,997&ava=1"
                        alt="Логотип сайта"
                        class="logo-img"
                    >
                </span>
                <span class="site-title">Библиотека фантастов</span>
            </a>

            <a
                id="loadButton"
                href="{{ route('books.create') }}"
                class="btn btn-primary rounded-pill px-4"
            >
                Загрузить
            </a>
        </div>
    </nav>
</header>

<main class="main-bg">
    <section class="container py-4">

        @if (session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        @yield('content')
    </section>
</main>

<footer class="page-footer mt-5">
    <div class="container-xl footer-row">
        <small class="footer-author">Дерюшева Александра</small>
        <nav class="footer-social">
            <a href="https://github.com/" class="social-link" aria-label="GitHub">
                <img src="https://cdn.simpleicons.org/github/0b3556" alt="GitHub" class="social-img">
            </a>
            <a href="https://vk.com/" class="social-link" aria-label="VK">
                <img src="https://cdn.simpleicons.org/vk/0b3556" alt="VK" class="social-img">
            </a>
            <a href="https://telegram.org/" class="social-link" aria-label="Telegram">
                <img src="https://cdn.simpleicons.org/telegram/0b3556" alt="Telegram" class="social-img">
            </a>
        </nav>
    </div>
</footer>

<div
    class="modal fade"
    id="bookModal"
    tabindex="-1"
    aria-hidden="true"
>
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="bookModalTitle" class="modal-title"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div id="bookModalBody" class="modal-body"></div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

{{-- Тост (если хочешь сохранить от старой лабы — он не мешает CRUD) --}}
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div
        id="loadToast"
        class="toast align-items-center text-bg-primary border-0"
        role="status"
        aria-live="polite"
        aria-atomic="true"
        data-bs-delay="3500"
    >
        <div class="d-flex">
            <div class="toast-body d-flex align-items-center gap-2">
                <i class="fa-solid fa-rotate fa-spin"></i>
                Функция загрузки временно недоступна.
            </div>
            <button
                type="button"
                class="btn-close btn-close-white me-2 m-auto"
                data-bs-dismiss="toast"
                aria-label="Закрыть"
            ></button>
        </div>
    </div>
</div>

</body>
</html>
