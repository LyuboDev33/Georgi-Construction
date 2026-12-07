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

    <section class="georgiev-services-section">

        <div class="container">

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

                <div class="georgiev-services-notice">

                    <i class="fa fa-info-circle" aria-hidden="true"></i>

                    <div>

                        <strong>Важно уточнение относно цените</strong>

                        <p>
                            Имайте предвид, че посочените цени са ориентировъчни.
                            Финална оферта ще получите едва след извършване на
                            оглед на място и уточняване на необходимите дейности.
                        </p>

                    </div>

                </div>

            </div>

            <ul class="nav nav-tabs georgiev-service-tabs" aria-label="Предлагани услуги">
                @foreach ($services as $item)
                    <li class="{{ isset($service) && $service->id === $item->id ? 'active' : '' }}">
                        <a href="{{ route('service.show', $item->slug) }}">
                            <span class="service-tab-name">{{ $item->name }}</span>

                            <span class="service-price-button">
                                Разгледай цени <i class="fa fa-angle-right"></i>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>

            <div class="georgiev-service-layout">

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

                <aside class="georgiev-service-sidebar">

                    <div class="georgiev-contact-card">

                        <div class="georgiev-contact-icon">
                            <i class="fa fa-phone"></i>
                        </div>

                        <span class="georgiev-contact-subtitle">
                            ВИНАГИ НАСРЕЩА
                        </span>

                        <h3>Имате въпроси?</h3>

                        <p>
                            Свържете се с мен за оглед.
                        </p>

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

                </aside>

            </div>

        </div>

    </section>

</x-frontend>
