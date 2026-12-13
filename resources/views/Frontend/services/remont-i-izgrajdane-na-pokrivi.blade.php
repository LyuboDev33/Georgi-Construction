@extends('Frontend.services.index')

@section('SEO')
    <title>Ремонт на покриви – Изграждане и ремонт, цени | Георгиев73</title>

    <meta name="description"
        content="Професионален ремонт и изграждане на покриви в София. Подмяна на керемиди, ремонт на дървени покривни конструкции, хидроизолация, отстраняване на течове и монтаж на улуци. Разгледайте нашите цени за труд.">

    <meta name="keywords"
        content="ремонт на покриви София, ремонт на покриви цени, ремонт на покрив цена на квадратен метър, изграждане на покриви, изграждане на нов покрив, ремонт на стари покриви, пренареждане на керемиди, смяна на керемиди, подмяна на керемиди, хидроизолация на покрив, ремонт на течащ покрив, отстраняване на течове от покриви, дървени покривни конструкции, ремонт на дървен покрив, монтаж на улуци, смяна на улуци, ремонт на покрив на къща, покривни услуги, майстори за покриви, строителни ремонти София, Георгиев73">

    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="googlebot" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="author" content="Георгиев73 ООД">
    <meta name="application-name" content="Георгиев73 ООД">

    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Георгиев73 ООД">
    <meta property="og:locale" content="bg_BG">
    <meta property="og:title" content="Ремонт и изграждане на покриви – Цени за труд | Георгиев73">
    <meta property="og:description"
        content="Професионални покривни услуги, изграждане на нови покриви, ремонт на съществуващи конструкции, подмяна на керемиди, хидроизолация и отстраняване на течове.">

    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/services/pokrivi/viber_изображение_2026-12-04_20-06-02-951.jpg') }}">
    <meta property="og:image:secure_url" content="{{ secure_asset('images/services/pokrivi/viber_изображение_2026-12-04_20-06-02-951.jpg') }}">
    <meta property="og:image:alt" content="Ремонт и изграждане на покриви от Георгиев73 ООД">

    {{-- Twitter Cards --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Ремонт на покриви – Изграждане и цени | Георгиев73">
    <meta name="twitter:description"
        content="Ремонт на стари покриви, изграждане на нови покривни конструкции, подмяна на керемиди и хидроизолация. Индивидуални оферти за всеки обект.">

    <meta name="twitter:image" content="{{ asset('images/services/pokrivi/viber_изображение_2026-12-04_20-06-02-951.jpg') }}">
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
                    <h2>Ремонт на покриви – цени за труд</h2>
                    <p>Изграждане, ремонт и обновяване на покривни конструкции.</p>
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

                <a href="{{ asset('images/services/pokrivi/viber_изображение_2026-12-04_20-06-02-951.jpg') }}"
                    data-fancybox="pokrivi-gallery">

                    <img
                        src="{{ asset('images/services/pokrivi/viber_изображение_2026-12-04_20-06-02-951.jpg') }}"
                        alt="Покривни строителни дейности от Георгиев73 ООД"
                        loading="lazy"
                    >

                </a>

                <div class="gh-service-image-label">
                    Ремонт и изграждане на покриви
                </div>

            </div>

            <div class="gh-service-overview-content">

                <span class="gh-service-eyebrow">ПРОФЕСИОНАЛНИ ПОКРИВНИ УСЛУГИ</span>

                <h2>Ремонт и изграждане на <span>покриви</span></h2>

                <p>
                    Георгиев73 ООД предлага строителни услуги,
                    свързани с изграждането, ремонта и обновяването
                    на покриви на къщи, жилищни, търговски
                    и други видове сгради.
                </p>

                <p>
                    Покривът е един от най-важните елементи
                    на всяка сграда. Неговото добро състояние
                    осигурява защита от дъжд, сняг, вятър
                    и проникване на влага в помещенията.
                </p>

                <ul class="gh-service-checklist">

                    <li>
                        <i class="fa fa-check-circle"></i>
                        Цялостен и частичен ремонт на покриви
                    </li>

                    <li>
                        <i class="fa fa-check-circle"></i>
                        Изграждане на нови покривни конструкции
                    </li>

                    <li>
                        <i class="fa fa-check-circle"></i>
                        Подмяна и пренареждане на керемиди
                    </li>

                    <li>
                        <i class="fa fa-check-circle"></i>
                        Ремонт на дървени покривни конструкции
                    </li>

                    <li>
                        <i class="fa fa-check-circle"></i>
                        Полагане на покривна хидроизолация
                    </li>

                    <li>
                        <i class="fa fa-check-circle"></i>
                        Отстраняване на течове от покриви
                    </li>

                </ul>

            </div>

        </section>

        <!-- Types of roofing services -->
        <section class="gh-service-types">

            <div class="gh-service-section-heading">

                <span class="gh-service-eyebrow">КАКВО ПРЕДЛАГАМЕ</span>

                <h2>Изграждане и <span>ремонт на покриви</span></h2>

                <p>
                    Решения за ново строителство, обновяване
                    на стари покриви и отстраняване на
                    съществуващи проблеми с покривната конструкция.
                </p>

            </div>

            <div class="gh-service-types-grid">

                <!-- New roof construction -->
                <article class="gh-service-type-card">

                    <a href="{{ asset('images/services/pokrivi/viber_изображение_2026-12-04_20-06-56-606.jpg') }}"
                        data-fancybox="pokrivi-gallery">

                        <img
                            src="{{ asset('images/services/pokrivi/viber_изображение_2026-12-04_20-06-56-606.jpg') }}"
                            class="gh-service-type-image"
                            alt="Покривни конструкции и строителни дейности"
                            loading="lazy"
                        >

                    </a>

                    <div class="gh-service-type-content">

                        <h3>Изграждане на нови покриви</h3>

                        <p>
                            Изграждане на покривни конструкции
                            при ново строителство или цялостна
                            подмяна на амортизирани покриви,
                            съобразно проекта и конструктивните
                            особености на сградата.
                        </p>

                        <ul class="gh-service-checklist">

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Изграждане на дървени покривни конструкции
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Монтаж на покривна обшивка
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Полагане на подпокривни мембрани
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Монтаж на летви и контралетви
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Полагане на покривно покритие
                            </li>

                        </ul>

                    </div>

                </article>

                <!-- Roof renovation -->
                <article class="gh-service-type-card">

                    <a href="{{ asset('images/services/pokrivi/viber_изображение_2026-12-04_20-06-56-824.jpg') }}"
                        data-fancybox="pokrivi-gallery">

                        <img
                            src="{{ asset('images/services/pokrivi/viber_изображение_2026-12-04_20-06-56-824.jpg') }}"
                            class="gh-service-type-image"
                            alt="Ремонт и обновяване на покриви"
                            loading="lazy"
                        >

                    </a>

                    <div class="gh-service-type-content">

                        <h3>Ремонт на съществуващи покриви</h3>

                        <p>
                            Частично или цялостно обновяване
                            на стари покриви в зависимост
                            от тяхното състояние, степента
                            на амортизация и установените
                            проблеми при огледа.
                        </p>

                        <ul class="gh-service-checklist">

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Демонтаж на старо покривно покритие
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Подмяна на повредени дървени елементи
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Пренареждане и подмяна на керемиди
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Възстановяване на хидроизолацията
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                Ремонт на проблемни покривни участъци
                            </li>

                        </ul>

                    </div>

                </article>

            </div>

        </section>

        <!-- Roof repair signs -->
        <section class="gh-service-text-overview">

            <span class="gh-service-eyebrow">НАВРЕМЕННА ПОДДРЪЖКА</span>

            <h2>Кога е необходим <span>ремонт на покрива?</span></h2>

            <p>
                Покривните конструкции са изложени ежедневно
                на атмосферни влияния, температурни промени
                и механични натоварвания. С течение на времето
                могат да се появят повреди, които нарушават
                защитните функции на покрива.
            </p>

            <p>
                Навременното отстраняване на проблемите
                може да предотврати по-сериозни повреди
                по конструкцията, таваните, стените
                и вътрешните помещения на сградата.
            </p>

            <h3>Основни признаци за необходимост от ремонт:</h3>

            <ul class="gh-service-checklist">

                <li>
                    <i class="fa fa-check-circle"></i>
                    Течове по таваните и стените след валежи
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Счупени, разместени или липсващи керемиди
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Следи от влага в подпокривното пространство
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Повредена или амортизирана хидроизолация
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Изгнили или деформирани дървени елементи
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Провисване или деформация на покривната конструкция
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Повредени улуци и проблеми с отводняването
                </li>

            </ul>

            <p>
                При установяване на конструктивни деформации
                е необходима оценка от компетентен специалист,
                преди да се пристъпи към ремонтни дейности.
            </p>

        </section>

        <!-- Roofing stages -->
        <section class="gh-service-text-overview">

            <span class="gh-service-eyebrow">ЕТАПИ НА ИЗПЪЛНЕНИЕ</span>

            <h2>Как протича <span>ремонтът на покрива?</span></h2>

            <p>
                Всеки покрив има различни конструктивни
                особености. Необходимите ремонтни дейности
                се определят след оглед и оценка
                на съществуващото състояние.
            </p>

            <h3>1. Оглед и оценка на покрива</h3>

            <p>
                Проверява се състоянието на покривното
                покритие, дървената конструкция,
                хидроизолацията и отводнителната система.
                Уточняват се необходимите материали
                и обемът на ремонтните дейности.
            </p>

            <h3>2. Демонтаж на старото покритие</h3>

            <p>
                При необходимост се демонтират старите
                керемиди, летви, повредени мембрани
                и други амортизирани елементи.
                Запазват се материалите, които са годни
                за повторна употреба.
            </p>

            <h3>3. Ремонт на покривната конструкция</h3>

            <p>
                Повредените дървени елементи се подменят
                или възстановяват съобразно конструктивните
                изисквания. При по-сериозни повреди
                може да се наложи цялостно изграждане
                на нова покривна конструкция по проект.
            </p>

            <h3>4. Полагане на подпокривна мембрана</h3>

            <p>
                Монтира се подходяща подпокривна мембрана,
                която подпомага защитата на конструкцията
                от проникване на вода под покривното
                покритие.
            </p>

            <h3>5. Монтаж на покривното покритие</h3>

            <p>
                Извършва се полагане или пренареждане
                на керемидите, оформяне на билата,
                покривните ръбове и необходимите
                завършващи елементи.
            </p>

            <h3>6. Довършителни дейности и проверка</h3>

            <p>
                Обработват се зоните около комините,
                покривните отвори и връзките между
                отделните покривни участъци.
                Проверява се състоянието на отводняването
                и изпълнените ремонтни дейности.
            </p>

        </section>

        <!-- Waterproofing -->
        <section class="gh-service-text-overview">

            <span class="gh-service-eyebrow">ЗАЩИТА ОТ ВЛАГА И ТЕЧОВЕ</span>

            <h2>Хидроизолация на <span>покриви</span></h2>

            <p>
                Хидроизолацията има съществено значение
                за защитата на сградата от проникване
                на вода и влага. Повредената или неправилно
                изпълнена хидроизолация може да доведе
                до течове, увреждане на строителните
                материали и образуване на мухъл.
            </p>

            <p>
                Подходящата хидроизолационна система
                се определя според вида на покрива,
                неговия наклон, състоянието на основата
                и използваното покривно покритие.
            </p>

            <ul class="gh-service-checklist">

                <li>
                    <i class="fa fa-check-circle"></i>
                    Подготовка на покривната основа
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Подмяна на амортизирана хидроизолация
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Полагане на подходящи хидроизолационни материали
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Обработка на връзки и проблемни участъци
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Уплътняване около комини и покривни отвори
                </li>

            </ul>

        </section>

        <!-- Roof drainage -->
        <section class="gh-service-text-overview">

            <span class="gh-service-eyebrow">ПОКРИВНО ОТВОДНЯВАНЕ</span>

            <h2>Монтаж и ремонт на <span>улуци и водосточни тръби</span></h2>

            <p>
                Правилното отвеждане на дъждовната вода
                е важна част от защитата на покрива
                и фасадата. Повредените или запушени
                улуци могат да причинят задържане на вода,
                овлажняване на стените и повреди
                по външните мазилки.
            </p>

            <p>
                При ремонт на покривната конструкция
                се обръща внимание и на състоянието
                на отводнителната система, нейния наклон,
                закрепването и връзките между отделните
                елементи.
            </p>

            <ul class="gh-service-checklist">

                <li>
                    <i class="fa fa-check-circle"></i>
                    Демонтаж на стари и повредени улуци
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Монтаж и подмяна на улуци
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Монтаж на водосточни тръби
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Обработка на покривни ръбове
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Проверка на отводнителната система
                </li>

            </ul>

        </section>

        <!-- Pricing information -->
        <section class="gh-service-text-overview">

            <span class="gh-service-eyebrow">ИНДИВИДУАЛНА ОФЕРТА</span>

            <h2>Колко струва <span>ремонтът на покрив?</span></h2>

            <p>
                Цената за ремонт на покрив на квадратен
                метър зависи от състоянието на съществуващата
                конструкция, вида на покривното покритие,
                необходимите материали и сложността
                на ремонтните дейности.
            </p>

            <h3>Основни фактори, определящи цената:</h3>

            <ul class="gh-service-checklist">

                <li>
                    <i class="fa fa-check-circle"></i>
                    Обща квадратура на покрива
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Вид, наклон и сложност на покривната конструкция
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Състояние на дървените конструктивни елементи
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Необходимост от демонтаж на старото покритие
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Вид на керемидите и покривните материали
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Необходимост от нова хидроизолация
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Монтаж или подмяна на отводнителната система
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Височина на сградата и достъп до обекта
                </li>

            </ul>

            <p>
                За изготвяне на точна оферта се извършва
                оглед на място, при който се уточняват
                необходимите ремонтни дейности, количеството
                материали и сроковете за изпълнение.
            </p>

        </section>

        <!-- Why choose us -->
        <section class="gh-service-text-overview">

            <span class="gh-service-eyebrow">КАЧЕСТВЕН РЕМОНТ • ДОГОВОР • СРОК • ГАРАНЦИЯ</span>

            <h2>Защо да изберете <span>Георгиев73?</span></h2>

            <p>
                Качествено изпълненият покрив е дългосрочна
                инвестиция в състоянието и защитата на сградата.
                При всеки ремонт е важно да бъдат отстранени
                причините за съществуващите проблеми,
                а не само техните видими последствия.
            </p>

            <p>
                Георгиев73 ООД предлага индивидуален подход
                към всеки строителен обект, предварително
                уточняване на необходимите дейности
                и организация на ремонтния процес.
            </p>

            <ul class="gh-service-checklist">

                <li>
                    <i class="fa fa-check-circle"></i>
                    Опит в строителните и ремонтните дейности
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Индивидуален подход към всеки покрив
                </li>

                <li>
                    <i class="fa fa-check-circle"></i>
                    Подбор на подходящи строителни материали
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
                <h3>Предстои ви ремонт на покрива?</h3>

                <p>
                    Свържете се с нас за оглед, консултация
                    и изготвяне на индивидуална оферта
                    за ремонт или изграждане на покрив.
                </p>
            </div>

            <a href="tel:+359897383637" class="gh-service-call-button">
                <i class="fa fa-phone"></i>
                Обадете ни се
            </a>

        </div>

    </div>

@endsection
