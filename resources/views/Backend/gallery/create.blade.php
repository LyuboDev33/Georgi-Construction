<x-frontend>

    @section('SEO')
        <title>Създаване на обект | Табло за управление</title>
    @endsection

    <div class="page-contact-us">
        <div class="container">

            <div class="row align-items-start">

                <!-- Sidebar -->
                <div class="col-lg-4">
                    @include('layouts.components.Backend.sidebar')
                </div>

                <!-- Form -->
                <div class="col-lg-8">

                    <div class="contact-us-form pt-1">



                        <!-- Section Title -->
                        <div class="section-title mt-3">
                            <h3>Създаване на нов обект</h3>
                        </div>

                        <!-- Contact Form -->
                        <div class="contact-form">

                            <form action="{{ route('createObject') }}" method="POST" enctype="multipart/form-data">

                                @csrf

                                <div class="row">

                                    <!-- Main Image -->
                                    <div class="form-group col-md-6 mb-5">

                                        <label class="mb-2">
                                            Главна снимка на обекта
                                        </label>

                                        <input type="file"
                                            name="main_image"
                                            class="form-control"
                                            accept=".jpg,.jpeg,.png,.webp"
                                            required>

                                        <small>
                                            Допустими формати: JPG, JPEG, PNG, WEBP.
                                            Максимален размер: 2MB.
                                        </small>

                                        @error('main_image')
                                            <div class="help-block with-errors text-danger">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>

                                    <!-- Gallery -->
                                    <div class="form-group col-md-6 mb-5">

                                        <label class="mb-2">
                                            Галерия на обекта
                                        </label>

                                        <input type="file"
                                            multiple
                                            name="gallery[]"
                                            class="form-control"
                                            accept=".jpg,.jpeg,.png,.webp"
                                            required>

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

                                    <!-- Name -->
                                    <div class="form-group col-md-6 mb-4">

                                        <label class="mb-2">
                                            Име на обекта
                                        </label>

                                        <input type="text"
                                            name="name"
                                            class="form-control"
                                            placeholder="Име на обекта"
                                            value="{{ old('name') }}"
                                            required>



                                        @error('name')
                                            <div class="help-block with-errors text-danger">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                        @error('slug')
                                            <div class="help-block with-errors text-danger">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>

                                    <!-- City -->
                                    <div class="form-group col-md-6 mb-4">

                                        <label class="mb-2">
                                            Град
                                        </label>

                                        <input type="text"
                                            name="city"
                                            class="form-control"
                                            placeholder="Град"
                                            value="{{ old('city') }}"
                                            required>

                                        @error('city')
                                            <div class="help-block with-errors text-danger">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>

                                    <!-- Project Description -->
                                    <div class="form-group col-md-12 mb-5">

                                        <label class="mb-2">
                                            Описание на обекта
                                        </label>

                                        <textarea name="project_description"
                                            class="form-control"
                                            rows="12"
                                            placeholder="Описание на обекта">{{ old('project_description') }}</textarea>

                                        @error('project_description')
                                            <div class="help-block with-errors text-danger">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>

                                    <!-- Submit -->
                                    <div class="col-lg-12">
                                        <div class="contact-form-btn d-flex gap-3">
                                            <button type="submit" class="btn-default">
                                                <span>Добави обект</span>
                                            </button>
                                        </div>
                                    </div>

                                </div>
                            </form>

                        </div>
                        <!-- Contact Form End -->

                    </div>

                </div>

            </div>

        </div>
    </div>


    <script>
        tinymce.init({
            selector: 'textarea[name="project_description"]',
            plugins: [
                'anchor', 'autolink', 'charmap', 'codesample', 'emoticons', 'link', 'lists', 'media',
                'searchreplace', 'table', 'visualblocks', 'wordcount',
            ],
            toolbar: 'undo redo | tinymceai-chat tinymceai-quickactions tinymceai-review | blocks fontfamily fontsize | bold italic underline strikethrough | link media table mergetags | addcomment showcomments | spellcheckdialog a11ycheck typography uploadcare | align lineheight | checklist numlist bullist indent outdent | emoticons charmap | removeformat',
        });
    </script>

</x-frontend>
