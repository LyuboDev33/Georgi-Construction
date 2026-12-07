<ul class="georgiev-navigation">

    <li>
        <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">
            <i class="fa fa-home"></i>
            <span>Начало</span>
        </a>
    </li>

    <li>
        <a href="{{ route('services') }}" class="{{ request()->routeIs('services', 'service.show') ? 'active' : '' }}">
            <i class="fa fa-wrench"></i>
            <span>Услуги и цени</span>
        </a>
    </li>

    <li>
        <a href="{{ route('kratko-cv') }}" class="{{ request()->routeIs('kratko-cv') ? 'active' : '' }}">
            <i class="fa fa-user-o"></i>
            <span>Моето СВ</span>
        </a>
    </li>

    <li>
        <a href="{{ route('about')}}" class="{{ request()->routeIs('about') ? 'active' : '' }}">
            <i class="fa fa-user-o"></i>
            <span>За нас</span>
        </a>
    </li>

    <li>
        <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">
            <i class="fa fa-envelope-o"></i>
            <span>Контакти</span>
        </a>
    </li>

    @auth
        <li>
            <a href="{{ route('dashboard') }}"
                class="{{ request()->routeIs('dashboard', 'dashboard.*') ? 'active' : '' }}">
                <i class="fa fa-dashboard"></i>
                <span>Админ табло</span>
            </a>
        </li>
    @endauth

</ul>
