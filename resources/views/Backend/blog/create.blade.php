<x-frontend>

    @section('seo')
        <title>Създаване на статия | Табло за управление</title>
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

                        <!-- Section Title Start -->
                        <div class="section-title mt-3">

                            <h3>
                                Създаване на нова статия
                            </h3>

                        </div>
                        <!-- Section Title End -->

                        <!-- Contact Form Start -->
                        <div class="contact-form">

                            <form action="{{ route('dashboard.blog.create') }}" method="POST" enctype="multipart/form-data">

                                @csrf

                                <div class="row">

                                    <!-- Image -->
                                    <div class="form-group col-md-6 mb-5">

                                        <label class="mb-2">
                                            Главна снимка на статията
                                        </label>

                                        <input type="file"
                                            name="blog_image"
                                            class="form-control"
                                            accept=".jpg,.jpeg,.png"
                                            required>

                                        <small>
                                            Допустими формати: JPG, JPEG, PNG.
                                            Максимален размер: 2MB.
                                        </small>

                                        @error('blog_image')
                                            <div class="help-block with-errors text-danger">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>

                                    {{-- <div class="form-group col-md-6 mb-5">
                                        <label class="mb-2">
                                            Галерия на статията
                                        </label>

                                        <input type="file"
                                            multiple
                                            name="blog_gallery[]"
                                            class="form-control"
                                            accept=".jpg,.jpeg,.png"
                                            required>

                                        <small>
                                            Допустими формати: JPG, JPEG, PNG.
                                            Максимален размер: 2MB.
                                        </small>

                                        @error('blog_gallery')
                                            <div class="help-block with-errors text-danger">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div> --}}

                                    <!-- Blog Name -->
                                    <div class="form-group col-md-12 mb-4">

                                           <label class="mb-2">
                                            Име на статията
                                        </label>

                                        <input type="text" name="blog_name" class="form-control"
                                            placeholder="Заглавие на статията" value="{{ old('blog_name') }}" required>

                                        @error('blog_name')
                                            <div class="help-block with-errors text-danger">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>

                                    <!-- Blog Content -->
                                    <div class="form-group col-md-12 mb-5">

                                        <textarea name="blog_content" class="form-control" rows="12" placeholder="Съдържание на статията"></textarea>

                                        @error('blog_content')
                                            <div class="help-block with-errors text-danger">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>

                                    <!-- Submit -->
                                    <div class="col-lg-12">
                                        <div class="contact-form-btn d-flex gap-3">
                                            <button type="submit" class="btn-default">
                                                <span>Добави статия</span>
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
            selector: 'textarea',
            plugins: [
                'anchor', 'autolink', 'charmap', 'codesample', 'emoticons', 'link', 'lists', 'media',
                'searchreplace', 'table', 'visualblocks', 'wordcount',

            ],
            toolbar: 'undo redo | tinymceai-chat tinymceai-quickactions tinymceai-review | blocks fontfamily fontsize | bold italic underline strikethrough | link media table mergetags | addcomment showcomments | spellcheckdialog a11ycheck typography uploadcare | align lineheight | checklist numlist bullist indent outdent | emoticons charmap | removeformat',
        });
    </script>

</x-frontend>
