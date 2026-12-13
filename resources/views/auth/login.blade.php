<x-frontend>

    @section('SEO')
        <title>Вход в системата | Георгиев73</title>
        <meta name="robots" content="noindex, nofollow">
    @endsection

    <section class="georgiev-login-section">

        <div class="georgiev-login-card">

            <div class="georgiev-login-header">

                <div class="georgiev-login-icon">
                    <i class="fa fa-lock" aria-hidden="true"></i>
                </div>

                <span class="georgiev-login-subtitle">
                    ГЕОРГИЕВ73
                </span>

                <h1>Вход в системата</h1>

                <p>
                    Въведете вашите данни за достъп,
                    за да влезете в системата.
                </p>

            </div>

            @if (session('status'))
                <div class="georgiev-login-success" role="status">
                    <i class="fa fa-check-circle"></i>
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="georgiev-login-form">
                @csrf

                <div class="georgiev-login-group">

                    <label for="email">
                        Имейл адрес
                    </label>

                    <div class="georgiev-login-input-wrapper">

                        <i class="fa-solid fa-envelope" aria-hidden="true"></i>

                        <input
                            type="email"
                            name="email"
                            class="georgiev-login-input @error('email') georgiev-login-input-error @enderror"
                            id="email"
                            placeholder="Въведете вашия имейл"
                            value="{{ old('email') }}"
                            autocomplete="email"
                            required
                            autofocus
                        >

                    </div>

                    @error('email')
                        <div class="georgiev-login-error">
                            <i class="fa fa-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <div class="georgiev-login-group">

                    <label for="password">
                        Парола
                    </label>

                    <div class="georgiev-login-input-wrapper">

                        <i class="fa fa-lock" aria-hidden="true"></i>

                        <input
                            type="password"
                            name="password"
                            class="georgiev-login-input @error('password') georgiev-login-input-error @enderror"
                            id="password"
                            placeholder="Въведете вашата парола"
                            autocomplete="current-password"
                            required
                        >

                    </div>

                    @error('password')
                        <div class="georgiev-login-error">
                            <i class="fa fa-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <button type="submit" class="georgiev-login-button">
                    <span>Вход в системата</span>
                    <i class="fa fa-sign-in" aria-hidden="true"></i>
                </button>

                @if (Route::has('password.request'))
                    <div class="georgiev-login-forgot-password">
                        <a href="{{ route('password.request') }}">
                            Забравена парола?
                        </a>
                    </div>
                @endif

            </form>

            <div class="georgiev-login-footer">

                <a href="{{ url('/') }}">
                    <i class="fa fa-long-arrow-left"></i>
                    Обратно към началната страница
                </a>

            </div>

        </div>

    </section>

</x-frontend>
