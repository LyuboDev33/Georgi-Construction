<!DOCTYPE html>

<html lang="bg-BG">
<!--[endif]-->

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <meta name="description" content="smart pest" />
    <meta name="keywords" content="The Billtro /construction/ builder" />
    <meta name="author" content="" />
    <meta name="MobileOptimized" content="320" />

    <!--start theme style -->
    <link rel="stylesheet" type="text/css"
        href="{{ asset('css/animate.css') }}?v={{ filemtime(public_path('css/animate.css')) }}">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('css/bootstrap.min.css') }}?v={{ filemtime(public_path('css/bootstrap.min.css')) }}">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('css/meanmenu.css') }}?v={{ filemtime(public_path('css/meanmenu.css')) }}">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('css/slicknav.min.css') }}?v={{ filemtime(public_path('css/slicknav.min.css')) }}">
    {{-- <link rel="stylesheet" type="text/css"
        href="{{ asset('css/font-awesome.min.css') }}?v={{ filemtime(public_path('css/font-awesome.min.css')) }}"> --}}
    <link rel="stylesheet" type="text/css"
        href="{{ asset('css/owl.carousel.css') }}?v={{ filemtime(public_path('css/owl.carousel.css')) }}">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('css/magnific-popup.css') }}?v={{ filemtime(public_path('css/magnific-popup.css')) }}">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('venobox/css/venobox.css') }}?v={{ filemtime(public_path('venobox/css/venobox.css')) }}">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('css/owl.theme.default.css') }}?v={{ filemtime(public_path('css/owl.theme.default.css')) }}">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('css/flaticon.css') }}?v={{ filemtime(public_path('css/flaticon.css')) }}">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('css/fonts.css') }}?v={{ filemtime(public_path('css/fonts.css')) }}">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('css/camera.css') }}?v={{ filemtime(public_path('css/camera.css')) }}">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('css/responsive.css') }}?v={{ filemtime(public_path('css/responsive.css')) }}">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('css/custom.css') }}?v={{ filemtime(public_path('css/custom.css')) }}">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('css/dashboard.css') }}?v={{ filemtime(public_path('css/dashboard.css')) }}">

    <!-- favicon link-->
    <link rel="shortcut icon" type="image/icon"
        href="{{ asset('/images/favicon-gerogi.ico') }}?v={{ filemtime(public_path('/images/favicon-gerogi.ico')) }}" />

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />


        <script defer src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js" integrity="sha512-uURl+ZXMBrF4AwGaWmEetzrd+J5/8NRkWAvJx5sbPSSuOb0bZLqf+tOzniObO00BjHa/dD7gub9oCGMLPQHtQA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css" integrity="sha512-H9jrZiiopUdsLpg94A333EfumgUBpO9MdbxStdeITo+KEIMaNfHNvwyjjDJb+ERPaRS6DpyRlKbvPUasNItRyw==" crossorigin="anonymous" referrerpolicy="no-referrer">

    <link rel="stylesheet" href="https://unpkg.com/lenis@1.3.23/dist/lenis.css">
    <script src="https://unpkg.com/lenis@1.3.23/dist/lenis.min.js"></script>

    <script src="https://cdn.tiny.cloud/1/yjerfpd62sv679dzeav0s4qgssu4bq5fs90cuka1jtba005m/tinymce/8/tinymce.min.js"
        referrerpolicy="origin" crossorigin="anonymous"></script>

            <script src="{{ asset('js/jquery_min.js') }}?v={{ filemtime(public_path('js/jquery_min.js')) }}"></script>



    @yield('SEO')

    <script>
        const lenis = new Lenis({
            duration: 1,
            smoothWheel: true,
            wheelMultiplier: 1.5,
            touchMultiplier: 0.8,
            lerp: 0.5
        });

        function raf(time) {
            lenis.raf(time);
            requestAnimationFrame(raf);
        }

        requestAnimationFrame(raf);
    </script>
</head>

