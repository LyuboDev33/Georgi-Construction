<x-frontend>

    @section('SEO')
        <title>Регистрация | Георгиев73</title>
        <meta name="robots" content="noindex, nofollow">
    @endsection

    <section class="georgiev-login-section">

        <div class="georgiev-login-card georgiev-register-card">

            <div class="georgiev-login-header">

                <div class="georgiev-login-icon">
                    <i class="fa fa-user-plus" aria-hidden="true"></i>
                </div>

                <span class="georgiev-login-subtitle">
                    ГЕОРГИЕВ73
                </span>

                <h1>Създайте своя профил</h1>

                <p>
                    Попълнете необходимите данни,
                    за да създадете своя профил в системата.
                </p>

            </div>

            <form method="POST" action="{{ route('register') }}" class="georgiev-login-form">
                @csrf

                <div class="georgiev-login-group">

                    <label for="name">
                        Име и фамилия
                    </label>

                    <div class="georgiev-login-input-wrapper">

                        <i class="fa-solid fa-user" aria-hidden="true"></i>

                        <input
                            type="text"
                            name="name"
                            id="name"
                            class="georgiev-login-input @error('name') georgiev-login-input-error @enderror"
                            placeholder="Въведете вашето име"
                            value="{{ old('name') }}"
                            autocomplete="name"
                            required
                            autofocus
                        >

                    </div>

                    @error('name')
                        <div class="georgiev-login-error">
                            <i class="fa fa-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <div class="georgiev-login-group">

                    <label for="email">
                        Имейл адрес
                    </label>

                    <div class="georgiev-login-input-wrapper">

                        <i class="fa-solid fa-envelope" aria-hidden="true"></i>

                        <input
                            type="email"
                            name="email"
                            id="email"
                            class="georgiev-login-input @error('email') georgiev-login-input-error @enderror"
                            placeholder="Въведете вашия имейл"
                            value="{{ old('email') }}"
                            autocomplete="username"
                            required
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
                            id="password"
                            class="georgiev-login-input @error('password') georgiev-login-input-error @enderror"
                            placeholder="Въведете вашата парола"
                            autocomplete="new-password"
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

                <div class="georgiev-login-group">

                    <label for="password_confirmation">
                        Потвърдете паролата
                    </label>

                    <div class="georgiev-login-input-wrapper">

                        <i class="fa fa-lock" aria-hidden="true"></i>

                        <input
                            type="password"
                            name="password_confirmation"
                            id="password_confirmation"
                            class="georgiev-login-input @error('password_confirmation') georgiev-login-input-error @enderror"
                            placeholder="Въведете паролата отново"
                            autocomplete="new-password"
                            required
                        >

                    </div>

                    @error('password_confirmation')
                        <div class="georgiev-login-error">
                            <i class="fa fa-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <button type="submit" class="georgiev-login-button">
                    <span>Създайте профил</span>
                    <i class="fa fa-user-plus" aria-hidden="true"></i>
                </button>

                <div class="georgiev-register-existing-account">

                    <span>Вече имате профил?</span>

                    <a href="{{ route('login') }}">
                        Влезте в системата
                    </a>

                </div>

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
