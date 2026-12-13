<x-frontend>

    @section('SEO')
        <title>Строителни услуги и цени | Георгиев73</title>
        <meta name="description"
            content="Разгледайте строителните и ремонтните услуги на Георгиев73 – боядисване, шпакловка, ВиК услуги, топлоизолация, зидария и довършителни ремонти.">
        <meta name="keywords"
            content="Георгиев73, строителни услуги, ремонтни услуги, цени, боядисване с латекс, машинна шпакловка, ВиК услуги, топлоизолация, зидария с итонг, София">
        <meta name="robots" content="index, follow">
        <link rel="canonical" href="{{ url()->current() }}">
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="Георгиев73">
        <meta property="og:title" content="Строителни услуги и цени | Георгиев73">
        <meta property="og:description"
            content="Разгледайте нашите строителни и ремонтни услуги и се запознайте с ориентировъчните цени.">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:locale" content="bg_BG">
    @endsection

    <!-- Page heading -->
    <div class="page_title_section">

        <div class="page_title_overlay"></div>

        <div class="page_header">
            <div class="container">
                <div class="row">

                    <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12">
                        <h1>{{ $service->name ?? 'Услуги и цени' }}</h1>
                    </div>

                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
                        <div class="sub_title_section">
                            <ul class="sub_title">

                                <li>
                                    <a href="{{ url('/') }}">Начало</a>
                                    <i class="fa fa-angle-right"></i>
                                </li>

                                @if (isset($service))
                                    <li>
                                        <a href="{{ route('services') }}">Услуги и цени</a>
                                        <i class="fa fa-angle-right"></i>
                                    </li>

                                    <li>{{ $service->name }}</li>
                                @else
                                    <li>Услуги и цени</li>
                                @endif

                            </ul>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>

    <!-- Services section -->
    <section class="georgiev-services-section">

        <div class="container">

            <!-- Services navigation and pricing notice -->
            <div class="georgiev-services-top">

                <div class="georgiev-services-navigation">

                    <!-- Mobile service navigation -->
                    <div class="gh-mobile-service-navigation">

                        <button type="button" class="gh-service-toggle" id="gh-service-toggle"
                            aria-controls="gh-service-drawer" aria-expanded="false">

                            <i class="fa fa-bars"></i>
                            Изберете услуга
                            <i class="fa fa-angle-right"></i>

                        </button>

                        @isset($service)
                            <div class="gh-current-service">
                                <span>В момента разглеждате категория:</span>
                                <strong>{{ $service->name }}</strong>
                            </div>
                        @endisset

                    </div>

                    <!-- Mobile sidebar backdrop -->
                    <div class="gh-service-backdrop" id="gh-service-backdrop"></div>

                    <!-- Desktop tabs / Mobile sidebar -->
                    <div class="gh-service-drawer" id="gh-service-drawer">

                        <div class="gh-service-drawer-header">

                            <div>
                                <h3>Нашите услуги</h3>
                                <p>Изберете услуга и разгледайте цените</p>
                            </div>

                            <button type="button" class="gh-service-drawer-close" id="gh-service-drawer-close"
                                aria-label="Затвори менюто">
                                <i class="fa fa-times"></i>
                            </button>

                        </div>

                        <ul class="nav nav-tabs georgiev-service-tabs" aria-label="Предлагани услуги">

                            @foreach ($services as $item)
                                <li class="{{ isset($service) && $service->id === $item->id ? 'active' : '' }}">

                                    <a href="{{ route('service.show', $item->slug) }}"
                                        @if (isset($service) && $service->id === $item->id) aria-current="page" @endif>

                                        <span class="service-tab-name">{{ $item->name }}</span>

                                        <span class="service-price-button">
                                            Разгледай цени
                                            <i class="fa fa-angle-right"></i>
                                        </span>

                                    </a>

                                </li>
                            @endforeach

                        </ul>

                    </div>

                </div>

                <!-- Pricing notice -->
                <div class="georgiev-services-notice">

                    <div class="georgiev-services-notice-icon">
                        <i class="fa fa-info-circle" aria-hidden="true"></i>
                    </div>

                    <div class="georgiev-services-notice-content">

                        <strong>Важно уточнение относно цените</strong>

                        <p>
                            Имайте предвид, че посочените цени са ориентировъчни.
                            Финална оферта ще получите едва след извършване на
                            оглед на място и уточняване на необходимите дейности.
                        </p>

                        <a href="tel:+359897383637" class="georgiev-notice-phone">
                            <i class="fa fa-phone"></i>
                            0897 383 637
                        </a>

                    </div>

                </div>

            </div>

            <!-- Introduction only on the main services page -->
            @unless (isset($service))
                <div class="georgiev-services-intro">

                    <div class="tb_left_heading_wraper tb_center_dark_heading tb_white_heding">

                        <h4>Строителни и ремонтни дейности</h4>
                        <h3>Нашите <span>услуги и цени</span></h3>
                        <h2><span></span></h2>

                    </div>

                    <p class="georgiev-services-description">
                        Изберете услуга, от която се интересувате,
                        и разгледайте ориентировъчните цени за нейното изпълнение.
                    </p>

                </div>
            @endunless

            <!-- Service layout -->
            <div class="georgiev-service-layout">

                <!-- Main service content -->
                <div class="georgiev-service-main">

                    <div class="georgiev-service-content" id="service-content">

                        @section('service-content')

                            <h2>Строителни и ремонтни услуги</h2>

                            <p>
                                Георгиев73 предлага професионални строителни
                                и ремонтни услуги на територията на София.
                                Извършваме както частични ремонти, така и
                                цялостни довършителни дейности.
                            </p>

                            <p>
                                Изберете една от предлаганите услуги,
                                за да разгледате подробна информация,
                                снимки и ориентировъчни цени.
                            </p>

                            <h3>Какви услуги предлагаме?</h3>

                            <ul class="georgiev-services-index-list">

                                @foreach ($services as $item)
                                    <li>
                                        <a href="{{ route('service.show', $item->slug) }}">

                                            <i class="fa fa-check-circle"></i>
                                            <span>{{ $item->name }}</span>
                                            <i class="fa fa-angle-right"></i>

                                        </a>
                                    </li>
                                @endforeach

                            </ul>

                            <p>
                                За повече информация относно предлаганите
                                услуги и изготвяне на индивидуална оферта,
                                можете да се свържете с мен по телефона.
                            </p>

                        @show

                    </div>

                </div>

                <!-- Contact sidebar -->
                <aside class="georgiev-service-sidebar">

                    <div class="georgiev-contact-card">

                        <div class="georgiev-contact-icon">
                            <i class="fa fa-phone"></i>
                        </div>

                        <span class="georgiev-contact-subtitle">
                            ВИНАГИ НАСРЕЩА
                        </span>

                        <h3>Имате въпроси?</h3>

                        <p>Свържете се с мен за оглед.</p>

                        <div class="georgiev-contact-divider"></div>

                        <span class="georgiev-contact-label">
                            Телефон за връзка
                        </span>

                        <a href="tel:+359897383637" class="georgiev-contact-phone">
                            0897 383 637
                        </a>

                        <a href="tel:+359897383637" class="georgiev-contact-button">
                            <i class="fa fa-phone"></i>
                            Обадете ни се
                        </a>

                        <div class="georgiev-contact-note">
                            <i class="fa fa-check-circle"></i>
                            Индивидуален подход към всеки клиент
                        </div>

                    </div>

                    @yield('service-sidebar')

                </aside>

            </div>

        </div>

    </section>

    <script>
        $(document).ready(function() {

            initializeServiceSidebar();
            initializeServiceVideos();
        });

        function initializeServiceSidebar() {
            const toggle = $('#gh-service-toggle');
            const drawer = $('#gh-service-drawer');
            const backdrop = $('#gh-service-backdrop');
            const close = $('#gh-service-drawer-close');

            if (!toggle.length || !drawer.length) return;

            function openSidebar() {
                drawer.addClass('active');
                backdrop.addClass('active');
                $('body').addClass('gh-service-menu-open');
                toggle.attr('aria-expanded', 'true');
                drawer.attr('role', 'dialog').attr('aria-modal', 'true').attr('aria-label', 'Нашите услуги');
                close.trigger('focus');
            }

            function closeSidebar() {
                drawer.removeClass('active');
                backdrop.removeClass('active');
                $('body').removeClass('gh-service-menu-open');
                toggle.attr('aria-expanded', 'false');
                drawer.removeAttr('role aria-modal aria-label');

                if (toggle.is(':visible')) {
                    toggle.trigger('focus');
                }
            }

            toggle.on('click', openSidebar);
            close.on('click', closeSidebar);
            backdrop.on('click', closeSidebar);

            drawer.find('.georgiev-service-tabs a').on('click', function() {
                if (drawer.hasClass('active')) {
                    closeSidebar();
                }
            });

            $(document).on('keydown', function(e) {
                if (!drawer.hasClass('active')) return;

                if (e.key === 'Escape') {
                    closeSidebar();
                }

                if (e.key === 'Tab') {
                    const elements = drawer.find('button, a[href]').filter(':visible');
                    const first = elements.first()[0];
                    const last = elements.last()[0];

                    if (e.shiftKey && document.activeElement === first) {
                        e.preventDefault();
                        last.focus();
                    } else if (!e.shiftKey && document.activeElement === last) {
                        e.preventDefault();
                        first.focus();
                    }
                }
            });

            $(window).on('resize', function() {
                if (window.innerWidth > 991 && drawer.hasClass('active')) {
                    closeSidebar();
                }
            });
        }

        function initializeServiceVideos() {
    $('.gh-service-video-trigger').one('click', function () {
        const button = $(this);
        const wrapper = button.closest('.gh-service-video-wrapper');
        const videoUrl = button.attr('data-video');

        const video = $('<video>', {
            controls: true,
            playsinline: true,
            preload: 'none',
            src: videoUrl
        });

        wrapper.empty().append(video);

        video[0].play().catch(function () {
            video.trigger('focus');
        });
    });
}
    </script>

</x-frontend>
