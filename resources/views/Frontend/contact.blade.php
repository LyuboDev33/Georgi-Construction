<x-frontend>

    @section('SEO')
        <title>Контакти | Георгиев73 ООД – Строителство и довършителни ремонти</title>
        <meta name="description" content="Свържете се с Георги Георгиев за вътрешни и външни довършителни ремонти, машинно боядисване и цялостно строителство. Телефон: 0897 383 637.">
        <meta name="keywords" content="Георгиев73, Георги Георгиев, контакти, строителство, довършителни ремонти, вътрешни ремонти, външни ремонти, машинно боядисване, строителство до ключ">
        <meta name="robots" content="index, follow">
        <link rel="canonical" href="{{ url()->current() }}">
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="Георгиев73 ООД">
        <meta property="og:title" content="Контакти | Георгиев73 ООД">
        <meta property="og:description" content="Свържете се с Георги Георгиев за професионални строителни услуги и довършителни ремонти. Качествен ремонт, договор, срок и гаранция.">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:locale" content="bg_BG">
    @endsection

    <section class="georgiev-contact">
        <div class="container">

            <div class="gc-heading">
                <span class="gc-subtitle">
                    <i class="fa fa-comments-o"></i> Георгиев73 ООД
                </span>

                <h1>Нека поговорим за <span>вашия проект.</span></h1>

                <p>
                    Планирате ремонт или строителство? Свържете се директно
                    с мен, за да обсъдим вашите идеи, необходимите дейности
                    и възможностите за изпълнение.
                </p>
            </div>

            <div class="gc-grid">

                <!-- Phone -->
                <a href="tel:+359897383637" class="gc-card">
                    <div class="gc-icon">
                        <i class="fa fa-phone"></i>
                    </div>

                    <div class="gc-card-content">
                        <span>Телефон за връзка</span>
                        <h2>0897 383 637</h2>
                        <p>Георги Георгиев</p>
                    </div>

                    <div class="gc-arrow">
                        <i class="fa fa-arrow-right"></i>
                    </div>
                </a>

                <!-- Email -->
                <a href="mailto:georgiev.2973@abv.bg" class="gc-card">
                    <div class="gc-icon">
                        <i class="fa-solid fa-envelope"></i>
                    </div>

                    <div class="gc-card-content">
                        <span>Имейл адрес</span>
                        <h2>georgiev.2973@abv.bg</h2>
                        <p>Изпратете вашето запитване</p>
                    </div>

                    <div class="gc-arrow">
                        <i class="fa fa-arrow-right"></i>
                    </div>
                </a>

            </div>

            <div class="gc-bottom">
                <span><i class="fa fa-check-circle"></i> Качествено изпълнение</span>
                <span><i class="fa fa-check-circle"></i> Договор и срок</span>
                <span><i class="fa fa-check-circle"></i> Гаранция</span>
            </div>

        </div>
    </section>

</x-frontend>
