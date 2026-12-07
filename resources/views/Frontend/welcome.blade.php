<x-frontend>

    @section('SEO')
        <title>Вътрешни и външни довършителни ремонти | Георгиев73 ООД</title>
        <meta name="description" content="Георгиев73 ООД – вътрешни и външни довършителни ремонти, машинно боядисване на халета, фасади и промишлени сгради, изграждане на монолитни и сглобяеми къщи. Качествен ремонт, договор, срок и гаранция.">
        <meta name="keywords" content="Георгиев73, Георги Георгиев, ремонти, довършителни ремонти, вътрешни ремонти, външни ремонти, машинно боядисване, боядисване на халета, боядисване на фасади, строителство до ключ, монолитни къщи, стоманени конструкции">
        <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
        <meta name="googlebot" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
        <meta name="author" content="Георгиев73 ООД">
        <meta name="application-name" content="Георгиев73 ООД">

        <link rel="canonical" href="{{ url('/') }}">

        {{-- Open Graph --}}
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="Георгиев73 ООД">
        <meta property="og:title" content="Вътрешни и външни довършителни ремонти | Георгиев73 ООД">
        <meta property="og:description" content="Качествен ремонт, договор, срок и гаранция. Професионални строителни услуги, машинно боядисване и цялостни довършителни ремонти.">
        <meta property="og:url" content="{{ url('/') }}">
        <meta property="og:locale" content="bg_BG">
        <meta property="og:image" content="https://i0.wp.com/georgiev73.wordpress.com/wp-content/uploads/2026/08/1000007025.jpg?fit=904%2C1200&amp;ssl=1">
        <meta property="og:image:secure_url" content="https://i0.wp.com/georgiev73.wordpress.com/wp-content/uploads/2026/08/1000007025.jpg?fit=904%2C1200&amp;ssl=1">
        <meta property="og:image:type" content="image/jpeg">
        <meta property="og:image:width" content="904">
        <meta property="og:image:height" content="1200">
        <meta property="og:image:alt" content="Георгиев73 ООД – строителство и довършителни ремонти">

        {{-- Twitter Cards --}}
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="Вътрешни и външни довършителни ремонти | Георгиев73 ООД">
        <meta name="twitter:description" content="Качествен ремонт, договор, срок и гаранция. Професионални строителни услуги и машинно боядисване.">
        <meta name="twitter:image" content="https://i0.wp.com/georgiev73.wordpress.com/wp-content/uploads/2026/08/1000007025.jpg?fit=904%2C1200&amp;ssl=1&amp;w=1200">
        <meta name="twitter:image:alt" content="Георгиев73 ООД – професионални строителни услуги">

        {{-- Structured Data --}}
        <script type="application/ld+json">
            {
                "@@context": "https://schema.org",
                "@@graph": [
                    {
                        "@@type": "Organization",
                        "@@id": "{{ url('/') }}/#organization",
                        "name": "Георгиев73 ООД",
                        "url": "{{ url('/') }}",
                        "description": "Вътрешни и външни довършителни ремонти, машинно боядисване и цялостно строителство.",
                        "telephone": "+359897383637",
                        "email": "georgiev.2973@abv.bg",
                        "logo": {
                            "@@type": "ImageObject",
                            "url": "https://georgiev73.wordpress.com/wp-content/uploads/2013/07/cropped-d0b1d0bed18fd0b4d0b8d181d0b2d0b0d0bdd0b5-122.jpg"
                        }
                    },
                    {
                        "@@type": "WebSite",
                        "@@id": "{{ url('/') }}/#website",
                        "name": "Георгиев73 ООД",
                        "url": "{{ url('/') }}",
                        "description": "Качествен ремонт, договор, срок и гаранция.",
                        "inLanguage": "bg-BG",
                        "publisher": {
                            "@@id": "{{ url('/') }}/#organization"
                        }
                    }
                ]
            }
        </script>
    @endsection

    <div class="georgiev-home">

        <!-- Hero section -->
        <section class="gh-hero">
            <div class="container">
                <div class="gh-hero-grid">

                    <div class="gh-hero-content">

                        <span class="gh-eyebrow">
                            <i class="fa fa-check-circle"></i>
                            Георгиев73 ООД
                        </span>

                        <h1>
                            Вътрешни и външни
                            <span>довършителни ремонти</span>
                        </h1>

                        <p class="gh-hero-description">
                            Професионални строителни услуги, цялостни ремонти,
                            машинно боядисване и изграждане на къщи от основите
                            до ключ. Опит, отговорност и индивидуално отношение
                            към всеки клиент.
                        </p>

                        <div class="gh-hero-benefits">
                            <span><i class="fa fa-check"></i> Качествено изпълнение</span>
                            <span><i class="fa fa-check"></i> Договор и срок</span>
                            <span><i class="fa fa-check"></i> Гаранция</span>
                            <span><i class="fa fa-check"></i> Индивидуална оферта</span>
                        </div>

                        <div class="gh-actions">
                            <a href="tel:+359897383637" class="gh-btn gh-btn-primary">
                                <i class="fa fa-phone"></i>
                                0897 38 36 37
                            </a>

                            <a href="#gh-services" class="gh-btn gh-btn-secondary">
                                Нашите услуги
                                <i class="fa fa-arrow-down"></i>
                            </a>
                        </div>

                        <div class="gh-hero-note">
                            <i class="fa fa-info-circle"></i>
                            Актуални цени след оглед на обекта.
                        </div>

                    </div>

                    <div class="gh-hero-visual">

                        <div class="gh-hero-image">
                            <img src="{{ asset('images/about/georgi-portrait.jpg') }}"
                                 alt="Георги Георгиев – строителен техник и специалист по довършителни ремонти"
                                 fetchpriority="high">
                        </div>

                        <div class="gh-hero-person">
                            <div class="gh-person-icon">
                                <i class="fa fa-hard-hat"></i>
                            </div>

                            <div>
                                <strong>Георги Георгиев</strong>
                                <span>Строителен техник</span>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </section>

        <!-- Advantages -->
        <section class="gh-advantages">
            <div class="container">
                <div class="gh-advantages-grid">

                    <div class="gh-advantage">
                        <i class="fa fa-users"></i>
                        <div>
                            <h3>Трето поколение строител</h3>
                            <p>Професионален опит и семейна традиция.</p>
                        </div>
                    </div>

                    <div class="gh-advantage">
                        <i class="fa fa-file-text-o"></i>
                        <div>
                            <h3>Работа с договор</h3>
                            <p>Ясно договорени условия и срокове.</p>
                        </div>
                    </div>

                    <div class="gh-advantage">
                        <i class="fa fa-shield"></i>
                        <div>
                            <h3>Гаранция за изпълнение</h3>
                            <p>Отговорност към извършените дейности.</p>
                        </div>
                    </div>

                    <div class="gh-advantage">
                        <i class="fa fa-wrench"></i>
                        <div>
                            <h3>Професионална техника</h3>
                            <p>Възможност за работа на големи площи.</p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- Services -->
        <section class="gh-services gh-section" id="gh-services">
            <div class="container">

                <div class="gh-section-heading">
                    <span class="gh-eyebrow">Какво предлагаме</span>

                    <h2>Нашите <span>строителни услуги</span></h2>

                    <p>
                        От довършителни ремонти на жилища до боядисване
                        на промишлени обекти и цялостно изграждане на къщи.
                    </p>
                </div>

                <div class="gh-services-grid">

                    <article class="gh-service-card">
                        <div class="gh-service-image">
                            <img src="{{ asset('images/home/services/interior.jpg') }}"
                                 alt="Вътрешни довършителни ремонти"
                                 loading="lazy">
                        </div>

                        <div class="gh-service-content">
                            <div class="gh-service-icon">
                                <i class="fa fa-home"></i>
                            </div>

                            <h3>Вътрешни довършителни ремонти</h3>

                            <p>
                                Цялостно обновяване на жилищни и бизнес помещения,
                                шпакловка, боядисване и довършителни строителни дейности.
                            </p>

                            <a href="#gh-contact">
                                Направете запитване <i class="fa fa-angle-right"></i>
                            </a>
                        </div>
                    </article>

                    <article class="gh-service-card">
                        <div class="gh-service-image">
                            <img src="{{ asset('images/home/services/exterior.jpg') }}"
                                 alt="Външни ремонти и обновяване на фасади"
                                 loading="lazy">
                        </div>

                        <div class="gh-service-content">
                            <div class="gh-service-icon">
                                <i class="fa fa-building-o"></i>
                            </div>

                            <h3>Външни ремонти и фасади</h3>

                            <p>
                                Външни довършителни ремонти, обновяване
                                и боядисване на фасади на жилищни,
                                търговски и промишлени сгради.
                            </p>

                            <a href="#gh-contact">
                                Направете запитване <i class="fa fa-angle-right"></i>
                            </a>
                        </div>
                    </article>

                    <article class="gh-service-card">
                        <div class="gh-service-image">
                            <img src="{{ asset('images/home/services/painting.jpg') }}"
                                 alt="Професионално машинно боядисване"
                                 loading="lazy">
                        </div>

                        <div class="gh-service-content">
                            <div class="gh-service-icon">
                                <i class="fa fa-paint-brush"></i>
                            </div>

                            <h3>Машинно боядисване</h3>

                            <p>
                                Професионално боядисване на големи площи,
                                халета, складове, спортни зали и промишлени
                                сгради със специализирана техника.
                            </p>

                            <a href="#gh-contact">
                                Направете запитване <i class="fa fa-angle-right"></i>
                            </a>
                        </div>
                    </article>

                    <article class="gh-service-card">
                        <div class="gh-service-image">
                            <img src="{{ asset('images/home/services/tiles.jpg') }}"
                                 alt="Полагане на фаянс и облицовки"
                                 loading="lazy">
                        </div>

                        <div class="gh-service-content">
                            <div class="gh-service-icon">
                                <i class="fa fa-th-large"></i>
                            </div>

                            <h3>Фаянс и облицовки</h3>

                            <p>
                                Полагане на фаянс, теракот и облицовки
                                при ремонт и обновяване на жилищни,
                                хотелски и търговски помещения.
                            </p>

                            <a href="#gh-contact">
                                Направете запитване <i class="fa fa-angle-right"></i>
                            </a>
                        </div>
                    </article>

                    <article class="gh-service-card">
                        <div class="gh-service-image">
                            <img src="{{ asset('images/home/services/construction.jpg') }}"
                                 alt="Строителство на монолитни къщи"
                                 loading="lazy">
                        </div>

                        <div class="gh-service-content">
                            <div class="gh-service-icon">
                                <i class="fa fa-cubes"></i>
                            </div>

                            <h3>Строителство на монолитни къщи</h3>

                            <p>
                                Цялостно изграждане на монолитни жилищни
                                сгради – от основите и грубия строеж
                                до завършването на обекта до ключ.
                            </p>

                            <a href="#gh-contact">
                                Направете запитване <i class="fa fa-angle-right"></i>
                            </a>
                        </div>
                    </article>

                    <article class="gh-service-card">
                        <div class="gh-service-image">
                            <img src="{{ asset('images/home/services/steel.jpg') }}"
                                 alt="Сглобяеми къщи и стоманени конструкции"
                                 loading="lazy">
                        </div>

                        <div class="gh-service-content">
                            <div class="gh-service-icon">
                                <i class="fa fa-industry"></i>
                            </div>

                            <h3>Сглобяеми къщи и стоманени конструкции</h3>

                            <p>
                                Изграждане на сглобяеми къщи със заварена
                                стоманена конструкция и изпълнение
                                на необходимите довършителни дейности.
                            </p>

                            <a href="#gh-contact">
                                Направете запитване <i class="fa fa-angle-right"></i>
                            </a>
                        </div>
                    </article>

                </div>
            </div>
        </section>

             <!-- Counter section -->
        <div class="counter_section">
            <div class="counter_overlay">

                <div class="cnt_overlay_left_img">
                    <img src="{{ asset('images/cnt_ruler.png') }}" alt="">
                </div>

                <div class="cnt_overlay_right_img">
                    <img src="{{ asset('images/cnt_ruler2.png') }}" alt="">
                </div>

                <section class="counter-section section-padding" data-stellar-background-ratio="0.5">
                    <div class="container text-center">
                        <div class="row">

                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                <div class="counter_cntnt_box">
                                    <div class="tb_icon">
                                        <div class="icon">
                                            <i class="fa fa-users"></i>
                                        </div>
                                    </div>

                                    <div class="count-description">
                                        <span class="timer">3</span>
                                        <h5 class="con1">Поколения строители</h5>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                <div class="counter_cntnt_box">
                                    <div class="tb_icon">
                                        <div class="icon">
                                            <i class="fa fa-building"></i>
                                        </div>
                                    </div>

                                    <div class="count-description">
                                        <span class="timer">7</span>
                                        <h5 class="con2">Години като бригадир</h5>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                <div class="counter_cntnt_box">
                                    <div class="tb_icon">
                                        <div class="icon">
                                            <i class="fa fa-globe"></i>
                                        </div>
                                    </div>

                                    <div class="count-description">
                                        <span class="timer">36</span>
                                        <h5 class="con2">Месеца опит в Лондон</h5>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                <div class="counter_cntnt_box">
                                    <div class="tb_icon">
                                        <div class="icon">
                                            <i class="fa fa-calendar"></i>
                                        </div>
                                    </div>

                                    <div class="count-description">
                                        <span class="timer">2012</span>
                                        <h5 class="con4">В България от</h5>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </section>

            </div>
        </div>

        <!-- About Georgi Georgiev -->
        <section class="gh-about gh-section" id="gh-about">
            <div class="container">
                <div class="gh-about-grid">

                    <div class="gh-about-visual">
                        <img src="{{ asset('/images/willcomen.jpeg') }}"
                             alt="Георги Георгиев – професионален опит в строителството"
                             loading="lazy">

                        <div class="gh-about-label">
                            <strong>3 поколения</strong>
                            <span>Строителен опит и традиция</span>
                        </div>
                    </div>

                    <div class="gh-about-content">

                        <span class="gh-eyebrow">Кой стои зад Георгиев73 ООД?</span>

                        <h2>Здравейте, аз съм <span>Георги Георгиев.</span></h2>

                        <h3>Строителен техник и трето поколение строител</h3>

                        <p>
                            Строителството е моята професия и семейна традиция.
                            В продължение на седем години работих във фирма
                            „Маркан“ ООД като бригадир на бригада за високо строителство.
                        </p>

                        <p>
                            След това продължих професионалното си развитие
                            в Лондон, където в рамките на три години се занимавах
                            с вътрешни ремонти и изграждане на зимни градини.
                            Работил съм и като фаянсаджия за хотелската верига Premier Inn.
                        </p>

                        <p>
                            От 2012 г. работя в България, като извършвам
                            вътрешни и външни довършителни ремонти,
                            машинно боядисване и цялостно строителство.
                        </p>

                        <div class="gh-about-checklist">
                            <div>
                                <i class="fa fa-check-circle"></i>
                                Строителен техник
                            </div>

                            <div>
                                <i class="fa fa-check-circle"></i>
                                Член на Камарата на строителите
                            </div>

                            <div>
                                <i class="fa fa-check-circle"></i>
                                Професионален опит в България и Великобритания
                            </div>

                            <div>
                                <i class="fa fa-check-circle"></i>
                                Индивидуално отношение към всеки проект
                            </div>
                        </div>

                        <div class="gh-actions">
                            <a href="{{ url('/kratko-cv') }}" class="gh-btn gh-btn-primary">
                                Повече за мен
                                <i class="fa fa-angle-right"></i>
                            </a>
                        </div>

                    </div>

                </div>
            </div>
        </section>

           <!-- Contact section -->
        <section class="gh-contact gh-section" id="gh-contact">
            <div class="container">
                <div class="gh-contact-grid">

                    <div class="gh-contact-content">

                        <span class="gh-eyebrow">Нека работим заедно</span>

                        <h2>Планирате ремонт <span>или строителство?</span></h2>

                        <p>
                            Независимо дали имате нужда от ремонт на жилище,
                            боядисване на промишлено хале или изграждане
                            на къща, можете да се свържете директно с мен.
                        </p>

                        <p>
                            Ще обсъдим вашия проект, необходимите дейности
                            и възможностите за изпълнение. Актуални цени
                            се предоставят след оглед на обекта.
                        </p>

                        <div class="gh-contact-benefits">
                            <span><i class="fa fa-check-circle"></i> Индивидуална оферта</span>
                            <span><i class="fa fa-check-circle"></i> Работа с договор</span>
                            <span><i class="fa fa-check-circle"></i> Експресни поръчки при възможност</span>
                        </div>

                        <a href="tel:+359897383637" class="gh-btn gh-btn-primary">
                            <i class="fa fa-phone"></i>
                            Обадете се за консултация
                        </a>

                    </div>

                    <div class="gh-contact-card">

                        <div class="gh-contact-icon">
                            <i class="fa fa-phone"></i>
                        </div>

                        <span class="gh-eyebrow">Директен контакт</span>

                        <h3>Георги Георгиев</h3>

                        <p>Строителен техник | Георгиев73 ООД</p>

                        <div class="gh-contact-divider"></div>

                        <span class="gh-contact-label">Телефон за връзка</span>

                        <a href="tel:+359897383637" class="gh-contact-phone">
                            0897 38 36 37
                        </a>

                        <div class="gh-contact-links">

                            <a href="viber://chat?number=%2B359897383637">
                                <i class="fa fa-commenting"></i>
                                Пишете във Viber
                                <i class="fa fa-angle-right"></i>
                            </a>


                            <a href="mailto:georgiev.2973@abv.bg">
                                <i class="fa fa-envelope-o"></i>
                                georgiev.2973@abv.bg
                                <i class="fa fa-angle-right"></i>
                            </a>

                        </div>

                    </div>

                </div>
            </div>
        </section>


        <!-- Project gallery -->
        <section class="gh-gallery gh-section" id="gh-gallery">
            <div class="container">

                <div class="gh-section-heading">
                    <span class="gh-eyebrow">Нашата работа в снимки</span>

                    <h2>Реализирани <span>проекти</span></h2>

                    <p>
                        Разгледайте снимки от изпълнени строителни обекти,
                        довършителни ремонти и машинно боядисване.
                    </p>
                </div>

                <div class="gh-gallery-grid">

                    @foreach ($images as $image)
                        <a href="{{ $image }}" class="gh-gallery-item" data-fancybox="home-gallery">

                            <img src="{{ $image }}"
                                 alt="Реализиран строителен проект от Георгиев73 ООД"
                                 loading="lazy">

                            <span class="gh-gallery-overlay">
                                <i class="fa fa-search-plus"></i>
                            </span>

                        </a>
                    @endforeach

                </div>

                @if ($images->isEmpty())
                    <p class="gh-gallery-empty">
                        Очаквайте скоро снимки от нашите реализирани проекти.
                    </p>
                @endif

            </div>
        </section>



    </div>

    <script>


$(document).ready(function () {
    $('[data-fancybox]').fancybox({
        loop: true,
        buttons: ["zoom", "slideShow", "fullScreen", "thumbs", "close"],
        animationEffect: "zoom",
        transitionEffect: "slide",
        transitionDuration: 400,
        infobar: true,
        arrows: true
    });
});


    </script>

</x-frontend>
