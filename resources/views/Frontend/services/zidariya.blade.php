@extends('Frontend.services.index')

@section('SEO')
    <title>Зидария с итонг – Балкони, тераси и цени на квадратен метър | Георгиев73</title>

    <meta name="description"
        content="Професионална зидария с итонг и газобетон в София, Перник, Дупница, Радомир, Самоков и Благоевград. Приобщаване на балкони и тераси, изграждане на преградни стени и демонтаж на остъкляване. Цени за труд и материали.">

    <meta name="keywords"
        content="зидария София, зидария с итонг, зидария с газобетон, зидария цени, зидария цена на квадратен метър, зидане с итонг цена, зидария на балкон, зидария на тераса, приобщаване на балкон, приобщаване на тераса, затваряне на тераса с итонг, зидане на балкон по размер на прозорец, изграждане на преградни стени, демонтаж на остъклена тераса, демонтаж на винкел, шпакловка с теракол и мрежа, фасадна зидария, зидарски услуги Перник, зидария Дупница, зидария Благоевград, Георгиев73">

    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="googlebot" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="author" content="Георгиев73 ООД">
    <meta name="application-name" content="Георгиев73 ООД">

    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Георгиев73 ООД">
    <meta property="og:locale" content="bg_BG">
    <meta property="og:title" content="Зидария с итонг на балкони и тераси – Цени | Георгиев73">
    <meta property="og:description"
        content="Зидария с газобетонни блокчета, приобщаване на балкони и тераси, изграждане на преградни стени, шпакловка с мрежа и демонтаж на старо остъкляване.">

    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/services/zidariya/20160613_145005.jpg') }}">
    <meta property="og:image:secure_url" content="{{ secure_asset('images/services/zidariya/20160613_145005.jpg') }}">
    <meta property="og:image:alt" content="Изпълнена зидария от Георгиев73 ООД">

    {{-- Twitter Cards --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Зидария с итонг – Приобщаване на балкони и тераси | Георгиев73">
    <meta name="twitter:description"
        content="Професионални зидарски услуги, зидане с итонг по размер на прозорец, преградни стени и шпакловка с мрежа. Разгледайте нашите цени за труд и материали.">

    <meta name="twitter:image" content="{{ asset('images/services/zidariya/20160613_145005.jpg') }}">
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
                    <h2>Зидария – цени за труд и материали</h2>
                    <p>Зидария с итонг, приобщаване на балкони и тераси.</p>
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

                <a href="{{ asset('images/services/zidariya/20160613_145005.jpg') }}"
                    data-fancybox="zidariya-gallery">

                    <img
                        src="{{ asset('images/services/zidariya/20160613_145005.jpg') }}"
                        alt="Изпълнена зидария от Георгиев73 ООД"
                        loading="lazy"
                    >

                </a>

                <div class="gh-service-image-label">
                    Зидария с итонг
                </div>

            </div>

            <div class="gh-service-overview-content">

                <span class="gh-service-eyebrow">ПРОФЕСИОНАЛНИ ЗИДАРСКИ УСЛУГИ</span>

                <h2>Зидария с <span>итонг и газобетон</span></h2>

                <p>
                    Георгиев73 ООД предлага професионални зидарски
                    услуги, изграждане на преградни стени и зидария
                    на балкони и тераси с газобетонни блокчета.
                </p>

                <p>
                    Изпълняваме зидария с предварително зададени
                    размери на прозорците, комбинирана зидария
                    с различни размери блокчета и последваща
                    шпакловка с теракол и армираща мрежа.
                </p>

                <ul class="gh-service-checklist">

                    <li>
                        <i class="fa fa-check-circle"></i>
                        Зидария с газобетонни блокчета YTONG
                    </li>

                    <li>
                        <i class="fa fa-check-circle"></i>
                        Приобщаване на балкони и тераси
                    </li>

                    <li>
                        <i class="fa fa-check-circle"></i>
                        Изграждане на преградни стени
                    </li>

                    <li>
                        <i class="fa fa-check-circle"></i>
                        Зидария по размер на прозорец
                    </li>

                    <li>
                        <i class="fa fa-check-circle"></i>
                        Шпакловка с теракол и мрежа
                    </li>

                    <li>
                        <i class="fa fa-check-circle"></i>
                        Демонтаж на старо остъкляване
                    </li>

                </ul>

            </div>

        </section>

        <!-- Types of masonry services -->
        <section class="gh-service-types">

            <div class="gh-service-section-heading">

                <span class="gh-service-eyebrow">КАКВО ПРЕДЛАГАМЕ</span>

                <h2>Видове <span>зидарски услуги</span></h2>

                <p>
                    Зидарски дейности при ремонт и преустройство
                    на жилища, балкони, тераси и вътрешни помещения.
                </p>

            </div>

            <div class="gh-service-types-grid">

                <!-- Aerated concrete masonry -->
                <article class="gh-service-type-card">

                    <a href="{{ asset('images/services/zidariya/20160710_114109.jpg') }}"
                        data-fancybox="zidariya-gallery">

                        <img
                            src="{{ asset('images/services/zidariya/20160710_114109.jpg') }}"
                            class="gh-service-type-image"
                            alt="Изпълнен зидарски обект"
                            loading="lazy"
                        >

                    </a>

                    <div class="gh-service-type-content">

                        <h3>Зидария с газобетонни блокчета</h3>

                        <p>
                            Изграждане на зидария с итонг с различна
                            дебелина на блокчетата според
                            предназначението на стената и
                            особеностите на обекта.
                        </p>

                        <ul class="gh-service-checklist">

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Газобетон с дебелина 5 и 7,5 см
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Газобетон с дебелина 10 и 12,5 см
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Газобетон с дебелина 15 см
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Други размери по договаряне
                            </li>

                        </ul>

                    </div>

                </article>

                <!-- Balcony masonry -->
                <article class="gh-service-type-card">

                    <a href="{{ asset('images/services/zidariya/2013-04-09-09-48-59.jpg') }}"
                        data-fancybox="zidariya-gallery">

                        <img
                            src="{{ asset('images/services/zidariya/2013-04-09-09-48-59.jpg') }}"
                            class="gh-service-type-image"
                            alt="Зидарски дейности от Георгиев73"
                            loading="lazy"
                        >

                    </a>

                    <div class="gh-service-type-content">

                        <h3>Зидария на балкони и тераси</h3>

                        <p>
                            Изграждане на зидария до нивото
                            на парапета или по предварително
                            зададени размери на бъдещата дограма
                            и прозорците.
                        </p>

                        <ul class="gh-service-checklist">

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Зидария по размер на прозорец
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Зидария на единични и двойни тераси
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Подготовка за монтаж на дограма
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Шпакловка с армираща мрежа
                            </li>

                        </ul>

                    </div>

                </article>

                <!-- Partition walls -->
                <article class="gh-service-type-card">

                    <a href="{{ asset('images/services/zidariya/2013-10-18-14-58-34.jpg') }}"
                        data-fancybox="zidariya-gallery">

                        <img
                            src="{{ asset('images/services/zidariya/2013-10-18-14-58-34.jpg') }}"
                            class="gh-service-type-image"
                            alt="Изпълнение на зидарски услуги"
                            loading="lazy"
                        >

                    </a>

                    <div class="gh-service-type-content">

                        <h3>Изграждане на преградни стени</h3>

                        <p>
                            Изграждане на разделителни стени
                            при преустройство на помещения,
                            ремонт на жилища и обособяване
                            на допълнително пространство.
                        </p>

                        <ul class="gh-service-checklist">

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Комбинирана зидария с различни размери
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Оформяне на отвори за врати и прозорци
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Изграждане на разделителни стени
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Подготовка за довършителни дейности
                            </li>

                        </ul>

                    </div>

                </article>

                <!-- Finishing works -->
                <article class="gh-service-type-card">

                    <a href="{{ asset('images/services/zidariya/d0bad183d185d0bdd18f-003.jpg') }}"
                        data-fancybox="zidariya-gallery">

                        <img
                            src="{{ asset('images/services/zidariya/d0bad183d185d0bdd18f-003.jpg') }}"
                            class="gh-service-type-image"
                            alt="Строителни и довършителни дейности"
                            loading="lazy"
                        >

                    </a>

                    <div class="gh-service-type-content">

                        <h3>Шпакловка и довършителни дейности</h3>

                        <p>
                            След изграждането на зидарията
                            предлагаме обработка на повърхностите
                            с подходящи материали и подготовка
                            за последващо декоративно оформление.
                        </p>

                        <ul class="gh-service-checklist">

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Шпакловка с теракол и мрежа
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Подготовка за гипсова шпакловка
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Подготовка за полагане на облицовки
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Допълнителна топлоизолация по желание
                            </li>

                        </ul>

                    </div>

                </article>

            </div>

        </section>

        <!-- Balcony integration -->
        <section class="gh-service-text-overview">

            <span class="gh-service-eyebrow">ПОВЕЧЕ ПРОСТРАНСТВО ЗА ВАШИЯ ДОМ</span>

            <h2>Приобщаване на <span>балкони и тераси</span></h2>

            <p>
                Все повече собственици обмислят приобщаването
                на балкон или тераса с цел разширяване на
                жилищното пространство, обособяване на
                допълнителен кът или подобряване на комфорта
                в своя дом.
            </p>

            <p>
                При жилища в близост до натоварени булеварди
                или тераси, изложени на силен вятър и дъжд,
                правилно проектираното затваряне на балкона
                може да допринесе за ограничаване на външния
                шум и въздействието на атмосферните условия.
            </p>

            <p>
                Един от подходите е изграждането на зидария
                с газобетонни блокчета по размер на избраните
                прозорци, последвано от монтаж на подходяща
                дограма и необходимите довършителни дейности.
            </p>

            <h3>Какво може да включва приобщаването на тераса?</h3>

            <ul class="gh-service-checklist">

                <li>
                    <i class="fa fa-check-circle"></i>
                    Демонтаж на съществуващо остъкляване
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Подготовка на основата за зидария
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Изграждане на зидария с газобетон
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Оформяне на отвори по размер на прозорците
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Шпакловка с теракол и армираща мрежа
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Допълнителна топлоизолация при необходимост
                </li>

            </ul>

            <p>
                Преди започване на преустройството се уточняват
                конструктивните особености на сградата,
                допустимите промени и необходимите съгласувания
                или разрешения за конкретния обект.
            </p>

        </section>

        <!-- Advantages of aerated concrete -->
        <section class="gh-service-text-overview">

            <span class="gh-service-eyebrow">МАТЕРИАЛИ И КАЧЕСТВО</span>

            <h2>Предимства на <span>зидарията с итонг</span></h2>

            <p>
                Газобетонните блокчета са практичен материал
                за изграждане на преградни стени и зидария
                при ремонт на балкони и тераси.
                Те са сравнително леки, лесни за обработка
                и позволяват прецизно оформяне на стените.
            </p>

            <ul class="gh-service-checklist">

                <li>
                    <i class="fa fa-check-circle"></i>
                    Сравнително ниско собствено тегло
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Лесно рязане и оформяне на блокчетата
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Добри топлоизолационни характеристики
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Възможност за прецизно изграждане на равни стени
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Различни размери и дебелини на блокчетата
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Подходяща основа за последващи довършителни дейности
                </li>

            </ul>

            <p>
                Необходимата дебелина на зидарията, както
                и нуждата от допълнителна топлоизолация
                и шумоизолация, се определят според
                предназначението на стената и особеностите
                на конкретния обект.
            </p>

        </section>

        <!-- Demolition services -->
        <section class="gh-service-text-overview">

            <span class="gh-service-eyebrow">ПОДГОТОВКА НА ОБЕКТА</span>

            <h2>Демонтаж на <span>остъклени балкони и тераси</span></h2>

            <p>
                Предлагаме демонтаж на старо остъкляване,
                метални винкелови конструкции и дограма
                при подготовка на балкони и тераси
                за последваща зидария.
            </p>

            <p>
                При необходимост могат да бъдат извършени
                и допълнителни демонтажни дейности след
                оценка на конструкцията и допустимостта
                на предвидените промени.
            </p>

            <p>
                Цената за демонтаж се определя според
                квадратурата, етажа, наличието на асансьор,
                достъпа до обекта и сложността на работата.
                Демонтажът на остъклени балкони на високи
                етажи се уточнява индивидуално.
            </p>

        </section>

        <!-- Pricing information -->
        <section class="gh-service-text-overview">

            <span class="gh-service-eyebrow">ТРУД И МАТЕРИАЛИ</span>

            <h2>От какво зависи <span>цената на зидарията?</span></h2>

            <p>
                Цената за зидария с газобетон се определя
                според квадратурата, дебелината на блокчетата,
                необходимите материали и допълнителните
                дейности по обекта.
            </p>

            <ul class="gh-service-checklist">

                <li>
                    <i class="fa fa-check-circle"></i>
                    Размер и дебелина на газобетонните блокчета
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Обща квадратура на зидарията
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Необходимост от демонтаж на стари конструкции
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Шпакловка с теракол и мрежа
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Доставка на материали и достъп до обекта
                </li>

            </ul>

            <p>
                За малки обекти и детайли предлагаме
                и изпълнение с дневна цена за труд.
                При по-големи размери на газобетонните
                блокчета цената се определя по договаряне
                според квадратурата.
            </p>

            <p>
                При подходящи условия доставката на материалите
                и изпълнението на зидарията могат да бъдат
                организирани в рамките на един работен ден.
            </p>

        </section>

        <!-- Service locations -->
        <section class="gh-service-text-overview">

            <span class="gh-service-eyebrow">РАЙОНИ НА ОБСЛУЖВАНЕ</span>

            <h2>Къде <span>работим?</span></h2>

            <p>
                Георгиев73 ООД предлага зидарски услуги,
                приобщаване на балкони и тераси и
                довършителни строителни дейности в
                <strong>София, Перник, Радомир, Дупница,
                Самоков и Благоевград.</strong>
            </p>

            <p>
                Свържете се директно с Георги Георгиев
                за уточняване на необходимите дейности,
                организиране на оглед и изготвяне
                на индивидуална оферта.
            </p>

        </section>

        <!-- Final contact -->
        <div class="gh-service-bottom-contact">

            <div>
                <h3>Предстои ви зидария или приобщаване на тераса?</h3>

                <p>
                    Свържете се с нас за оглед, консултация
                    и индивидуална оферта за труд и материали.
                </p>
            </div>

            <a href="tel:+359897383637" class="gh-service-call-button">
                <i class="fa fa-phone"></i>
                Обадете ни се
            </a>

        </div>

    </div>

@endsection
