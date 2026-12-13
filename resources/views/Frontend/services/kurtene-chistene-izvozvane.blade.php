@extends('Frontend.services.index')

@section('SEO')
    <title>Къртене, чистене и извозване – Цени | Георгиев73</title>

    <meta name="description"
        content="Професионално къртене, чистене и извозване на строителни отпадъци в София. Къртене на стени, плочки, бетон и замазки, демонтаж и почистване след ремонт. Разгледайте нашите цени.">

    <meta name="keywords"
        content="къртене чистене извозване, къртене София, къртене цени, къртене на бетон, къртене на стени, къртене на плочки, къртене на баня, къртене на замазка, демонтажни дейности, извозване на строителни отпадъци, почистване след ремонт, извозване на отпадъци София, строителни ремонти, Георгиев73">

    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="googlebot" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="author" content="Георгиев73 ООД">
    <meta name="application-name" content="Георгиев73 ООД">

    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Георгиев73 ООД">
    <meta property="og:locale" content="bg_BG">
    <meta property="og:title" content="Къртене, чистене и извозване – Цени | Георгиев73">
    <meta property="og:description"
        content="Къртене на стени, бетон, плочки и замазки. Демонтаж, почистване и извозване на строителни отпадъци.">

    <meta property="og:url" content="{{ url()->current() }}">

    {{-- Twitter Cards --}}
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="Къртене, чистене и извозване | Георгиев73">
    <meta name="twitter:description"
        content="Професионални демонтажни дейности, къртене, почистване и извозване на строителни отпадъци в София.">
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
                    <h2>Къртене, чистене и извозване – цени</h2>
                    <p>Демонтажни дейности и извозване на строителни отпадъци.</p>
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

            <span class="gh-service-eyebrow">ПОДГОТОВКА ЗА СТРОИТЕЛСТВО И РЕМОНТ</span>

            <h2>Професионално <span>къртене, чистене и извозване</span></h2>

            <p>
                Георгиев73 ООД предлага комплексни услуги по къртене,
                демонтаж, почистване и извозване на строителни отпадъци
                от апартаменти, къщи, офиси и търговски помещения.
            </p>

            <p>
                Извършваме както частични демонтажни дейности,
                така и цялостна подготовка на помещенията
                за последващи строителни и довършителни ремонти.
            </p>

        </section>

        <!-- Demolition -->
        <section class="gh-service-text-overview">

            <span class="gh-service-eyebrow">ДЕМОНТАЖНИ ДЕЙНОСТИ</span>

            <h2>Къртене и <span>демонтаж</span></h2>

            <p>
                Извършваме премахване на стари настилки, облицовки,
                мазилки и други строителни елементи при ремонт
                и преустройство на помещения.
            </p>

            <ul class="gh-service-checklist">

                <li>
                    <i class="fa fa-check-circle"></i>
                    Къртене на бетон и замазки
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Къртене на тухлени и неносещи преградни стени
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Къртене на фаянс, теракот и гранитогрес
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Премахване на стари мазилки и шпакловки
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Къртене на бани и санитарни помещения
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Демонтаж на старо санитарно оборудване
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Демонтаж на врати, прозорци и настилки
                </li>

            </ul>

            <p>
                Дейности, засягащи конструкцията на сградата,
                се извършват само след необходимата конструктивна
                оценка и разрешения.
            </p>

        </section>

        <!-- Cleaning -->
        <section class="gh-service-text-overview">

            <span class="gh-service-eyebrow">ПОЧИСТВАНЕ НА ОБЕКТА</span>

            <h2>Чистене след <span>къртене и ремонт</span></h2>

            <p>
                След приключване на демонтажните дейности
                извършваме събиране и почистване на строителните
                отпадъци, за да подготвим обекта за следващия
                етап от ремонта.
            </p>

            <ul class="gh-service-checklist">

                <li>
                    <i class="fa fa-check-circle"></i>
                    Събиране на строителни отпадъци
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Пълнене на чували със строителни отпадъци
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Изнасяне на отпадъците от помещенията
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Грубо почистване след строителни дейности
                </li>

            </ul>

        </section>

        <!-- Waste transportation -->
        <section class="gh-service-text-overview">

            <span class="gh-service-eyebrow">ТРАНСПОРТ И ИЗВОЗВАНЕ</span>

            <h2>Извозване на <span>строителни отпадъци</span></h2>

            <p>
                Предлагаме изнасяне, товарене и транспортиране
                на строителни отпадъци, образувани при къртене,
                демонтаж и ремонтни дейности, до предназначени
                за целта площадки.
            </p>

            <ul class="gh-service-checklist">

                <li>
                    <i class="fa fa-check-circle"></i>
                    Извозване на тухли, бетон и мазилки
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Извозване на стари плочки и настилки
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Изнасяне и товарене на строителни отпадъци
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Транспорт до регламентирани площадки
                </li>

            </ul>

        </section>

        <!-- Pricing information -->
        <section class="gh-service-text-overview">

            <span class="gh-service-eyebrow">ИНДИВИДУАЛНА ОФЕРТА</span>

            <h2>От какво зависи <span>цената?</span></h2>

            <p>
                Цената за къртене, чистене и извозване се определя
                според обема и сложността на необходимите дейности,
                количеството на отпадъците и достъпа до обекта.
            </p>

            <ul class="gh-service-checklist">

                <li>
                    <i class="fa fa-check-circle"></i>
                    Вид и дебелина на материала за къртене
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Квадратура и обем на ремонтните дейности
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Етаж и наличие на асансьор
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Количество на строителните отпадъци
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Необходим транспорт и достъп до обекта
                </li>

            </ul>

            <p>
                След оглед на място ще получите индивидуална
                оферта, съобразена с необходимите дейности.
            </p>

        </section>

        <!-- Final contact -->
        <div class="gh-service-bottom-contact">

            <div>
                <h3>Предстои ви ремонт или преустройство?</h3>

                <p>
                    Свържете се с нас за оглед и индивидуална оферта
                    за къртене, чистене и извозване.
                </p>
            </div>

            <a href="tel:+359897383637" class="gh-service-call-button">
                <i class="fa fa-phone"></i>
                Обадете ни се
            </a>

        </div>

    </div>

@endsection
