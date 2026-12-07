<x-frontend>

    @section('SEO')
        <title>Управление на услуги | Георгиев73</title>
        <meta name="robots" content="noindex, nofollow">
    @endsection

    <div class="georgiev-admin-toast" id="georgievAdminToast" role="status" aria-live="polite">

        <div class="georgiev-admin-toast-icon">
            <i class="fa fa-check-circle"></i>
        </div>

        <div class="georgiev-admin-toast-content">
            <strong id="georgievToastTitle">Успешно!</strong>
            <p id="georgievToastMessage"></p>
        </div>

        <button type="button" class="georgiev-admin-toast-close" aria-label="Затвори известието">
            <i class="fa fa-times"></i>
        </button>

    </div>

    <section class="georgiev-admin-section">

        <div class="container">

            <div class="georgiev-admin-layout">

                <div class="georgiev-admin-sidebar-wrapper">
                    @include('layouts.components.Backend.sidebar')
                </div>

                <main class="georgiev-admin-main">

                    <div class="georgiev-admin-welcome">

                        <div class="georgiev-admin-welcome-label">
                            <i class="fa fa-dashboard"></i>
                            АДМИНИСТРАТОРСКИ ПАНЕЛ
                        </div>

                        <h1>Здравейте, {{ Auth::user()->name }}!</h1>

                        <p>
                            Добре дошли в администраторския панел на Георгиев73.
                            Оттук можете да управлявате предлаганите услуги,
                            да редактирате цените и да актуализирате информацията
                            на вашия уебсайт.
                        </p>

                    </div>

                    @if (session('success'))
                        <div class="georgiev-admin-alert georgiev-admin-alert-success">
                            <i class="fa fa-check-circle"></i>
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="georgiev-admin-section-heading georgiev-admin-services-heading">

                        <div>

                            <h2>Съществуващи услуги</h2>

                            <p>
                                Управлявайте информацията и цените
                                на вече добавените услуги.
                            </p>

                        </div>

                        <span class="georgiev-admin-service-count">
                            {{ $services->count() }} услуги
                        </span>

                    </div>

                    <div class="georgiev-admin-services-list">

                        @forelse ($services as $service)

                            <details class="georgiev-admin-service-item">

                                <summary class="georgiev-admin-service-summary">

                                    <div class="georgiev-admin-service-icon">
                                        <i class="fa fa-wrench"></i>
                                    </div>

                                    <div class="georgiev-admin-service-information">

                                        <h3 class="js-service-name">
                                            {{ $service->name }}
                                        </h3>

                                        <span class="js-service-slug">
                                            /{{ $service->slug }}
                                        </span>

                                    </div>

                                    <div class="georgiev-admin-service-edit-label">
                                        <i class="fa fa-pencil"></i>
                                        Редактирай
                                    </div>

                                    <i class="fa fa-angle-down georgiev-admin-service-chevron"></i>

                                </summary>

                                <div class="georgiev-admin-service-body">

                                    <form
                                        method="POST"
                                        action="{{ route('dashboard.services.update', $service->id) }}"
                                        class="js-update-service-form"
                                    >

                                        @csrf
                                        @method('POST')

                                        <div class="georgiev-admin-form-grid">

                                            <div class="georgiev-admin-form-group">

                                                <label for="name-{{ $service->id }}">
                                                    Наименование на услугата
                                                </label>

                                                <input
                                                    type="text"
                                                    name="name"
                                                    id="name-{{ $service->id }}"
                                                    class="georgiev-admin-input"
                                                    value="{{ $service->name }}"
                                                    required
                                                >

                                                <span
                                                    class="georgiev-admin-form-error js-field-error"
                                                    data-error="name"
                                                ></span>

                                            </div>

                                            <div class="georgiev-admin-form-group">

                                                <label for="slug-{{ $service->id }}">
                                                    URL адрес (Slug)
                                                </label>

                                                <input
                                                    type="text"
                                                    name="slug"
                                                    id="slug-{{ $service->id }}"
                                                    class="georgiev-admin-input"
                                                    value="{{ $service->slug }}"
                                                    required
                                                >

                                                <span
                                                    class="georgiev-admin-form-error js-field-error"
                                                    data-error="slug"
                                                ></span>

                                            </div>

                                        </div>

                                        <div class="georgiev-admin-form-group">

                                            <label for="view-{{ $service->id }}">
                                                Шаблон на страницата
                                            </label>

                                            <select
                                                name="view"
                                                id="view-{{ $service->id }}"
                                                class="georgiev-admin-input"
                                                required
                                            >

                                                <option value="">Изберете шаблон</option>

                                                @foreach ($views as $view)

                                                    <option
                                                        value="{{ $view }}"
                                                        @selected($service->view === $view)
                                                    >
                                                        {{ $view }}
                                                    </option>

                                                @endforeach

                                            </select>

                                            @if (!$views->contains($service->view))

                                                <span class="georgiev-admin-form-error js-missing-view">
                                                    Настоящият шаблон "{{ $service->view }}" не е наличен.
                                                    Моля, изберете друг шаблон.
                                                </span>

                                            @endif

                                            <span
                                                class="georgiev-admin-form-error js-field-error"
                                                data-error="view"
                                            ></span>

                                        </div>

                                        <div class="georgiev-admin-form-group">

                                            <label for="pricing-{{ $service->id }}">
                                                Цени и допълнителна информация
                                            </label>

                                            <textarea
                                                name="pricing"
                                                id="pricing-{{ $service->id }}"
                                                class="georgiev-pricing-editor"
                                            >{{ $service->pricing }}</textarea>

                                            <span
                                                class="georgiev-admin-form-error js-field-error"
                                                data-error="pricing"
                                            ></span>

                                        </div>

                                        <button
                                            type="submit"
                                            class="georgiev-admin-primary-button js-save-service-button"
                                        >
                                            <i class="fa fa-save"></i>
                                            Запази промените
                                        </button>

                                    </form>

                                    <div class="georgiev-admin-service-actions">

                                        <a
                                            href="{{ route('service.show', $service->slug) }}"
                                            class="georgiev-admin-preview-button js-service-preview"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                        >
                                            <i class="fa fa-external-link"></i>
                                            Преглед на страницата
                                        </a>

                                        <form
                                            method="POST"
                                            action="{{ route('dashboard.services.delete', $service->id) }}"
                                            onsubmit="return confirm('Сигурни ли сте, че желаете да изтриете тази услуга?');"
                                        >

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="georgiev-admin-delete-button">
                                                <i class="fa fa-trash"></i>
                                                Изтрий услугата
                                            </button>

                                        </form>

                                    </div>

                                </div>

                            </details>

                        @empty

                            <div class="georgiev-admin-empty">

                                <i class="fa fa-folder-open-o"></i>

                                <h3>Все още няма добавени услуги</h3>

                                <p>
                                    Използвайте формата по-долу,
                                    за да добавите първата си услуга.
                                </p>

                            </div>

                        @endforelse

                    </div>

                    <div class="georgiev-admin-section-heading georgiev-admin-services-heading">

                        <div>

                            <h2>Добавяне на нова услуга</h2>

                            <p>
                                Създайте нова услуга и добавете информация
                                за нейното изпълнение и цени.
                            </p>

                        </div>

                    </div>

                    <div class="georgiev-admin-form-card">

                        <form method="POST" action="{{ route('dashboard.services.create') }}">

                            @csrf

                            <div class="georgiev-admin-form-grid">

                                <div class="georgiev-admin-form-group">

                                    <label for="name">
                                        Наименование на услугата
                                    </label>

                                    <input
                                        type="text"
                                        name="name"
                                        id="name"
                                        class="georgiev-admin-input"
                                        value="{{ $errors->createService->any() ? old('name') : '' }}"
                                        placeholder="Например: Машинна шпакловка"
                                        required
                                    >

                                    @error('name', 'createService')

                                        <span class="georgiev-admin-form-error">
                                            {{ $message }}
                                        </span>

                                    @enderror

                                </div>

                                <div class="georgiev-admin-form-group">

                                    <label for="slug">
                                        URL адрес (Slug)
                                    </label>

                                    <input
                                        type="text"
                                        name="slug"
                                        id="slug"
                                        class="georgiev-admin-input"
                                        value="{{ $errors->createService->any() ? old('slug') : '' }}"
                                        placeholder="машинна-шпакловка"
                                        required
                                    >

                                    @error('slug', 'createService')

                                        <span class="georgiev-admin-form-error">
                                            {{ $message }}
                                        </span>

                                    @enderror

                                </div>

                            </div>

                            <div class="georgiev-admin-form-group">

                                <label for="view">
                                    Шаблон на страницата
                                </label>

                                <select
                                    name="view"
                                    id="view"
                                    class="georgiev-admin-input"
                                    required
                                >

                                    <option value="">Изберете шаблон</option>

                                    @foreach ($views as $view)

                                        <option
                                            value="{{ $view }}"
                                            @selected($errors->createService->any() && old('view') === $view)
                                        >
                                            {{ $view }}
                                        </option>

                                    @endforeach

                                </select>

                                <small class="georgiev-admin-form-hint">
                                    Определя коя страница ще бъде заредена
                                    при отваряне на услугата.
                                </small>

                                @if ($views->isEmpty())

                                    <span class="georgiev-admin-form-error">
                                        Няма налични шаблони за услуги.
                                    </span>

                                @endif

                                @error('view', 'createService')

                                    <span class="georgiev-admin-form-error">
                                        {{ $message }}
                                    </span>

                                @enderror

                            </div>

                            <div class="georgiev-admin-form-group">

                                <label for="pricing">
                                    Цени и допълнителна информация
                                </label>

                                <textarea
                                    name="pricing"
                                    id="pricing"
                                    class="georgiev-pricing-editor"
                                >{{ $errors->createService->any() ? old('pricing') : '' }}</textarea>

                                <small class="georgiev-admin-form-hint">
                                    Можете да добавяте таблици, заглавия,
                                    списъци и форматиран текст.
                                </small>

                                @error('pricing', 'createService')

                                    <span class="georgiev-admin-form-error">
                                        {{ $message }}
                                    </span>

                                @enderror

                            </div>

                            <button type="submit" class="georgiev-admin-primary-button">
                                <i class="fa fa-plus"></i>
                                Добави услуга
                            </button>

                        </form>

                    </div>

                </main>

            </div>

        </div>

    </section>

    <script>

        document.addEventListener('DOMContentLoaded', function () {

            let toastTimeout;

            function showToast(message, type = 'success') {

                const toast = $('#georgievAdminToast');

                clearTimeout(toastTimeout);

                toast.removeClass('is-success is-error');
                toast.addClass('is-' + type);

                $('#georgievToastTitle').text(
                    type === 'success' ? 'Успешно!' : 'Възникна грешка!'
                );

                $('#georgievToastMessage').text(message);

                toast.find('.georgiev-admin-toast-icon i').attr(
                    'class',
                    type === 'success' ? 'fa fa-check-circle' : 'fa fa-exclamation-circle'
                );

                toast.addClass('is-visible');

                toastTimeout = setTimeout(function () {
                    toast.removeClass('is-visible');
                }, 4000);

            }

            function initServiceUpdate() {

                $(document).on('submit', '.js-update-service-form', function (event) {

                    event.preventDefault();

                    const form = $(this);
                    const serviceItem = form.closest('.georgiev-admin-service-item');
                    const button = form.find('.js-save-service-button');
                    const originalButton = button.html();

                    if (button.prop('disabled')) {
                        return;
                    }

                    if (typeof tinymce !== 'undefined') {
                        tinymce.triggerSave();
                    }

                    form.find('.js-field-error').text('');
                    form.find('.georgiev-admin-input').removeClass('is-invalid');

                    button.prop('disabled', true).html(
                        '<i class="fa fa-spinner fa-spin"></i> Запазване...'
                    );

                    $.ajax({

                        url: form.attr('action'),
                        type: 'POST',
                        data: form.serialize(),
                        dataType: 'json',

                        headers: {
                            'Accept': 'application/json'
                        },

                        success: function (response) {

                            console.log(response);


                            serviceItem.find('.js-service-name').text(response.service.name);
                            serviceItem.find('.js-service-slug').text('/' + response.service.slug);
                            serviceItem.find('.js-service-preview').attr('href', response.preview_url);
                            form.find('.js-missing-view').remove();

                            showToast(response.message, 'success');

                        },

                        error: function (xhr) {

                            console.log(xhr.response);


                            if (xhr.status === 422 && xhr.responseJSON?.errors) {

                                $.each(xhr.responseJSON.errors, function (field, messages) {

                                    form.find('[data-error="' + field + '"]').text(messages[0]);
                                    form.find('[name="' + field + '"]').addClass('is-invalid');

                                });

                                showToast('Моля, проверете въведената информация.', 'error');

                            } else if (xhr.status === 419) {

                                showToast('Вашата сесия е изтекла. Моля, презаредете страницата.', 'error');

                            } else if (xhr.status === 403 || xhr.status === 401) {

                                showToast('Нямате достъп до тази операция.', 'error');

                            } else {

                                showToast('Промените не бяха запазени. Опитайте отново.', 'error');

                            }

                        },

                        complete: function () {

                            button.prop('disabled', false).html(originalButton);

                        }

                    });

                });

                $(document).on('click', '.georgiev-admin-toast-close', function () {

                    clearTimeout(toastTimeout);

                    $('#georgievAdminToast').removeClass('is-visible');

                });

            }

            initServiceUpdate();

        });

    </script>

</x-frontend>
