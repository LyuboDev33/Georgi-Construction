@extends('Frontend.services.index')

@section('SEO')
    <title>Ремонт на баня – Бани и санитарни услуги, цени | Георгиев73</title>

    <meta name="description"
        content="Професионален ремонт на бани и санитарни помещения в София. Цялостен ремонт на баня, лепене на фаянс, теракот и гранитогрес, хидроизолация, ВиК инсталации и монтаж на санитария. Разгледайте нашите цени за труд.">

    <meta name="keywords"
        content="ремонт на баня София, цялостен ремонт на баня, ремонт на баня цени, ремонт на баня до ключ, майстор за баня София, бани и санитарни услуги, лепене на плочки, лепене на плочки цена на квадратен метър, лепене на фаянс, лепене на теракот, лепене на гранитогрес, хидроизолация на баня, изграждане на баня, ремонт на санитарни помещения, монтаж на санитария, монтаж на душ кабина, монтаж на мивка, монтаж на моноблок, монтаж на вградено казанче, ВиК ремонт на баня, фугиране на плочки, довършителни ремонти София, Георгиев73">

    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="googlebot" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="author" content="Георгиев73 ООД">
    <meta name="application-name" content="Георгиев73 ООД">

    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Георгиев73 ООД">
    <meta property="og:locale" content="bg_BG">
    <meta property="og:title" content="Цялостен ремонт на баня – Бани и санитарни услуги | Георгиев73">
    <meta property="og:description"
        content="Изграждане и ремонт на бани и санитарни помещения. Лепене на фаянс, теракот и гранитогрес, хидроизолация, ВиК инсталации и монтаж на санитарно оборудване.">

    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/services/bani/viber_image_2026-12-12_17-37-55-063.jpg') }}">
    <meta property="og:image:secure_url" content="{{ secure_asset('images/services/bani/viber_image_2026-12-12_17-37-55-063.jpg') }}">
    <meta property="og:image:alt" content="Ремонт на баня от Георгиев73 ООД">

    {{-- Twitter Cards --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Ремонт на баня – Цени и санитарни услуги | Георгиев73">
    <meta name="twitter:description"
        content="Професионален ремонт на бани, полагане на плочки, хидроизолация и монтаж на санитарно оборудване. Разгледайте нашите услуги и цени за труд.">

    <meta name="twitter:image" content="{{ asset('images/services/bani/viber_image_2026-12-12_17-37-55-063.jpg') }}">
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
                    <h2>Бани и санитарни услуги – цени за труд</h2>
                    <p>Цялостен ремонт на бани, полагане на плочки и монтаж на санитарно оборудване.</p>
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

                <a href="{{ asset('images/services/bani/viber_image_2026-12-12_17-37-55-063.jpg') }}"
                    data-fancybox="bani-gallery">

                    <img
                        src="{{ asset('images/services/bani/viber_image_2026-12-12_17-37-55-063.jpg') }}"
                        alt="Ремонт на баня от Георгиев73 ООД"
                        loading="lazy"
                    >

                </a>

                <div class="gh-service-image-label">
                    Бани и санитарни помещения
                </div>

            </div>

            <div class="gh-service-overview-content">

                <span class="gh-service-eyebrow">ПРОФЕСИОНАЛНИ РЕМОНТИ НА БАНИ</span>

                <h2>Цялостен ремонт на <span>бани и санитарни помещения</span></h2>

                <p>
                    Георгиев73 ООД предлага изграждане и ремонт
                    на бани, тоалетни и санитарни помещения
                    в апартаменти, къщи, офиси и търговски обекти.
                </p>

                <p>
                    Изпълняваме както цялостни ремонти, така и
                    отделни ремонтни дейности – от подготовката
                    на основата и изграждането на ВиК инсталацията
                    до полагането на плочки и монтажа на санитария.
                </p>

                <ul class="gh-service-checklist">

                    <li>
                        <i class="fa fa-check-circle"></i>
                        Цялостен ремонт на баня
                    </li>

                    <li>
                        <i class="fa fa-check-circle"></i>
                        Лепене на фаянс, теракот и гранитогрес
                    </li>

                    <li>
                        <i class="fa fa-check-circle"></i>
                        Полагане на хидроизолация
                    </li>

                    <li>
                        <i class="fa fa-check-circle"></i>
                        Изграждане и подмяна на ВиК инсталации
                    </li>

                    <li>
                        <i class="fa fa-check-circle"></i>
                        Монтаж на санитарно оборудване
                    </li>

                    <li>
                        <i class="fa fa-check-circle"></i>
                        Фугиране и довършителни дейности
                    </li>

                </ul>

            </div>

        </section>

        <!-- Types of bathroom services -->
        <section class="gh-service-types">

            <div class="gh-service-section-heading">

                <span class="gh-service-eyebrow">КАКВО ПРЕДЛАГАМЕ</span>

                <h2>Изграждане и <span>ремонт на бани</span></h2>

                <p>
                    Практични и естетически издържани решения,
                    съобразени с размерите на помещението,
                    предпочитанията и бюджета на клиента.
                </p>

            </div>

            <div class="gh-service-types-grid">

                <!-- Bathroom tiles -->
                <article class="gh-service-type-card">

                    <a href="{{ asset('images/services/bani/viber_image_2026-12-12_17-37-56-869.jpg') }}"
                        data-fancybox="bani-gallery">

                        <img
                            src="{{ asset('images/services/bani/viber_image_2026-12-12_17-37-56-869.jpg') }}"
                            class="gh-service-type-image"
                            alt="Ремонт и довършителни дейности в баня"
                            loading="lazy"
                        >

                    </a>

                    <div class="gh-service-type-content">

                        <h3>Лепене на фаянс, теракот и гранитогрес</h3>

                        <p>
                            Професионално полагане на стенни
                            и подови облицовки с внимание към
                            нивелацията, разположението на плочките,
                            оформянето на ъглите и фугите.
                        </p>

                        <ul class="gh-service-checklist">

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Лепене на стенни и подови плочки
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Полагане на фаянс и теракот
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Полагане на гранитогрес
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Оформяне на отвори, ръбове и ъгли
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Фугиране и силикониране
                            </li>

                        </ul>

                    </div>

                </article>

                <!-- Complete bathroom renovation -->
                <article class="gh-service-type-card">

                    <a href="{{ asset('images/services/bani/viber_image_2026-12-12_17-37-57-709.jpg') }}"
                        data-fancybox="bani-gallery">

                        <img
                            src="{{ asset('images/services/bani/viber_image_2026-12-12_17-37-57-709.jpg') }}"
                            class="gh-service-type-image"
                            alt="Бани и санитарни помещения – Георгиев73"
                            loading="lazy"
                        >

                    </a>

                    <div class="gh-service-type-content">

                        <h3>Цялостен ремонт и монтаж на санитария</h3>

                        <p>
                            Обновяване на съществуващи бани
                            и изграждане на нови санитарни
                            помещения – от основните строителни
                            дейности до окончателното оборудване.
                        </p>

                        <ul class="gh-service-checklist">

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Демонтаж на старо санитарно оборудване
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Подготовка на стени и подове
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Изграждане на ВиК инсталации
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Монтаж на мивки, тоалетни и душ батерии
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Довършителни ремонтни дейности
                            </li>

                        </ul>

                    </div>

                </article>

            </div>

        </section>

        <!-- Renovation stages -->
        <section class="gh-service-text-overview">

            <span class="gh-service-eyebrow">ОТ НАЧАЛОТО ДО КРАЙНИЯ РЕЗУЛТАТ</span>

            <h2>Как протича <span>цялостният ремонт на баня?</span></h2>

            <p>
                Ремонтът на банята включва няколко последователни
                етапа, които трябва да бъдат правилно планирани
                и изпълнени. Добрата подготовка е от съществено
                значение за дълготрайността и функционалността
                на санитарното помещение.
            </p>

            <h3>1. Демонтаж и подготовка на помещението</h3>

            <p>
                При ремонт на съществуваща баня се извършва
                демонтаж на старите плочки, санитарното оборудване
                и ненужните елементи. Стените и подът се подготвят
                за изграждане на новите инсталации и облицовки.
            </p>

            <h3>2. Изграждане на ВиК и електроинсталации</h3>

            <p>
                Водопроводните, канализационните и електрическите
                изводи се съобразяват с бъдещото разположение
                на мивката, тоалетната, душа, бойлера,
                осветлението и останалото оборудване.
            </p>

            <h3>3. Изравняване на стени и подове</h3>

            <p>
                Подготвят се равни и стабилни повърхности
                за последващо полагане на облицовките.
                При необходимост се изпълняват мазилки,
                замазки и необходимите наклони към подовите сифони.
            </p>

            <h3>4. Полагане на хидроизолация</h3>

            <p>
                Изпълнява се подходяща хидроизолационна система
                в зоните, изложени на влага и директен контакт
                с вода, с особено внимание към ъглите,
                връзките между стените и пода и зоните около сифоните.
            </p>

            <h3>5. Лепене и фугиране на плочки</h3>

            <p>
                Полагат се избраните стенни и подови облицовки
                съобразно предварително уточненото разположение.
                Следват фугиране, оформяне на детайлите
                и уплътняване на необходимите връзки.
            </p>

            <h3>6. Монтаж на санитарно оборудване</h3>

            <p>
                Последният етап включва монтаж и свързване
                на санитарното оборудване, аксесоарите
                и останалите елементи, необходими за
                нормалното използване на банята.
            </p>

        </section>

        <!-- Waterproofing -->
        <section class="gh-service-text-overview">

            <span class="gh-service-eyebrow">ЗАЩИТА ОТ ВЛАГА И ТЕЧОВЕ</span>

            <h2>Хидроизолация на <span>бани и мокри помещения</span></h2>

            <p>
                Хидроизолацията е един от най-важните етапи
                при изграждането на баня. Плочките и фугите
                сами по себе си не осигуряват пълна защита
                срещу проникване на вода в основата.
            </p>

            <p>
                Правилно изпълнената хидроизолация намалява
                риска от проникване на влага, образуване на мухъл,
                увреждане на строителните материали и течове
                към съседни помещения.
            </p>

            <ul class="gh-service-checklist">

                <li>
                    <i class="fa fa-check-circle"></i>
                    Подготовка и грундиране на основата
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Хидроизолация на подове и мокри зони
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Обработка на вътрешни ъгли и връзки
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Уплътняване около сифони и тръбни изводи
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Подготовка за последващо полагане на плочки
                </li>

            </ul>

        </section>

        <!-- Sanitary equipment -->
        <section class="gh-service-text-overview">

            <span class="gh-service-eyebrow">САНИТАРНО ОБОРУДВАНЕ</span>

            <h2>Монтаж на <span>санитария и аксесоари</span></h2>

            <p>
                Предлагаме монтаж и свързване на санитарно
                оборудване както при цялостен ремонт на баня,
                така и при подмяна на отделни елементи
                в съществуващи санитарни помещения.
            </p>

            <ul class="gh-service-checklist">

                <li>
                    <i class="fa fa-check-circle"></i>
                    Монтаж на мивки, ботуши и полуботуши
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Монтаж на тоалетни и моноблокове
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Монтаж на вградени казанчета
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Монтаж на душ батерии и смесители
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Монтаж на подови сифони
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Монтаж на аксесоари за баня
                </li>

            </ul>

            <p>
                При монтажа се обръща внимание на правилното
                позициониране, надеждното закрепване,
                уплътняването и проверката на водопроводните
                и канализационните връзки.
            </p>

        </section>

        <!-- Pricing information -->
        <section class="gh-service-text-overview">

            <span class="gh-service-eyebrow">ИНДИВИДУАЛНА ОФЕРТА</span>

            <h2>Колко струва <span>ремонтът на баня?</span></h2>

            <p>
                Цената за ремонт на баня зависи от състоянието
                на помещението, неговата квадратура, избраните
                материали и обема на необходимите строителни
                и монтажни дейности.
            </p>

            <h3>Основни фактори, определящи цената:</h3>

            <ul class="gh-service-checklist">

                <li>
                    <i class="fa fa-check-circle"></i>
                    Квадратура на стените и пода
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Необходимост от къртене и демонтаж
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Състояние на съществуващата ВиК инсталация
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Необходимост от мазилки, замазки и хидроизолация
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Вид, размер и начин на полагане на плочките
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Брой и вид на санитарното оборудване
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Допълнителни довършителни дейности
                </li>

            </ul>

            <p>
                За изготвяне на точна оферта е необходимо
                да се извърши оглед на място, при който
                се уточняват необходимите дейности,
                предпочитанията на клиента и сроковете
                за изпълнение.
            </p>

        </section>

        <!-- Why choose us -->
        <section class="gh-service-text-overview">

            <span class="gh-service-eyebrow">КАЧЕСТВО • ПРЕЦИЗНОСТ • ФУНКЦИОНАЛНОСТ</span>

            <h2>Защо да изберете <span>Георгиев73?</span></h2>

            <p>
                Банята е едно от най-използваните помещения
                във всяко жилище. Затова при нейното изграждане
                е важно да се постигне баланс между красивия
                външен вид, удобството и качественото
                изпълнение на скритите инсталации.
            </p>

            <ul class="gh-service-checklist">

                <li>
                    <i class="fa fa-check-circle"></i>
                    Опит в строителните и довършителните ремонти
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Комплексно изпълнение на ремонтните дейности
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Индивидуален подход към всяко помещение
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Внимание към детайлите и крайния резултат
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Предварително уточняване на цените и сроковете
                </li>

            </ul>

        </section>

        <!-- Final contact -->
        <div class="gh-service-bottom-contact">

            <div>
                <h3>Предстои ви ремонт на баня?</h3>

                <p>
                    Свържете се с нас за оглед, консултация
                    и изготвяне на индивидуална оферта
                    за вашата баня или санитарно помещение.
                </p>
            </div>

            <a href="tel:+359897383637" class="gh-service-call-button">
                <i class="fa fa-phone"></i>
                Обадете ни се
            </a>

        </div>

    </div>

@endsection
