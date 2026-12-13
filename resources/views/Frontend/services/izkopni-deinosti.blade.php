@extends('Frontend.services.index')

@section('SEO')
    <title>Изкопни дейности – Земни работи и цени | Георгиев73</title>

    <meta name="description"
        content="Професионални изкопни дейности и земни работи в София. Изкопи за основи, канали, ВиК инсталации, подравняване и подготовка на терени за строителство. Разгледайте нашите цени.">

    <meta name="keywords"
        content="изкопни дейности, изкопни дейности София, изкопни дейности цени, земни работи, земни работи цени, изкопни услуги, изкопи с багер, изкопи за основи, изкопи за къщи, изкопи за ВиК, изкопи за канализация, изкопи за огради, подравняване на терени, подготовка на терени, извозване на земни маси, обратен насип, строителни услуги София, Георгиев73">

    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="googlebot" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="author" content="Георгиев73 ООД">
    <meta name="application-name" content="Георгиев73 ООД">

    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Георгиев73 ООД">
    <meta property="og:locale" content="bg_BG">
    <meta property="og:title" content="Изкопни дейности и земни работи – Цени | Георгиев73">
    <meta property="og:description"
        content="Изкопи за основи, водопроводи и канализация, подравняване на терени и подготовка на строителни обекти.">

    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/services/izkopni/izkopni-1.jpg') }}">
    <meta property="og:image:secure_url" content="{{ secure_asset('images/services/izkopni/izkopni-1.jpg') }}">
    <meta property="og:image:alt" content="Изкопни дейности от Георгиев73 ООД">

    {{-- Twitter Cards --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Изкопни дейности и земни работи | Георгиев73">
    <meta name="twitter:description"
        content="Професионални изкопни услуги, подготовка на терени и земни работи при строителство и ремонт.">

    <meta name="twitter:image" content="{{ asset('images/services/izkopni/izkopni-1.jpg') }}">
@endsection

@section('service-content')

    <div class="gh-service-page">

        <!-- Pricing -->
        <section class="gh-service-price-section" id="service-pricing">

            <div class="gh-service-price-heading">

                <div class="gh-service-price-icon">
                    <i class="fa fa-list-alt"></i>
                </div>

                <div>
                    <span class="gh-service-eyebrow">ЦЕНОРАЗПИС</span>
                    <h2>Изкопни дейности – цени</h2>
                    <p>Изкопни услуги, земни работи и подготовка на терени.</p>
                </div>

            </div>

            <div class="gh-service-price-table">
                {!! $service->pricing !!}
            </div>

            <hr>

            <div class="gh-service-price-footer">

                <div>
                    <i class="fa fa-info-circle"></i>
                    <span>За точна цена и индивидуална оферта се свържете с нас.</span>
                </div>

                <a href="tel:+359897383637" class="gh-service-call-button">
                    <i class="fa fa-phone"></i>
                    0897 383 637
                </a>

            </div>

        </section>

        <!-- About the service -->
        <section class="gh-service-overview">

            <div class="gh-service-overview-image">

                <a href="{{ asset('images/services/izkopni/izkopni-1.jpg') }}"
                    data-fancybox="izkopni-gallery">

                    <img
                        src="{{ asset('images/services/izkopni/izkopni-1.jpg') }}"
                        alt="Изкопни дейности от Георгиев73 ООД"
                        loading="lazy"
                    >

                </a>

                <div class="gh-service-image-label">
                    Изкопни дейности и земни работи
                </div>

            </div>

            <div class="gh-service-overview-content">

                <span class="gh-service-eyebrow">ПОДГОТОВКА ЗА СТРОИТЕЛСТВО</span>

                <h2>Професионални <span>изкопни дейности</span></h2>

                <p>
                    Георгиев73 ООД предлага изкопни дейности
                    и земни работи при изграждане на къщи,
                    жилищни сгради, огради и различни
                    строителни съоръжения.
                </p>

                <p>
                    Извършваме подготовка на терени за строителство,
                    изкопи за основи и подземни инсталации,
                    съобразени с особеностите на обекта.
                </p>

                <ul class="gh-service-checklist">

                    <li>
                        <i class="fa fa-check-circle"></i>
                        Изкопи за основи на сгради
                    </li>

                    <li>
                        <i class="fa fa-check-circle"></i>
                        Изкопи за огради
                    </li>

                    <li>
                        <i class="fa fa-check-circle"></i>
                        Изкопи за ВиК и канализация
                    </li>

                    <li>
                        <i class="fa fa-check-circle"></i>
                        Подготовка и подравняване на терени
                    </li>

                    <li>
                        <i class="fa fa-check-circle"></i>
                        Обратни насипи
                    </li>

                    <li>
                        <i class="fa fa-check-circle"></i>
                        Извозване на земни маси
                    </li>

                </ul>

            </div>

        </section>

        <!-- Types of excavation services -->
        <section class="gh-service-types">

            <div class="gh-service-section-heading">

                <span class="gh-service-eyebrow">КАКВО ПРЕДЛАГАМЕ</span>

                <h2>Видове <span>изкопни дейности</span></h2>

                <p>
                    Изкопни услуги при ново строителство,
                    ремонт и благоустрояване на терени.
                </p>

            </div>

            <div class="gh-service-types-grid">

                <!-- Excavation for construction -->
                <article class="gh-service-type-card">

                    <a href="{{ asset('images/services/izkopni/izkopni-2.jpg') }}"
                        data-fancybox="izkopni-gallery">

                        <img
                            src="{{ asset('images/services/izkopni/izkopni-2.jpg') }}"
                            class="gh-service-type-image"
                            alt="Изкопни и строителни дейности"
                            loading="lazy"
                        >

                    </a>

                    <div class="gh-service-type-content">

                        <h3>Изкопи за строителство и инсталации</h3>

                        <p>
                            Изпълнение на изкопни дейности
                            за изграждане на основи, фундаменти
                            и подземни комуникации съобразно
                            проекта и изискванията на обекта.
                        </p>

                        <ul class="gh-service-checklist">

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Изкопи за основи на къщи и сгради
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Изкопи за огради и съоръжения
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Изкопи за водопроводи
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Изкопи за канализация
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Изкопи за подземни комуникации
                            </li>

                        </ul>

                    </div>

                </article>

                <!-- Terrain preparation -->
                <article class="gh-service-type-card">

                    <a href="{{ asset('images/services/izkopni/izkopni-3.jpg') }}"
                        data-fancybox="izkopni-gallery">

                        <img
                            src="{{ asset('images/services/izkopni/izkopni-3.jpg') }}"
                            class="gh-service-type-image"
                            alt="Земни работи и подготовка на строителни терени"
                            loading="lazy"
                        >

                    </a>

                    <div class="gh-service-type-content">

                        <h3>Земни работи и подготовка на терени</h3>

                        <p>
                            Подготовка на дворове, парцели
                            и строителни площадки за последващо
                            строителство, полагане на настилки
                            и благоустрояване.
                        </p>

                        <ul class="gh-service-checklist">

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Подравняване на терени
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Премахване на излишни земни маси
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Подготовка на строителни площадки
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Изпълнение на обратни насипи
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Товарене и извозване на земни маси
                            </li>

                        </ul>

                    </div>

                </article>

            </div>

        </section>

        <!-- Pricing information -->
        <section class="gh-service-text-overview">

            <span class="gh-service-eyebrow">ИНДИВИДУАЛНА ОФЕРТА</span>

            <h2>От какво зависи <span>цената на изкопните дейности?</span></h2>

            <p>
                Цената за изкопни дейности се определя
                според обема на земните работи, вида на почвата,
                необходимата техника и достъпа до обекта.
            </p>

            <ul class="gh-service-checklist">

                <li>
                    <i class="fa fa-check-circle"></i>
                    Обем и дълбочина на изкопа
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Вид на почвата и особености на терена
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Необходима строителна техника
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Достъп до строителния обект
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Количество земни маси за извозване
                </li>

            </ul>

            <p>
                След оглед на място се уточняват необходимите
                дейности, сроковете за изпълнение и крайната цена.
            </p>

        </section>

        <!-- Final contact -->
        <div class="gh-service-bottom-contact">

            <div>
                <h3>Предстоят ви изкопни дейности?</h3>

                <p>
                    Свържете се с нас за оглед, консултация
                    и индивидуална оферта за вашия обект.
                </p>
            </div>

            <a href="tel:+359897383637" class="gh-service-call-button">
                <i class="fa fa-phone"></i>
                Обадете ни се
            </a>

        </div>

    </div>

@endsection
