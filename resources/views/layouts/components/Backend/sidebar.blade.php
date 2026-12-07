<aside class="georgiev-admin-sidebar">

    <div class="georgiev-admin-sidebar-header">

        <div class="georgiev-admin-sidebar-icon">
            <i class="fa fa-cogs"></i>
        </div>

        <div>
            <span>ГЕОРГИЕВ73</span>
            <h3>Админ панел</h3>
        </div>

    </div>

    <div class="georgiev-admin-user">

        <div class="georgiev-admin-avatar">
            <i class="fa fa-user"></i>
        </div>

        <div class="georgiev-admin-user-info">
            <strong>{{ Auth::user()->name }}</strong>
            <span>Администратор</span>
        </div>

    </div>

    <div class="georgiev-admin-navigation">

        <span class="georgiev-admin-nav-label">
            УПРАВЛЕНИЕ
        </span>

        <ul>

            <li>
                <a href="{{ route('dashboard') }}"
                    class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">

                    <i class="fa fa-dashboard"></i>
                    <span>Админ табло</span>
                    <i class="fa fa-angle-right georgiev-admin-nav-arrow"></i>

                </a>
            </li>

        </ul>

    </div>

    <div class="georgiev-admin-sidebar-footer">

        <a href="{{ url('/') }}" class="georgiev-admin-website-link">
            <i class="fa fa-external-link"></i>
            <span>Към уебсайта</span>
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="georgiev-admin-logout">
                <i class="fa fa-sign-out"></i>
                <span>Изход от системата</span>
            </button>

        </form>

    </div>

</aside>
