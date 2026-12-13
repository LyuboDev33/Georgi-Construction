@extends('Frontend.services.index')

@section('SEO')
    <title>Шпакловка в София – Машинна и ръчна | Цени | Георгиев73</title>

    <meta name="description"
        content="Машинна и ръчна шпакловка на стени и тавани в София. Фина шпакловка, гипсова шпакловка и подготовка за боядисване. Разгледайте цените за труд на квадратен метър.">

    <meta name="keywords"
        content="шпакловка София, машинна шпакловка, ръчна шпакловка, шпакловка цена на квадратен метър, машинна шпакловка цени, шпакловка цени труд, гипсова шпакловка, фина шпакловка, шпакловка на стени, шпакловка на тавани, шпакловане на апартамент, шпакловане на къща, шпакловка на гипсокартон, шлайфане на шпакловка, подготовка за боядисване, шпакловка и боядисване, довършителни ремонти София, Георгиев73">

    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="googlebot" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="author" content="Георгиев73 ООД">
    <meta name="application-name" content="Георгиев73 ООД">

    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Георгиев73 ООД">
    <meta property="og:locale" content="bg_BG">
    <meta property="og:title" content="Машинна и ръчна шпакловка в София – Цени за труд | Георгиев73">
    <meta property="og:description"
        content="Професионална машинна и ръчна шпакловка на стени и тавани, фино шпакловане, шлайфане и подготовка за боядисване. Разгледайте нашите цени за труд.">

    <meta property="og:url" content="{{ url()->current() }}">

    {{-- Twitter Cards --}}
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="Шпакловка в София – Машинна и ръчна | Георгиев73">
    <meta name="twitter:description"
        content="Машинна и ръчна шпакловка на жилищни, търговски и промишлени помещения. Цени за шпакловане на стени и тавани на квадратен метър.">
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
                    <h2>Шпакловка – цени за труд</h2>
                    <p>Машинна и ръчна шпакловка на квадратен метър.</p>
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
        <section class="gh-service-text-overview">

            <span class="gh-service-eyebrow">ДОВЪРШИТЕЛНИ РЕМОНТИ В СОФИЯ</span>

            <h2>Професионална <span>шпакловка</span></h2>

            <p>
                Георгиев73 ООД предлага машинна и ръчна шпакловка
                на стени и тавани в апартаменти, къщи, офиси,
                търговски и промишлени помещения в София.
            </p>

            <p>
                Извършваме шпакловане при ново строителство и ремонт
                на съществуващи помещения, като подготвяме повърхностите
                за последващо боядисване и декоративно оформление.
            </p>

            <h3>Какво включват нашите услуги?</h3>

            <ul class="gh-service-checklist">

                <li>
                    <i class="fa fa-check-circle"></i>
                    Машинна шпакловка на стени и тавани
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Ръчна шпакловка на жилищни и бизнес помещения
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Гипсова и фина шпакловка
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Шпакловане на гипсокартон
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Изравняване на повърхности и отстраняване на неравности
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Шлайфане и подготовка за боядисване
                </li>

            </ul>

        </section>

        <!-- Plastering methods -->
        <section class="gh-service-types">

            <div class="gh-service-section-heading">

                <span class="gh-service-eyebrow">КАКВО ПРЕДЛАГАМЕ</span>

                <h2>Видове <span>шпакловка</span></h2>

                <p>
                    Избираме подходящия метод според площта,
                    състоянието на основата и необходимия краен резултат.
                </p>

            </div>

            <div class="gh-service-types-grid">

                <!-- Machine plastering -->
                <article class="gh-service-type-card gh-service-text-card">

                    <div class="gh-service-type-content">

                        <div class="gh-service-method-icon">
                            <i class="fa fa-cogs"></i>
                        </div>

                        <h3>Машинна шпакловка</h3>

                        <p>
                            Нанасяне на шпакловъчен материал със
                            специализирана техника. Подходящо за
                            големи площи, ново строителство и
                            цялостни довършителни ремонти.
                        </p>

                        <ul class="gh-service-checklist">

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Бързо изпълнение на големи площи
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Равномерно нанасяне на материала
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Подходяща за стени и тавани
                            </li>

                        </ul>

                    </div>

                </article>

                <!-- Manual plastering -->
                <article class="gh-service-type-card gh-service-text-card">

                    <div class="gh-service-type-content">

                        <div class="gh-service-method-icon">
                            <i class="fa fa-hand-paper-o"></i>
                        </div>

                        <h3>Ръчна шпакловка</h3>

                        <p>
                            Прецизно ръчно нанасяне и обработване
                            на шпакловката. Подходящо за частични
                            ремонти, малки помещения и участъци,
                            изискващи специално внимание.
                        </p>

                        <ul class="gh-service-checklist">

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Прецизна обработка на детайлите
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Подходяща за частични ремонти
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Фино изглаждане на повърхностите
                            </li>

                        </ul>

                    </div>

                </article>

            </div>

        </section>

        <!-- Surface preparation -->
        <section class="gh-service-text-overview">

            <span class="gh-service-eyebrow">ПОДГОТОВКА НА ПОВЪРХНОСТИТЕ</span>

            <h2>Шпакловка преди <span>боядисване</span></h2>

            <p>
                Добре изпълнената шпакловка е основата за качествено
                боядисване. След необходимото изравняване, изсъхване
                и шлайфане повърхностите се подготвят за нанасяне
                на грунд и боя.
            </p>

            <p>
                Предлагаме както самостоятелно шпакловане, така и
                цялостно изпълнение на шпакловка и боядисване
                в рамките на един ремонт.
            </p>

        </section>

        <!-- Final contact -->
        <div class="gh-service-bottom-contact">

            <div>
                <h3>Предстои ви шпакловане?</h3>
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

    <!-- First video -->
    <div class="gh-service-video-card">

        <div class="gh-service-video-heading">

            <span class="gh-service-eyebrow">ВИЖТЕ НИ В ДЕЙСТВИЕ</span>

            <h3>Шпакловка на практика</h3>

            <p>Вижте част от работата ни на обекта.</p>

        </div>

        <div class="gh-service-video-wrapper">

            <button type="button"
                class="gh-service-video-trigger gh-service-video-no-thumbnail"
                data-video="{{ asset('images/services/shpaklovka/shpaklovka.mp4') }}"
                aria-label="Възпроизведи първото видео за шпакловка">

                <span class="gh-service-video-background-icon">
                    <i class="fa fa-video-camera"></i>
                </span>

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

    <!-- Second video -->
    <div class="gh-service-video-card">

        <div class="gh-service-video-heading">

            <span class="gh-service-eyebrow">ОТ НАШИТЕ ОБЕКТИ</span>

            <h3>Процес на шпакловане</h3>

            <p>Още един поглед към изпълнението на нашите услуги.</p>

        </div>

        <div class="gh-service-video-wrapper">

            <button type="button"
                class="gh-service-video-trigger gh-service-video-no-thumbnail"
                data-video="{{ asset('images/services/shpaklovka/shpaklovka-2.mp4') }}"
                aria-label="Възпроизведи второто видео за шпакловка">

                <span class="gh-service-video-background-icon">
                    <i class="fa fa-video-camera"></i>
                </span>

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