<body>
    <!-- preloader Start -->
    {{-- <div id="preloader">
        <div id="status">
            <img src="{{ asset('images/preloader.gif') }}?v={{ filemtime(public_path('images/preloader.gif')) }}" id="preloader_image" alt="loader">
        </div>
    </div> --}}

    <a href="javascript:" id="return-to-top"><i class="fa fa-angle-up"></i></a>

    <!-- tb header Start -->
    @include('layouts.components.Frontend.header')
    <!-- tb header end -->

    {{ $slot }}

    <!-- footer section start-->
    @include('layouts.components.Frontend.footer')



    <!--footer wrapper end-->
    <!--main js files-->
    <script src="{{ asset('js/bootstrap.min.js') }}?v={{ filemtime(public_path('js/bootstrap.min.js')) }}"></script>
    <script src="{{ asset('js/jqu_menu.js') }}?v={{ filemtime(public_path('js/jqu_menu.js')) }}"></script>
    <script src="{{ asset('js/jarallax.js') }}?v={{ filemtime(public_path('js/jarallax.js')) }}"></script>
    <script src="{{ asset('js/jqu_slickmenu.js') }}?v={{ filemtime(public_path('js/jqu_slickmenu.js')) }}"></script>
    <script src="{{ asset('js/isotope.pkgd.min.js') }}?v={{ filemtime(public_path('js/isotope.pkgd.min.js')) }}"></script>
    <script src="{{ asset('venobox/js/venobox.min.js') }}?v={{ filemtime(public_path('venobox/js/venobox.min.js')) }}">
    </script>
    <script src="{{ asset('js/jquery.inview.min.js') }}?v={{ filemtime(public_path('js/jquery.inview.min.js')) }}">
    </script>
    <script src="{{ asset('js/jquery.mixitup.min.js') }}?v={{ filemtime(public_path('js/jquery.mixitup.min.js')) }}">
    </script>
    <script src="{{ asset('js/jquery.countTo.js') }}?v={{ filemtime(public_path('js/jquery.countTo.js')) }}"></script>
    <script src="{{ asset('js/wow.min.js') }}?v={{ filemtime(public_path('js/wow.min.js')) }}"></script>
    <script src="{{ asset('js/jquery.easing.1.3.js') }}?v={{ filemtime(public_path('js/jquery.easing.1.3.js')) }}">
    </script>
    <script src="{{ asset('js/owl.carousel.js') }}?v={{ filemtime(public_path('js/owl.carousel.js')) }}"></script>
    <script src="{{ asset('js/camera.min.js') }}?v={{ filemtime(public_path('js/camera.min.js')) }}"></script>
    <script src="{{ asset('js/custom.js') }}?v={{ filemtime(public_path('js/custom.js')) }}"></script>
    <!--js code-->

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            initTinyMce();
            initMobileSidebar();
        });

        function initTinyMce() {
            if (typeof tinymce === 'undefined') {
                return;
            }

            tinymce.init({
                selector: 'textarea',
                plugins: [
                    'anchor', 'autolink', 'charmap', 'codesample', 'emoticons',
                    'link', 'lists', 'media', 'searchreplace', 'table',
                    'visualblocks', 'wordcount',
                ],
                toolbar: 'undo redo | tinymceai-chat tinymceai-quickactions tinymceai-review | blocks fontfamily fontsize | bold italic underline strikethrough | link media table mergetags | addcomment showcomments | spellcheckdialog a11ycheck typography uploadcare | align lineheight | checklist numlist bullist indent outdent | emoticons charmap | removeformat',
                tinycomments_mode: 'embedded',
                tinycomments_author: 'Author name',
                mergetags_list: [{
                        value: 'First.Name',
                        title: 'First Name'
                    },
                    {
                        value: 'Email',
                        title: 'Email'
                    },
                ],
            });
        }

        function initMobileSidebar() {
            const toggle = document.getElementById('georgievMobileToggle');
            const sidebar = document.getElementById('georgievMobileSidebar');
            const overlay = document.getElementById('georgievMobileOverlay');
            const close = document.getElementById('georgievMobileClose');

            if (!toggle || !sidebar || !overlay || !close) {
                return;
            }

            let previousFocus = null;

            function openSidebar() {
                previousFocus = document.activeElement;

                sidebar.inert = false;

                sidebar.classList.add('is-active');
                overlay.classList.add('is-active');
                document.body.classList.add('georgiev-menu-open');

                toggle.setAttribute('aria-expanded', 'true');
                sidebar.setAttribute('aria-hidden', 'false');

                close.focus();
            }

            function closeSidebar() {
                if (!sidebar.classList.contains('is-active')) {
                    return;
                }

                if (previousFocus && previousFocus.getClientRects().length) {
                    previousFocus.focus();
                } else if (sidebar.contains(document.activeElement)) {
                    document.activeElement.blur();
                }

                sidebar.classList.remove('is-active');
                overlay.classList.remove('is-active');
                document.body.classList.remove('georgiev-menu-open');

                toggle.setAttribute('aria-expanded', 'false');
                sidebar.setAttribute('aria-hidden', 'true');

                sidebar.inert = true;
            }

            toggle.addEventListener('click', openSidebar);
            close.addEventListener('click', closeSidebar);
            overlay.addEventListener('click', closeSidebar);

            document.addEventListener('keydown', function(event) {
                if (!sidebar.classList.contains('is-active')) {
                    return;
                }

                if (event.key === 'Escape') {
                    closeSidebar();
                    return;
                }

                if (event.key === 'Tab') {
                    const focusable = Array.from(
                        sidebar.querySelectorAll(
                            'a[href], button:not([disabled]), input, select, textarea, [tabindex="0"]')
                    ).filter(element => element.getClientRects().length);

                    const first = focusable[0];
                    const last = focusable[focusable.length - 1];

                    if (!first || !last) {
                        return;
                    }

                    if (event.shiftKey && (document.activeElement === first || !sidebar.contains(document
                            .activeElement))) {
                        event.preventDefault();
                        last.focus();
                    } else if (!event.shiftKey && (document.activeElement === last || !sidebar.contains(document
                            .activeElement))) {
                        event.preventDefault();
                        first.focus();
                    }
                }
            });

            sidebar.querySelectorAll('.georgiev-navigation a').forEach(function(link) {
                link.addEventListener('click', closeSidebar);
            });

            window.addEventListener('resize', function() {
                if (window.innerWidth >= 992) {
                    closeSidebar();
                }
            });
        }
    </script>

</body>

</html>
