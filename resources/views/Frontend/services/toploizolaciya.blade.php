@extends('Frontend.services.index')

@section('SEO')
    <title>Топлоизолация – Външна и вътрешна, цени на квадратен метър | Георгиев73</title>

    <meta name="description"
        content="Професионална външна и вътрешна топлоизолация в София. Саниране на апартаменти, къщи и фасади, монтаж на EPS, XPS и минерална вата, шпакловка с мрежа и декоративна мазилка. Разгледайте нашите цени за труд.">

    <meta name="keywords"
        content="топлоизолация София, топлоизолация цени, топлоизолация цена на квадратен метър, външна топлоизолация, вътрешна топлоизолация, външна изолация на апартамент, топлоизолация на къща, саниране на апартамент, саниране на къща, саниране на фасада, топлоизолация със стиропор, топлоизолация с фибран, топлоизолация с минерална вата, EPS топлоизолация, XPS топлоизолация, монтаж на топлоизолация, шпакловка с мрежа, декоративна мазилка, фасадни ремонти, обръщане на прозорци, топлоизолация цени за труд, Георгиев73">

    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="googlebot" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="author" content="Георгиев73 ООД">
    <meta name="application-name" content="Георгиев73 ООД">

    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Георгиев73 ООД">
    <meta property="og:locale" content="bg_BG">
    <meta property="og:title" content="Външна и вътрешна топлоизолация – Цени | Георгиев73">
    <meta property="og:description"
        content="Професионално полагане на топлоизолация на апартаменти, къщи и фасади. Монтаж на изолационни плоскости, шпакловка с мрежа и декоративни мазилки.">

    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/services/toploilozatsiya.jpg') }}">
    <meta property="og:image:secure_url" content="{{ secure_asset('images/services/toploilozatsiya.jpg') }}">
    <meta property="og:image:alt" content="Топлоизолация и фасадни ремонти от Георгиев73 ООД">

    {{-- Twitter Cards --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Топлоизолация – Цени на квадратен метър | Георгиев73">
    <meta name="twitter:description"
        content="Външна и вътрешна топлоизолация, саниране на жилищни сгради и довършителни фасадни дейности. Разгледайте нашите услуги и цени.">

    <meta name="twitter:image" content="{{ asset('images/services/toploilozatsiya.jpg') }}">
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
                    <h2>Топлоизолация – цени за труд</h2>
                    <p>Външна и вътрешна топлоизолация на квадратен метър.</p>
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

                <a href="{{ asset('images/services/toploilozatsiya.jpg') }}"
                    data-fancybox="toploizolatsiya-gallery">

                    <img
                        src="{{ asset('images/services/toploilozatsiya.jpg') }}"
                        alt="Топлоизолация и фасадни ремонти от Георгиев73 ООД"
                        loading="lazy"
                    >

                </a>

                <div class="gh-service-image-label">
                    Външна и вътрешна топлоизолация
                </div>

            </div>

            <div class="gh-service-overview-content">

                <span class="gh-service-eyebrow">ЕНЕРГИЙНА ЕФЕКТИВНОСТ И КОМФОРТ</span>

                <h2>Професионална <span>топлоизолация</span></h2>

                <p>
                    Георгиев73 ООД предлага полагане на външна
                    и вътрешна топлоизолация на апартаменти,
                    къщи, жилищни и търговски сгради.
                </p>

                <p>
                    Правилно подбраната и изпълнена топлоизолация
                    допринася за намаляване на топлинните загуби
                    през зимата, ограничаване на прегряването
                    през лятото и подобряване на комфорта
                    в помещенията.
                </p>

                <ul class="gh-service-checklist">

                    <li>
                        <i class="fa fa-check-circle"></i>
                        Външна топлоизолация на фасади
                    </li>

                    <li>
                        <i class="fa fa-check-circle"></i>
                        Вътрешна топлоизолация на помещения
                    </li>

                    <li>
                        <i class="fa fa-check-circle"></i>
                        Топлоизолация с EPS, XPS и минерална вата
                    </li>

                    <li>
                        <i class="fa fa-check-circle"></i>
                        Шпакловка с армираща мрежа
                    </li>

                    <li>
                        <i class="fa fa-check-circle"></i>
                        Обръщане на врати и прозорци
                    </li>

                    <li>
                        <i class="fa fa-check-circle"></i>
                        Полагане на декоративни фасадни мазилки
                    </li>

                </ul>

            </div>

        </section>

        <!-- Types of thermal insulation -->
        <section class="gh-service-types">

            <div class="gh-service-section-heading">

                <span class="gh-service-eyebrow">КАКВО ПРЕДЛАГАМЕ</span>

                <h2>Видове <span>топлоизолация</span></h2>

                <p>
                    Изборът на подходяща топлоизолационна система
                    зависи от конструкцията на сградата,
                    състоянието на стените и предназначението
                    на помещенията.
                </p>

            </div>

            <div class="gh-service-types-grid">

                <!-- External insulation -->
                <article class="gh-service-type-card gh-service-text-card">

                    <div class="gh-service-type-content">

                        <div class="gh-service-method-icon">
                            <i class="fa fa-building-o"></i>
                        </div>

                        <h3>Външна топлоизолация</h3>

                        <p>
                            Външната топлоизолация е ефективно
                            решение за ограничаване на топлинните
                            загуби през фасадните стени на сградата.
                            Подходяща е както при ново строителство,
                            така и при обновяване на съществуващи
                            жилищни и търговски сгради.
                        </p>

                        <ul class="gh-service-checklist">

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Топлоизолация на апартаменти и къщи
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Намаляване на топлинните загуби
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Защита на фасадните повърхности
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Обновяване на външния вид на сградата
                            </li>

                        </ul>

                    </div>

                </article>

                <!-- Internal insulation -->
                <article class="gh-service-type-card gh-service-text-card">

                    <div class="gh-service-type-content">

                        <div class="gh-service-method-icon">
                            <i class="fa fa-home"></i>
                        </div>

                        <h3>Вътрешна топлоизолация</h3>

                        <p>
                            Вътрешната топлоизолация е алтернативно
                            решение при обекти, в които полагането
                            на външна изолация е невъзможно
                            или ограничено.
                        </p>

                        <p>
                            Изпълнението изисква внимателен подбор
                            на материалите и оценка на риска
                            от конденз и задържане на влага
                            в конструкцията.
                        </p>

                        <ul class="gh-service-checklist">

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Топлоизолация на вътрешни стени
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Подобряване на топлинния комфорт
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Подготовка за довършителни ремонти
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Индивидуален подбор на материалите
                            </li>

                        </ul>

                    </div>

                </article>

            </div>

        </section>

        <!-- Insulation materials -->
        <section class="gh-service-text-overview">

            <span class="gh-service-eyebrow">МАТЕРИАЛИ И ТОПЛОИЗОЛАЦИОННИ СИСТЕМИ</span>

            <h2>С какви <span>материали се изпълнява топлоизолацията?</span></h2>

            <p>
                Всеки топлоизолационен материал има различни
                характеристики и предназначение. Подходящият
                избор се определя според конструкцията,
                изложението, влажността и необходимата
                енергийна ефективност на сградата.
            </p>

            <h3>1. Топлоизолация с EPS (стиропор)</h3>

            <p>
                Експандираният полистирен (EPS), познат като
                стиропор, е широко използван материал
                при изграждането на външни топлоизолационни
                системи. Предлага добри топлоизолационни
                характеристики при сравнително достъпна цена.
            </p>

            <ul class="gh-service-checklist">

                <li>
                    <i class="fa fa-check-circle"></i>
                    Добри топлоизолационни характеристики
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Ниско собствено тегло
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Различни дебелини на изолационните плоскости
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Подходящ за фасадни топлоизолационни системи
                </li>

            </ul>

            <h3>2. Топлоизолация с XPS (фибран)</h3>

            <p>
                Екструдираният полистирен (XPS), познат като
                фибран, се отличава с ниско водопоглъщане
                и висока устойчивост на натиск.
                Подходящ е за определени участъци от сградата,
                изложени на влага или механично натоварване.
            </p>

            <ul class="gh-service-checklist">

                <li>
                    <i class="fa fa-check-circle"></i>
                    Топлоизолация на цокли
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Изолация на подходящи подови конструкции
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Ниско водопоглъщане
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Висока устойчивост на натиск
                </li>

            </ul>

            <h3>3. Топлоизолация с минерална вата</h3>

            <p>
                Минералната вата е топлоизолационен материал,
                който съчетава добри топлинни и акустични
                характеристики. Използва се при фасадни
                системи, преградни стени и други конструкции
                според предназначението на конкретния продукт.
            </p>

            <ul class="gh-service-checklist">

                <li>
                    <i class="fa fa-check-circle"></i>
                    Добри топлоизолационни характеристики
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Подобряване на шумоизолацията
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Висока паропропускливост
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Добри характеристики при пожар според класа на продукта
                </li>

            </ul>

        </section>

        <!-- Installation stages -->
        <section class="gh-service-text-overview">

            <span class="gh-service-eyebrow">ЕТАПИ НА ИЗПЪЛНЕНИЕ</span>

            <h2>Как се изпълнява <span>външната топлоизолация?</span></h2>

            <p>
                Качествената топлоизолация не се изчерпва
                единствено с монтажа на изолационните плоскости.
                За постигане на надежден и дълготраен резултат
                е необходимо правилно изпълнение на всички
                компоненти на топлоизолационната система.
            </p>

            <h3>1. Подготовка на основата</h3>

            <p>
                Повърхностите се проверяват за неравности,
                пукнатини, нестабилни участъци и замърсявания.
                При необходимост се извършват ремонтни
                дейности и подготовка на основата.
            </p>

            <h3>2. Монтаж на топлоизолационните плоскости</h3>

            <p>
                Изолационните плоскости се монтират с подходящо
                лепило, като се спазват изискванията на избраната
                топлоизолационна система и се обръща внимание
                на разположението и връзките между плоскостите.
            </p>

            <h3>3. Механично закрепване</h3>

            <p>
                При необходимост се извършва допълнително
                закрепване с подходящи фасадни дюбели.
                Видът, броят и разположението им се определят
                според основата, височината на сградата
                и изискванията на системата.
            </p>

            <h3>4. Оформяне на ъгли, врати и прозорци</h3>

            <p>
                Монтират се необходимите ъглови профили
                и се обработват зоните около прозорците,
                вратите и останалите фасадни отвори.
                Особено внимание се обръща на ограничаването
                на топлинните мостове.
            </p>

            <h3>5. Шпакловка с армираща мрежа</h3>

            <p>
                Върху топлоизолационните плоскости се изпълнява
                армиран шпакловъчен слой със стъклофибърна мрежа,
                който осигурява подходяща основа за последващото
                фасадно покритие.
            </p>

            <h3>6. Грундиране и декоративна мазилка</h3>

            <p>
                След необходимото изсъхване на основата
                се полага подходящ грунд и декоративна
                фасадна мазилка, съобразена с използваната
                система и предпочитанията на клиента.
            </p>

        </section>

        <!-- Window and door finishing -->
        <section class="gh-service-text-overview">

            <span class="gh-service-eyebrow">ДОВЪРШИТЕЛНИ ФАСАДНИ ДЕЙНОСТИ</span>

            <h2>Обръщане на <span>врати и прозорци</span></h2>

            <p>
                Обработката на зоните около прозорците
                и вратите е важна част от изпълнението
                на външната топлоизолация.
                Неправилно оформените участъци могат
                да доведат до топлинни загуби,
                проникване на влага и напукване.
            </p>

            <p>
                Предлагаме обръщане на врати и прозорци
                при монтаж на нова дограма, саниране
                на фасади и извършване на вътрешни
                и външни довършителни ремонти.
            </p>

            <ul class="gh-service-checklist">

                <li>
                    <i class="fa fa-check-circle"></i>
                    Подготовка и изравняване на повърхностите
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Полагане на подходящ топлоизолационен материал
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Монтаж на ъглови и завършващи профили
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Шпакловка с армираща мрежа
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Подготовка за боядисване или декоративна мазилка
                </li>

            </ul>

        </section>

        <!-- Benefits -->
        <section class="gh-service-text-overview">

            <span class="gh-service-eyebrow">ПОВЕЧЕ КОМФОРТ ПРЕЗ ЦЯЛАТА ГОДИНА</span>

            <h2>Какви са предимствата на <span>топлоизолацията?</span></h2>

            <p>
                Добре проектираната и изпълнена топлоизолация
                е дългосрочна инвестиция в енергийната
                ефективност, комфорта и състоянието на сградата.
            </p>

            <ul class="gh-service-checklist">

                <li>
                    <i class="fa fa-check-circle"></i>
                    Намаляване на топлинните загуби през зимата
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Ограничаване на прегряването през лятото
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Възможност за по-ниски разходи за отопление и охлаждане
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Подобряване на температурния комфорт в помещенията
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Ограничаване на риска от повърхностен конденз
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Защита на фасадата от атмосферните условия
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Подобряване на външния вид на сградата
                </li>

            </ul>

            <p>
                Реалният ефект от топлоизолацията зависи
                от състоянието на сградата, дебелината
                и характеристиките на материалите,
                дограмата, вентилацията и качеството
                на изпълнение.
            </p>

        </section>

        <!-- Pricing information -->
        <section class="gh-service-text-overview">

            <span class="gh-service-eyebrow">ИНДИВИДУАЛНА ОФЕРТА</span>

            <h2>От какво зависи <span>цената на топлоизолацията?</span></h2>

            <p>
                Цената за топлоизолация на квадратен метър
                се определя според избраните материали,
                общата площ, състоянието на фасадата
                и сложността на необходимите строителни дейности.
            </p>

            <h3>Основни фактори, определящи цената:</h3>

            <ul class="gh-service-checklist">

                <li>
                    <i class="fa fa-check-circle"></i>
                    Обща квадратура на топлоизолацията
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Вид и дебелина на изолационния материал
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Състояние на съществуващата фасада
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Височина на сградата и достъп до обекта
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Необходимост от скеле или специализирано оборудване
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Брой прозорци, врати и фасадни детайли
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Вид на декоративната мазилка
                </li>

            </ul>

            <p>
                За изготвяне на точна оферта е необходимо
                да се извърши оглед на място, при който
                се уточняват квадратурата, необходимите
                материали, допълнителните дейности
                и сроковете за изпълнение.
            </p>

        </section>

        <!-- Why choose us -->
        <section class="gh-service-text-overview">

            <span class="gh-service-eyebrow">КАЧЕСТВЕН РЕМОНТ • ДОГОВОР • СРОК • ГАРАНЦИЯ</span>

            <h2>Защо да изберете <span>Георгиев73?</span></h2>

            <p>
                Георгиев73 ООД предлага комплексно изпълнение
                на вътрешни и външни довършителни ремонти
                с индивидуален подход към особеностите
                на всеки строителен обект.
            </p>

            <ul class="gh-service-checklist">

                <li>
                    <i class="fa fa-check-circle"></i>
                    Опит в строителните и фасадните ремонти
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Подбор на подходящи материали според обекта
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Комплексно изпълнение на ремонтните дейности
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Предварително уточняване на цените
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Договор и договорени срокове за изпълнение
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Гаранция съгласно договорените условия
                </li>

            </ul>

        </section>

        <!-- Final contact -->
        <div class="gh-service-bottom-contact">

            <div>
                <h3>Предстои ви поставяне на топлоизолация?</h3>

                <p>
                    Свържете се с нас за оглед, консултация
                    и изготвяне на индивидуална оферта
                    за вашия апартамент, къща или сграда.
                </p>
            </div>

            <a href="tel:+359897383637" class="gh-service-call-button">
                <i class="fa fa-phone"></i>
                Обадете ни се
            </a>

        </div>

    </div>

@endsection
