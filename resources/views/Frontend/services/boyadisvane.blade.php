@extends('Frontend.services.index')

@section('SEO')
    <title>Боядисване в София – Машинно и ръчно | Цени | Георгиев73</title>

    <meta name="description"
        content="Машинно и ръчно боядисване в София. Боядисване с латекс на стени, тавани, апартаменти, фасади и халета. Разгледайте цените за труд на квадратен метър.">

    <meta name="keywords"
        content="боядисване София, боядисване с латекс, машинно боядисване, ръчно боядисване, боядисване цена на квадратен метър, машинно боядисване цени, бояджийски услуги София, боядисване цени труд, боядисване на апартамент, боядисване на къща, боядисване на стени, боядисване на тавани, боядисване на фасади, боядисване на халета, боядисване на складове, промишлено боядисване, грундиране преди боядисване, боядисване с валяк, безвъздушно боядисване, Георгиев73">

    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="googlebot" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="author" content="Георгиев73 ООД">
    <meta name="application-name" content="Георгиев73 ООД">

    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Георгиев73 ООД">
    <meta property="og:locale" content="bg_BG">
    <meta property="og:title" content="Машинно и ръчно боядисване в София – Цени за труд | Георгиев73">
    <meta property="og:description"
        content="Професионално боядисване с латекс на жилища, офиси, фасади, складове и промишлени сгради. Машинно и ръчно боядисване, подготовка на повърхностите и качествено изпълнение. Разгледайте нашите цени.">

    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/services/boyadisvane/boyadisvane-ruchno-resultat.jpg') }}">
    <meta property="og:image:secure_url" content="{{ secure_asset('images/services/boyadisvane/boyadisvane-ruchno-resultat.jpg') }}">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:alt" content="Професионално машинно и ръчно боядисване на стени и тавани от Георгиев73 ООД">

    {{-- Twitter Cards --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Боядисване в София – Машинно и ръчно | Георгиев73">
    <meta name="twitter:description"
        content="Боядисване с латекс на стени, тавани, апартаменти, фасади и промишлени помещения. Разгледайте цените за машинно и ръчно боядисване на квадратен метър.">

    <meta name="twitter:image" content="{{ asset('images/services/boyadisvane/boyadisvane-ruchno-resultat.jpg') }}">
    <meta name="twitter:image:alt" content="Георгиев73 ООД – професионални бояджийски услуги в София">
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
                    <h2>Боядисване – цени за труд</h2>
                    <p>Машинно и ръчно боядисване на квадратен метър.</p>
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

        

                <div class="gh-service-image-label">
                    <i class="fa fa-check-circle"></i>
                    Машинно и ръчно боядисване
                </div>

            </div>

            <div class="gh-service-overview-content">

                <span class="gh-service-eyebrow">БОЯДЖИЙСКИ УСЛУГИ В СОФИЯ</span>

                <h2>Професионално <span>боядисване</span></h2>

                <p>
                    Георгиев73 ООД предлага машинно и ръчно боядисване
                    на апартаменти, къщи, офиси, фасади и промишлени
                    помещения в София.
                </p>

                <p>
                    Извършваме както освежителни ремонти, така и боядисване
                    на ново строителство, включително необходимата подготовка
                    на повърхностите.
                </p>

                <ul class="gh-service-checklist">

                    <li>
                        <i class="fa fa-check-circle"></i>
                        Боядисване с латекс на стени и тавани
                    </li>

                    <li>
                        <i class="fa fa-check-circle"></i>
                        Машинно боядисване на големи площи
                    </li>

                    <li>
                        <i class="fa fa-check-circle"></i>
                        Ръчно боядисване с валяк и четка
                    </li>

                    <li>
                        <i class="fa fa-check-circle"></i>
                        Боядисване на фасади, халета и складове
                    </li>

                    <li>
                        <i class="fa fa-check-circle"></i>
                        Подготовка и грундиране
                    </li>

                </ul>

            </div>

        </section>

        <!-- Painting methods -->
        <section class="gh-service-types">

            <div class="gh-service-section-heading">

                <span class="gh-service-eyebrow">КАКВО ПРЕДЛАГАМЕ</span>

                <h2>Видове <span>боядисване</span></h2>

                <p>
                    Подбираме подходящия метод според площта,
                    състоянието и предназначението на обекта.
                </p>

            </div>

            <div class="gh-service-types-grid gh-painting-types-grid">

                <!-- Machine painting -->
                <article class="gh-service-type-card">

                    <div class="gh-service-type-content">

                        <h3>Машинно боядисване</h3>

                        <p>
                            Боядисване със специализирана безвъздушна
                            техника за бързо и равномерно покритие.
                            Подходящо за ново строителство, халета,
                            складове и големи помещения.
                        </p>

                    </div>

                    <div class="gh-painting-machine-image">

                        <a href="{{ asset('images/services/boyadisvane/boyadisvane-mashina.jpg') }}"
                            data-fancybox="painting-gallery"
                            data-caption="Машинно боядисване">

                            <img src="{{ asset('images/services/boyadisvane/boyadisvane-mashina.jpg') }}"
                                alt="Машинно боядисване с професионална бояджийска машина"
                                loading="lazy">

                            <span class="gh-painting-image-zoom">
                                <i class="fa fa-search-plus"></i>
                            </span>

                        </a>

                    </div>

                </article>

                <!-- Manual painting -->
                <article class="gh-service-type-card">

                    <div class="gh-service-type-content">

                        <h3>Ръчно боядисване</h3>

                        <p>
                            Традиционно боядисване с валяк и четка,
                            подходящо за жилища, обзаведени помещения,
                            освежителни ремонти и прецизна работа
                            около декоративни елементи.
                        </p>

                    </div>

                    <!-- Before / After gallery -->
                    <div class="gh-painting-comparison">

                        <figure class="gh-painting-comparison-item">

                            <a href="{{ asset('images/services/boyadisvane/boyadisvane-ruchno.jpg') }}"
                                data-fancybox="painting-gallery"
                                data-caption="Ръчно боядисване – по време на работа">

                                <img src="{{ asset('images/services/boyadisvane/boyadisvane-ruchno.jpg') }}"
                                    alt="Ръчно боядисване на стени по време на работа"
                                    loading="lazy">

                                <span class="gh-painting-image-zoom">
                                    <i class="fa fa-search-plus"></i>
                                </span>

                            </a>

                            <figcaption class="gh-painting-before">
                                <i class="fa fa-paint-brush"></i>
                                По време на работа
                            </figcaption>

                        </figure>

                        <div class="gh-painting-comparison-arrow">
                            <i class="fa fa-long-arrow-right"></i>
                        </div>

                        <figure class="gh-painting-comparison-item">

                            <a href="{{ asset('images/services/boyadisvane/boyadisvane-ruchno-resultat.jpg') }}"
                                data-fancybox="painting-gallery"
                                data-caption="Ръчно боядисване – краен резултат">

                                <img src="{{ asset('images/services/boyadisvane/boyadisvane-ruchno-resultat.jpg') }}"
                                    alt="Краен резултат след професионално ръчно боядисване"
                                    loading="lazy">

                                <span class="gh-painting-image-zoom">
                                    <i class="fa fa-search-plus"></i>
                                </span>

                            </a>

                            <figcaption class="gh-painting-after">
                                <i class="fa fa-check-circle"></i>
                                Краен резултат
                            </figcaption>

                        </figure>

                    </div>

                </article>

            </div>

        </section>

        <!-- Final contact -->
        <div class="gh-service-bottom-contact">

            <div>
                <h3>Предстои ви боядисване?</h3>
                <p>Свържете се с нас за оглед и индивидуална оферта.</p>
            </div>

            <a href="tel:+359897383637" class="gh-service-call-button">
                <i class="fa fa-phone"></i>
                Обадете ни се
            </a>

        </div>

    </div>

@endsection

@section('service-sidebar')

    <div class="gh-service-video-card">

        <div class="gh-service-video-heading">

            <span class="gh-service-eyebrow">ВИЖТЕ НИ В ДЕЙСТВИЕ</span>

            <h3>Боядисване на практика</h3>

            <p>Вижте как протича работата ни на обекта.</p>

        </div>

        <div class="gh-service-video-wrapper">

            <button type="button" class="gh-service-video-trigger"
                data-video="{{ asset('images/services/boyadisvane/boyadisvane.mp4') }}"
                aria-label="Възпроизведи видеото за боядисване">

                <img src="{{ asset('images/services/boyadisvane/boyadisvane-ruchno.jpg') }}"
                    alt="Видео от процеса на боядисване"
                    loading="lazy">

                <span class="gh-service-video-overlay"></span>

                <span class="gh-service-video-play">
                    <i class="fa fa-play"></i>
                </span>

                <span class="gh-service-video-caption">
                    <i class="fa fa-video-camera"></i>
                    Вижте видеото
                </span>

            </button>

        </div>

    </div>

@endsection
