<header class="georgiev-header">

    <div class="georgiev-header-topbar">

        <div class="container">

            <div class="georgiev-header-topbar-inner">

                <div class="georgiev-header-topbar-contacts">

                    <a href="tel:+359897383637">
                        <i class="fa fa-phone"></i>
                        <span>0897 383 637</span>
                    </a>

                    <a href="mailto:georgiev.2973@abv.bg">
                       <i class="fa-solid fa-envelope"></i>
                        <span>georgiev.2973@abv.bg</span>
                    </a>

                </div>

                <div class="georgiev-header-topbar-right">

                    <span>
                        <i class="fa fa-map-marker"></i>
                        София, България
                    </span>

                    <a target="_blank"
                        href="https://www.facebook.com/profile.php?id=100018902225247"
                        class="georgiev-header-facebook"
                        aria-label="Facebook">
                        <i class="fa-brands fa-facebook"></i>
                    </a>

                </div>

            </div>

        </div>

    </div>

    <div class="georgiev-header-main">

        <div class="container">

            <div class="georgiev-header-main-inner">

                <div class="georgiev-header-logo">
                    <x-logo />
                </div>

                <nav class="georgiev-desktop-navigation" aria-label="Основна навигация">
                    @include('layouts.components.Frontend.navigation')
                </nav>

                <div class="georgiev-header-actions">

                    <a href="tel:+359897383637" class="georgiev-header-contact-button">
                        <i class="fa fa-phone"></i>
                        <span>Обадете ни се</span>
                    </a>

                    <button
                        type="button"
                        class="georgiev-mobile-toggle"
                        id="georgievMobileToggle"
                        aria-label="Отвори менюто"
                        aria-controls="georgievMobileSidebar"
                        aria-expanded="false"
                    >
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>

                </div>

            </div>

        </div>

    </div>

</header>

<div class="georgiev-mobile-overlay" id="georgievMobileOverlay" aria-hidden="true"></div>

<aside
    class="georgiev-mobile-sidebar"
    id="georgievMobileSidebar"
    role="dialog"
    aria-modal="true"
    aria-label="Мобилна навигация"
    aria-hidden="true"
    inert
>

    <div class="georgiev-mobile-sidebar-header">

        <div class="georgiev-mobile-sidebar-logo">
            <x-logo />
        </div>

        <button
            type="button"
            class="georgiev-mobile-close"
            id="georgievMobileClose"
            aria-label="Затвори менюто"
        >
            <i class="fa fa-times"></i>
        </button>

    </div>

    <div class="georgiev-mobile-sidebar-body">

        <div class="georgiev-mobile-intro">

            <span class="georgiev-mobile-eyebrow">
                СТРОИТЕЛСТВО И РЕМОНТИ
            </span>

            <h2>Добре дошли!</h2>

            <p>
                Професионални решения за вашия дом.
                Качествено изпълнение и коректно отношение.
            </p>

        </div>

        <div class="georgiev-mobile-navigation">

            <span class="georgiev-mobile-section-label">
                НАВИГАЦИЯ
            </span>

            <nav aria-label="Мобилно меню">
               @include('layouts.components.Frontend.navigation')
            </nav>

        </div>

        <div class="georgiev-mobile-contact-card">

            <div class="georgiev-mobile-contact-icon">
                <i class="fa fa-phone"></i>
            </div>

            <span class="georgiev-mobile-contact-eyebrow">
                ВИНАГИ НАСРЕЩА
            </span>

            <h3>Планирате ремонт?</h3>

            <p>
                Свържете се с нас, за да обсъдим вашия проект,
                необходимите дейности и възможностите за оглед на място.
            </p>

            <a href="tel:+359897383637" class="georgiev-mobile-contact-number">
                0897 383 637
            </a>

            <a href="tel:+359897383637" class="georgiev-mobile-call-button">
                <i class="fa fa-phone"></i>
                Обадете ни се
            </a>

            {{-- <a href="{{ route('contact') }}" class="georgiev-mobile-message-button">
                <i class="fa-solid fa-envelope"></i>
                Изпратете запитване
            </a> --}}

        </div>

        <div class="georgiev-mobile-contact-details">

            <a href="mailto:georgiev.2973@abv.bg">
                <div class="georgiev-mobile-detail-icon">
                    <i class="fa-solid fa-envelope"></i>
                </div>

                <div>
                    <span>Имейл адрес</span>
                    <strong>georgiev.2973@abv.bg</strong>
                </div>
            </a>

            <div class="georgiev-mobile-location">

                <div class="georgiev-mobile-detail-icon">
                    <i class="fa fa-map-marker"></i>
                </div>

                <div>
                    <span>Местоположение</span>
                    <strong>София, България</strong>
                </div>

            </div>

        </div>

    </div>

    <div class="georgiev-mobile-sidebar-footer">

        <a href="#" class="georgiev-mobile-facebook" aria-label="Facebook">
            <i class="fa-brands fa-facebook"></i>
        </a>

        <p>
            &copy; {{ date('Y') }} Георгиев73.<br>
            Всички права запазени.
        </p>

    </div>

</aside>
