<x-frontend>

    @section('SEO')
        <title>Редакция на проект</title>
    @endsection

    <!-- Page Start -->
    <section class="page-service-single">
        <div class="container">

            <div class="row">

                <!-- Sidebar -->
                <div class="col-lg-4">
                    @include('layouts.components.Backend.sidebar')
                </div>

                <!-- Content -->
                <div class="col-lg-8">

                    <div class="contact-us-form pt-3">

                        <!-- Header -->
                        <div class="section-title">

                            <a href="{{ route('dashboard.project.list') }}" class="btn-theme d-block w-fit mb-2">
                                Назад
                            </a>

                            <h3>
                                Администрация - Редакция на проект
                            </h3>

                        </div>

                        @if (session('success'))
                            <div class="alert alert-success">
                                Промените бяха запазени успешно!
                            </div>
                        @endif

                        <!-- FORM -->
                        <div class="contact-form">

                            <form action="{{ route('dashboard.project.update') }}" method="POST"
                                enctype="multipart/form-data">

                                @csrf
                                @method('PATCH')
                                <input type="hidden" value="{{ $project->slug }}" name="hiddenSlug">
                                <div class="row">

                                    <!-- CURRENT IMAGE -->
                                    <div class="col-lg-6 mb-4">

                                        <label class="mb-3">
                                            Текуща главна снимка
                                        </label>

                                        <div class="mb-3">
                                            <img src="{{ asset('images/projects/' . $project->main_image) }}"
                                                alt="{{ $project->name }}" class="img-fluid rounded-3">
                                        </div>

                                    </div>

                                    <!-- CHANGE IMAGE -->
                                    <div class="col-lg-6 mb-5">

                                        <label class="mb-2">
                                            Смени главната снимка
                                        </label>

                                        <input type="file" name="main_image" class="form-control"
                                            accept=".jpg,.jpeg,.png">

                                        @error('main_image')
                                            <div class="text-danger">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>

                                    <!-- NAME -->
                                    <div class="form-group col-md-6 mb-4">

                                        <label class="mb-2">
                                            Име на проекта
                                        </label>

                                        <input type="text" name="name" class="form-control"
                                            value="{{ old('name', $project->name) }}" >

                                    </div>

                                    <!-- CITY -->
                                    <div class="form-group col-md-6 mb-4">

                                        <label class="mb-2">
                                            Град
                                        </label>

                                        <input type="text" name="city" class="form-control"
                                            value="{{ old('city', $project->city) }}" >

                                    </div>

                                    <!-- GALLERY (ONLY LOOP WHERE IT MAKES SENSE) -->
                                    @if (!empty($project->gallery))
                                        <div class="col-lg-6 mb-5">

                                            <label class="mb-3">
                                                Галерия
                                            </label>

                                            <div class="row">

                                                @foreach ($project->gallery as $image)
                                                    <div class="col-md-4 mb-3">
                                                        <img src="{{ asset('images/projects/' . $image) }}"
                                                            class="img-fluid rounded-3">
                                                    </div>
                                                @endforeach

                                            </div>

                                        </div>
                                    @endif

                                    <div class="form-group col-md-6 mb-5">

                                        <label class="mb-2">
                                            Галерия на обекта
                                        </label>

                                        <input type="file" multiple name="gallery[]" class="form-control"
                                            accept=".jpg,.jpeg,.png,.webp" >

                                        <small>
                                            Допустими формати: JPG, JPEG, PNG, WEBP.
                                            Максимален размер: 2MB за снимка.
                                        </small>

                                        @error('gallery')
                                            <div class="help-block with-errors text-danger">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                        @error('gallery.*')
                                            <div class="help-block with-errors text-danger">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>


                                    <!-- DESCRIPTION -->
                                    <div class="form-group col-md-12 mb-5">

                                        <label class="mb-2">
                                            Описание
                                        </label>

                                        <textarea name="project_description" class="form-control" rows="12" >{{ old('project_description', $project->project_description) }}</textarea>

                                    </div>

                                    <!-- SUBMIT -->
                                    <div class="col-lg-12">

                                        <button type="submit" class="btn-default">
                                            <span>Запази промените</span>
                                        </button>

                                    </div>

                                </div>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </section>

    <script>
        tinymce.init({
            selector: 'textarea',
            plugins: [
                'anchor', 'autolink', 'charmap', 'codesample', 'emoticons', 'link', 'lists', 'media',
                'searchreplace', 'table', 'visualblocks', 'wordcount',
            ],
            toolbar: 'undo redo | tinymceai-chat tinymceai-quickactions tinymceai-review | blocks fontfamily fontsize | bold italic underline strikethrough | link media table mergetags | addcomment showcomments | spellcheckdialog a11ycheck typography uploadcare | align lineheight | checklist numlist bullist indent outdent | emoticons charmap | removeformat',
        });
    </script>

</x-frontend>
