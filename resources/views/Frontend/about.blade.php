<x-frontend>

@section('SEO')
    <title>За нас – Георгиев73 ООД | Цялостно строителство и довършителни ремонти</title>

    <meta name="description" content="Георгиев73 ООД – строителна компания, специализирана в изграждането на монолитни къщи, стоманени конструкции, промишлени и складови халета и довършителни ремонти в България.">
    <meta name="keywords" content="Георгиев73, Георги Георгиев, строителна фирма, монолитни къщи, стоманени конструкции, промишлени халета, складови халета, груб строеж, довършителни ремонти, строителство до ключ">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="googlebot" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="author" content="Георгиев73 ООД">
    <meta name="application-name" content="Георгиев73 ООД">

    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Георгиев73 ООД">
    <meta property="og:title" content="За нас – Георгиев73 ООД | Цялостно строителство и довършителни ремонти">
    <meta property="og:description" content="Три поколения строителен опит. Изграждане на монолитни къщи, стоманени конструкции, промишлени халета и довършителни ремонти в България.">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:locale" content="bg_BG">
    <meta property="og:image" content="https://georgiev73.wordpress.com/wp-content/uploads/2026/11/viber_d0b8d0b7d0bed0b1d180d0b0d0b6d0b5d0bdd0b8d0b5_2026-11-04_13-05-08-438.jpg">
    <meta property="og:image:secure_url" content="https://georgiev73.wordpress.com/wp-content/uploads/2026/11/viber_d0b8d0b7d0bed0b1d180d0b0d0b6d0b5d0bdd0b8d0b5_2026-11-04_13-05-08-438.jpg">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="1600">
    <meta property="og:image:height" content="1200">
    <meta property="og:image:alt" content="Георгиев73 ООД – Цялостно строителство и довършителни ремонти">

    {{-- Twitter Cards --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="За нас – Георгиев73 ООД">
    <meta name="twitter:description" content="Цялостно строителство на монолитни къщи, стоманени конструкции, промишлени халета и довършителни ремонти в България.">
    <meta name="twitter:image" content="https://georgiev73.wordpress.com/wp-content/uploads/2026/11/viber_d0b8d0b7d0bed0b1d180d0b0d0b6d0b5d0bdd0b8d0b5_2026-11-04_13-05-08-438.jpg?w=1200">
    <meta name="twitter:image:alt" content="Георгиев73 ООД – Строителна компания">

    {{-- Structured Data --}}
    <script type="application/ld+json">
        {
            "@@context": "https://schema.org",
            "@@type": "BreadcrumbList",
            "itemListElement": [
                {
                    "@@type": "ListItem",
                    "position": 1,
                    "name": "Начало",
                    "item": "{{ url('/') }}"
                },
                {
                    "@@type": "ListItem",
                    "position": 2,
                    "name": "За нас",
                    "item": "{{ url()->current() }}"
                }
            ]
        }
    </script>
@endsection

    <!-- Page title -->
    <div class="page_title_section">

        <div class="page_title_overlay"></div>

        <div class="page_header">

            <div class="container">

                <div class="row">

                    <div class="col-lg-7 col-md-7 col-xs-12 col-sm-7">

                        <h1>За нас</h1>

                    </div>

                    <div class="col-lg-5 col-md-5 col-xs-12 col-sm-5">

                        <div class="sub_title_section">

                            <ul class="sub_title">

                                <li>
                                    <a href="{{ url('/') }}">Начало</a>
                                    <i class="fa fa-angle-right" aria-hidden="true"></i>
                                </li>

                                <li>За нас</li>

                            </ul>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- About company -->
    <div class="tb_work_wrapper tb_toppadder100 tb_bottompadder100">

        <div class="container">

            <div class="row">

                <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">

                    <div class="tb_work_txt_wrapper tb_work_cmpny_wrapper">

                        <div class="abt_txt_box">

                            <div class="tb_left_heading_wraper">

                                <h4>Строителство с опит и отговорност</h4>

                                <h3>За <span>Георгиев73 ООД</span></h3>

                                <h2><span></span></h2>

                            </div>

                            <p>
                                <strong>Георгиев73 ООД</strong> е утвърдена строителна
                                компания, специализирана в изграждането на монолитни
                                къщи, сгради със стоманена конструкция, промишлени
                                и складови халета, както и в извършването на
                                цялостни довършителни ремонти.
                            </p>

                            <p>
                                С фокус върху високото качество, коректността
                                и прецизното изпълнение, фирмата развива своята
                                дейност на територията на България.
                            </p>

                            <p>
                                Нашата основна цел е да предложим на клиентите
                                си пълно спокойствие – една фирма да изпълни
                                цялата строителна дейност, без да се налага
                                да търсите, наемате и координирате отделни
                                изпълнители.
                            </p>

                            <div class="abt_list_wrapper">

                                <ul>

                                    <li>
                                        <a href="{{ route('services') }}">
                                            <i class="fa fa-arrow-circle-right"></i>
                                            Цялостно строителство от основи до ключ
                                        </a>
                                    </li>

                                    <li>
                                        <a href="{{ route('services') }}">
                                            <i class="fa fa-arrow-circle-right"></i>
                                            Вътрешни и външни довършителни ремонти
                                        </a>
                                    </li>

                                    <li>
                                        <a href="{{ route('services') }}">
                                            <i class="fa fa-arrow-circle-right"></i>
                                            Качество и коректно отношение
                                        </a>
                                    </li>

                                    <li>
                                        <a >
                                            <i class="fa fa-arrow-circle-right"></i>
                                            Индивидуален подход към всеки проект
                                        </a>
                                    </li>

                                </ul>

                            </div>

                            <div class="abt_btn_wrapper">

                                <a href="{{ route('services') }}">

                                    <div class="blob-btn abt_btn">

                                        Услуги и цени

                                        <span class="blob-btn__inner">

                                            <span class="blob-btn__blobs">
                                                <span class="blob-btn__blob"></span>
                                                <span class="blob-btn__blob"></span>
                                                <span class="blob-btn__blob"></span>
                                                <span class="blob-btn__blob"></span>
                                            </span>

                                        </span>

                                    </div>

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">

                    <div class="blog_box_wrapper cmpny_box_wrapper">

                        <div class="blog_img_wraper">

                            <img
                                src="{{ asset('images/about/georgi-georgiev.jpg') }}"
                                alt="Георги Георгиев – Георгиев73 ООД"
                                class="img-responsive shadow"
                            >

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Company history -->
 

    <!-- Company banner -->
    <div class="tb_botm_png_img_wrapper">

        <img src="{{ asset('images/btm_slide.png') }}" alt="">

    </div>

    <div class="vedio_Wrapper jarallax">

        <div class="service_overlay"></div>

        <div class="abt_overlay_left_img">

            <img src="{{ asset('images/team_ruler.png') }}" alt="">

        </div>

        <div class="abt_overlay_right_img">

            <img src="{{ asset('images/team_ruler2.png') }}" alt="">

        </div>

        <div class="container">

            <div class="row">

                <div class="tb_vedio_cntnt">

                    <h1>От основите до последния детайл</h1>

                    <h2>
                        Един изпълнител. Цялостно строителство.
                        Отговорност към всеки проект.
                    </h2>

                    <div class="abt_btn_wrapper">

                        <a href="tel:+359897383637">

                            <div class="blob-btn abt_btn">

                                <i class="fa fa-phone"></i>

                                0897 38 36 37

                                <span class="blob-btn__inner">

                                    <span class="blob-btn__blobs">
                                        <span class="blob-btn__blob"></span>
                                        <span class="blob-btn__blob"></span>
                                        <span class="blob-btn__blob"></span>
                                        <span class="blob-btn__blob"></span>
                                    </span>

                                </span>

                            </div>

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Main construction services -->
    <div class="tb_work_wrapper tb_toppadder100 tb_bottompadder100">

        <div class="container">

            <div class="row">

                <div class="col-md-7 col-lg-7 col-sm-12 col-xs-12">

                    <div class="tb_work_txt_wrapper tb_work_cmpny_wrapper">

                        <div class="abt_txt_box">

                            <div class="tb_left_heading_wraper">

                                <h4>Комплексни строителни решения</h4>

                                <h3>Нашите основни <span>дейности</span></h3>

                                <h2><span></span></h2>

                            </div>

                            <p>
                                Предлагаме комплексно изпълнение на строителни
                                и ремонтни дейности, съобразени с индивидуалните
                                потребности на всеки клиент и спецификата
                                на конкретния обект.
                            </p>

                            <div class="tb_bottompadder20">

                                <h4>
                                    <i class="fa fa-home"></i>
                                    Монолитно и стоманено строителство
                                </h4>

                                <p>
                                    Цялостно изграждане на монолитни
                                    еднофамилни къщи, жилищни и обществени
                                    сгради, сгради със стоманена конструкция,
                                    промишлени, складови и селскостопански халета.
                                </p>

                            </div>

                            <div class="tb_bottompadder20">

                                <h4>
                                    <i class="fa fa-building-o"></i>
                                    Груб строеж
                                </h4>

                                <p>
                                    Изкопни работи, кофраж, армировка,
                                    бетониране, монтаж на метални конструкции
                                    и зидария.
                                </p>

                            </div>

                            <div class="tb_bottompadder20">

                                <h4>
                                    <i class="fa fa-bolt"></i>
                                    ВиК и електроинсталации
                                </h4>

                                <p>
                                    Проектиране, изграждане и подмяна
                                    на водопроводни, канализационни
                                    и електрически инсталации.
                                </p>

                            </div>

                            <div class="tb_bottompadder20">

                                <h4>
                                    <i class="fa fa-paint-brush"></i>
                                    Довършителни работи
                                </h4>

                                <p>
                                    Доставка и монтаж на гипсокартон,
                                    изграждане на окачени тавани, преградни
                                    стени и предстенни обшивки, полагане
                                    на мазилки, шпакловки, замазки и боядисване.
                                </p>

                            </div>

                            <div class="tb_bottompadder20">

                                <h4>
                                    <i class="fa fa-tint"></i>
                                    Бани и облицовки
                                </h4>

                                <p>
                                    Професионално полагане на фаянс,
                                    теракот и гранитогрес, както и
                                    цялостно изграждане или ремонт
                                    на бани „до ключ“.
                                </p>

                            </div>

                            <div class="tb_bottompadder20">

                                <h4>
                                    <i class="fa fa-shield"></i>
                                    Топлоизолация и хидроизолация
                                </h4>

                                <p>
                                    Изграждане на външни и вътрешни
                                    топлоизолационни и хидроизолационни
                                    системи за енергийна ефективност
                                    и защита от влага.
                                </p>

                            </div>

                            <div class="tb_bottompadder20">

                                <h4>
                                    <i class="fa fa-wrench"></i>
                                    Изграждане и ремонт на покриви
                                </h4>

                                <p>
                                    Изграждане и ремонт на покривни
                                    конструкции, както и цялостно
                                    обновяване на апартаменти, къщи,
                                    вили, офиси и търговски площи.
                                </p>

                            </div>

                            <div class="abt_btn_wrapper">

                                <a href="{{ route('services') }}">

                                    <div class="blob-btn abt_btn">

                                        Всички услуги и цени

                                        <span class="blob-btn__inner">

                                            <span class="blob-btn__blobs">
                                                <span class="blob-btn__blob"></span>
                                                <span class="blob-btn__blob"></span>
                                                <span class="blob-btn__blob"></span>
                                                <span class="blob-btn__blob"></span>
                                            </span>

                                        </span>

                                    </div>

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="col-md-5 col-lg-5 col-sm-12 col-xs-12">

                    <div class="blog_box_wrapper cmpny_box_wrapper">

                        <div class="blog_img_wraper">

                            <img
                                src="{{ asset('/images/about/about-10.jpg') }}"
                                alt="Строителство на жилищни сгради"
                                class="img-responsive"
                                loading="lazy"
                            >

                        </div>

                    </div>

                    <div class="blog_box_wrapper cmpny_box_wrapper tb_toppadder30">

                        <div class="blog_img_wraper">

                            <img
                                src="{{ asset('images/about/about-11.jpg') }}"
                                alt="Изграждане на стоманени конструкции"
                                class="img-responsive"
                                loading="lazy"
                            >

                        </div>

                    </div>

                    <div class="blog_box_wrapper cmpny_box_wrapper tb_toppadder30">

                        <div class="blog_img_wraper">

                            <img
                                src="{{ asset('/images/about/about-12.jpg') }}"
                                alt="Довършителни строителни и ремонтни дейности"
                                class="img-responsive"
                                loading="lazy"
                            >

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Professional experience counters -->
    <div class="counter_section counter_wrapper">

        <section class="counter-section section-padding jarallax">

            <div class="container text-center">

                <div class="row">

                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">

                        <div class="counter_cntnt_box">

                            <div class="tb_icon tb_icon_2">

                                <div class="icon">
                                    <i class="fa fa-calendar"></i>
                                </div>

                            </div>

                            <div class="count-description tb_abt_count_txt">

                                <span class="timer">20</span>+

                                <h5 class="con1 con_1">
                                    Години професионален опит
                                </h5>

                            </div>

                        </div>

                    </div>

                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">

                        <div class="counter_cntnt_box">

                            <div class="tb_icon tb_icon_2">

                                <div class="icon">
                                    <i class="fa fa-users"></i>
                                </div>

                            </div>

                            <div class="count-description tb_abt_count_txt">

                                <span class="timer">3</span>

                                <h5 class="con2 con_1">
                                    Поколения строители
                                </h5>

                            </div>

                        </div>

                    </div>

                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">

                        <div class="counter_cntnt_box">

                            <div class="tb_icon tb_icon_2">

                                <div class="icon">
                                    <i class="fa fa-globe"></i>
                                </div>

                            </div>

                            <div class="count-description tb_abt_count_txt">

                                <span class="timer">36</span>

                                <h5 class="con2 con_1">
                                    Месеца опит в Лондон
                                </h5>

                            </div>

                        </div>

                    </div>

                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">

                        <div class="counter_cntnt_box">

                            <div class="tb_icon tb_icon_2">

                                <div class="icon">
                                    <i class="fa fa-building"></i>
                                </div>

                            </div>

                            <div class="count-description tb_abt_count_txt">

                                <span class="timer">7</span>

                                <h5 class="con4 con_1">
                                    Години опит като бригадир
                                </h5>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </section>

    </div>

    <!-- Georgi Georgiev professional CV -->
    <div class="tb_work_wrapper tb_toppadder100 tb_bottompadder100" id="georgi-georgiev">

        <div class="container">

            <div class="row">

                <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">

                    <div class="tb_work_txt_wrapper tb_work_cmpny_wrapper">

                        <div class="abt_txt_box">

                            <div class="tb_left_heading_wraper">

                                <h4>Човекът зад Георгиев73</h4>

                                <h3>Георги <span>Георгиев</span></h3>

                                <h2><span></span></h2>

                            </div>

                            <h4>Строителен техник и трето поколение строител</h4>

                            <p>
                                <strong>
                                    Здравейте и добре дошли в моята страница!
                                </strong>
                            </p>

                            <p>
                                Казвам се Георги Георгиев и съм трето поколение
                                строител. Строителството е моята професия,
                                семейна традиция и дейност, на която съм
                                посветил голяма част от живота си.
                            </p>

                            <p>
                                Работил съм във фирма „Маркан“ ООД като
                                бригадир на бригада за високо строителство
                                в продължение на седем години.
                            </p>

                            <p>
                                След това придобих международен професионален
                                опит в Лондон, където в продължение на
                                36 месеца се занимавах с вътрешни ремонти
                                и изграждане на зимни градини. Работил съм
                                и като фаянсаджия за хотелската верига
                                Premier Inn.
                            </p>

                            <p>
                                От 2012 г. работя в България в областта
                                на вътрешните и външните довършителни ремонти.
                                Днес чрез Георгиев73 ООД предлагаме цялостно
                                изграждане на монолитни и сглобяеми къщи
                                със заварена стоманена конструкция –
                                от основите до ключ.
                            </p>

                            <div class="abt_list_wrapper">

                                <ul>

                                    <li>
                                        <i class="fa fa-check-circle"></i>
                                        Строителен техник
                                    </li>

                                    <li>
                                        <i class="fa fa-check-circle"></i>
                                        Трето поколение строител
                                    </li>

                                    <li>
                                        <i class="fa fa-check-circle"></i>
                                        Професионален опит в България и Великобритания
                                    </li>

                                    <li>
                                        <i class="fa fa-check-circle"></i>
                                        Член на Камарата на строителите
                                    </li>

                                </ul>

                            </div>

                            <p>
                                За мен е важно всеки клиент да получи
                                коректно отношение, качествено изпълнение
                                и спокойствие по време на строителството
                                или ремонта на своя имот.
                            </p>

                            <p>
                                Потърсете ме, за да обсъдим вашия проект.
                                Пожелавам успех на всички, които посетиха
                                моята страница!
                            </p>

                            <p>
                                <strong>С уважение,</strong>
                                <br>
                                Георги Георгиев
                                <br>
                                Георгиев73 ООД
                            </p>

                            <div class="abt_btn_wrapper">

                                <a href="tel:+359897383637">

                                    <div class="blob-btn abt_btn">

                                        <i class="fa fa-phone"></i>

                                        Свържете се с мен

                                        <span class="blob-btn__inner">

                                            <span class="blob-btn__blobs">
                                                <span class="blob-btn__blob"></span>
                                                <span class="blob-btn__blob"></span>
                                                <span class="blob-btn__blob"></span>
                                                <span class="blob-btn__blob"></span>
                                            </span>

                                        </span>

                                    </div>

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">

                    <div class="blog_box_wrapper cmpny_box_wrapper">

                        <div class="blog_img_wraper">

                            <img
                                src="{{ asset('images/about/georgi-portrait.jpg') }}"
                                alt="Георги Георгиев – строителен техник"
                                class="img-responsive"
                                loading="lazy"
                            >

                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Contact section -->
    <div class="tb_estimate_form_wrapper tb_toppadder90 tb_bottompadder90">

        <div class="container">

            <div class="row">

                <div class="col-lg-7 col-md-7 col-sm-12 col-xs-12">

                    <div class="tb_work_txt_wrapper">

                        <div class="abt_txt_box">

                            <div class="tb_left_heading_wraper">

                                <h4>Нека обсъдим вашия проект</h4>

                                <h3>Свържете се <span>с нас</span></h3>

                                <h2><span></span></h2>

                            </div>

                            <p>
                                Планирате изграждане на къща, цялостен ремонт
                                на жилище или имате нужда от конкретна
                                строителна услуга?
                            </p>

                            <p>
                                Свържете се с нас, за да обсъдим необходимите
                                дейности, възможностите за изпълнение,
                                оглед на място и изготвяне на индивидуална
                                оферта.
                            </p>

                            <p>
                                Можете да се свържете с нас по телефона,
                                чрез Viber, WhatsApp или електронна поща.
                            </p>

                            <div class="abt_btn_wrapper">

                                <a >

                                    <div class="blob-btn abt_btn">

                                        Изпратете запитване

                                        <span class="blob-btn__inner">

                                            <span class="blob-btn__blobs">
                                                <span class="blob-btn__blob"></span>
                                                <span class="blob-btn__blob"></span>
                                                <span class="blob-btn__blob"></span>
                                                <span class="blob-btn__blob"></span>
                                            </span>

                                        </span>

                                    </div>

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="col-md-5 col-lg-5 col-sm-12 col-xs-12">

                    <div class="georgiev-contact-card">

                        <div class="georgiev-contact-icon">

                            <i class="fa fa-phone"></i>

                        </div>

                        <span class="georgiev-contact-subtitle">
                            ВИНАГИ НАСРЕЩА
                        </span>

                        <h3>Георги Георгиев</h3>

                        <p>
                            Строителен техник
                            <br>
                            Георгиев73 ООД
                        </p>

                        <div class="georgiev-contact-divider"></div>

                        <span class="georgiev-contact-label">
                            Телефон за връзка
                        </span>

                        <a href="tel:+359897383637" class="georgiev-contact-phone">

                            0897 38 36 37

                        </a>

                        <a href="tel:+359897383637" class="georgiev-contact-button">

                            <i class="fa fa-phone"></i>

                            Обадете ни се

                        </a>

                        <div class="georgiev-contact-divider"></div>

                        <div class="abt_list_wrapper">

                            <ul>

                                <li>

                                    <a href="viber://chat?number=%2B359897383637">

                                        <i class="fa fa-commenting"></i>

                                        Пишете ни във Viber

                                    </a>

                                </li>

                                <li>

                                    <a href="https://wa.me/359897383637" target="_blank" rel="noopener noreferrer">

                                        <i class="fa fa-whatsapp"></i>

                                        Пишете ни в WhatsApp

                                    </a>

                                </li>

                                <li>

                                    <a href="mailto:georgiev.2973@abv.bg">

                                        <i class="fa fa-envelope-o"></i>

                                        georgiev.2973@abv.bg

                                    </a>

                                </li>

                            </ul>

                        </div>

                        <div class="georgiev-contact-note">

                            <i class="fa fa-check-circle"></i>

                            Индивидуален подход към всеки клиент

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-frontend>
