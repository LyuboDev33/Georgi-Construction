<!-- Footer section start -->
<footer class="footer_wrapper pst_bottompadder60">
    <div class="footer_wrapper_second">
        <div class="container">
            <div class="row">

                <div class="col-lg-4 col-md-3 col-xs-12 col-sm-6">
                    <div class="wrapper_second_about tb_bottompadder60">

                        <div class="wrapper_first_image bg-white">
                           <x-logo/>
                        </div>

                        <div class="abotus_content tb_toppadder30">
                            <p>
                                Георгиев73 предлага професионални строителни и ремонтни услуги
                                за вашия дом, офис или търговски обект.
                                <br>
                                Нашата цел е да осигурим качествено изпълнение,
                                коректно отношение и индивидуален подход към всеки клиент.
                            </p>
                        </div>

                        <a href="#">НАУЧЕТЕ ПОВЕЧЕ</a>

                    </div>
                </div>


                <div class="col-lg-4 col-md-3 col-xs-12 col-sm-6">
                    <div class="wrapper_second_useful tb_bottompadder60">

                        <h4>Полезни <span>връзки</span></h4>

                        <ul>
                            <li>
                                <a href="{{ url('/') }}">
                                    <i class="fa fa-angle-right"></i>Начало
                                </a>
                            </li>

                            <li>
                                <a href="#">
                                    <i class="fa fa-angle-right"></i>За нас
                                </a>
                            </li>

                            <li>
                                <a href="#">
                                    <i class="fa fa-angle-right"></i>Услуги и цени
                                </a>
                            </li>

                            <li>
                                <a href="#">
                                    <i class="fa fa-angle-right"></i>Галерия
                                </a>
                            </li>


                            <li>
                                <a href="#">
                                    <i class="fa fa-angle-right"></i>Контакти
                                </a>
                            </li>
                        </ul>

                    </div>
                </div>

                <div class="col-lg-4 col-md-3 col-xs-12 col-sm-6">
                    <div class="wrapper_second_useful wrapper_second_useful_2 tb_bottompadder60">

                        <h4>Информация за <span>контакт</span></h4>

                        <ul>
                            <li>
                                <i class="fa fa-location-arrow"></i>
                                София, България
                            </li>

                            <li>
                                <a href="tel:+359897383637">
                                    <i class="fa fa-phone-square"></i>
                                    0897 383 637
                                </a>
                            </li>

                            <li>
                                <a href="#">
                                    <i class="fa fa-facebook-square"></i>
                                    Последвайте ни във Facebook
                                </a>
                            </li>
                        </ul>

                    </div>
                </div>

            </div>
        </div>
    </div>
</footer>
<!-- Footer section end -->

<div class="section3_bottom_wrapper">
    <div class="container">
        <div class="row">
            <div class="btm_foter_box">

                <div class="tb_foter_left">

                    <div class="section3_copyright">
                        <p>
                            <i class="fa fa-copyright"></i> {{ date('Y') }}
                            <a href="{{ url('/') }}">Георгиев73</a>.
                            Всички права запазени.
                        </p>
                    </div>

                    <div class="section3_copyright_middle">
                        <p>
                            Изработка от <i class="fa fa-heart"></i>
                            <a href="#">Softex IT</a>
                        </p>
                    </div>

                </div>

                <div class="tb_foter_right">
                    <div class="copyright_icon_wrapper">
                        <ul class="copyright_icons">

                      

                            <li>
                                <a href="{{ route('legal.condtions') }}">
                                    Общи условия
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('legal.privacy') }}">
                                    Политика за поверителност
                                </a>
                            </li>

                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
