<x-frontend>

    @section('SEO')
    <title>Админ табло</title>
    @endsection

    <!-- Page Service Single Start -->
    <section class="page-service-single">
        <div class="container">
            <div class="row">

                <div class="col-lg-4">
                    @include('layouts.components.Backend.sidebar')
                </div>

                <div class="col-lg-8">

                    <div class="d-flex flex-column">
                        <a href="{{ route('blog.create-view') }}" class="btn-theme mb-3 w-fit">Създай статия</a>
                        <hr class="w-100 mt-1">

                            @foreach ($blogs as $blog)
                                <div class="col-xl-4 col-md-6 mb-4">

                                    <!-- Post Item Start -->
                                    <div class="post-item">

                                        <!-- Post Featured Image Start -->
                                        <div class="post-featured-image">
                                            <a href="{{ route('dashboard.blog.show', $blog->blog_slug) }}"
                                                data-cursor-text="View">
                                                <figure>
                                                    <img src="{{ asset('images/blog/' . $blog->blog_image) }}"
                                                        alt="{{ $blog->blog_name }}">
                                                </figure>
                                            </a>
                                        </div>
                                        <!-- Post Featured Image End -->

                                        <!-- Post Item Tag Start -->
                                        <div class="post-item-tags">
                                            <a href="#">
                                                {{ strtoupper($blog->lang) }}
                                            </a>
                                        </div>
                                        <!-- Post Item Tag End -->

                                        <!-- Post Item Body Start -->
                                        <div class="post-item-body">

                                            <!-- Post Content Box Start -->
                                            <div class="post-content-box">

                                                <!-- Post Item Meta Start -->
                                                <div class="post-item-meta">
                                                    <ul>
                                                        <li>
                                                            {{ $blog->created_at->format('M d, Y') }}
                                                        </li>
                                                    </ul>
                                                </div>
                                                <!-- Post Item Meta End -->

                                                <!-- Post Item Content Start -->
                                                <div class="post-item-content">
                                                    <h2>
                                                        <a href="{{ route('dashboard.blog.show', $blog->blog_slug) }}">
                                                            {{ $blog->blog_name }}
                                                        </a>
                                                    </h2>
                                                </div>
                                                <!-- Post Item Content End -->

                                            </div>
                                            <!-- Post Content Box End -->

                                            <!-- Post Item Readmore Button Start-->
                                            <div class="post-item-btn gap-3">
                                                <a href="{{ route('dashboard.blog.show', $blog->blog_slug) }}"
                                                    class="btn btn-info">
                                                    Редактирай
                                                </a>
                                                <button
                                                    type="button"
                                                    class="btn btn-danger deleteArticle">
                                                    Изтрий
                                            </button>
                                                <input type="hidden" value="{{$blog->id}}" class="blogId">
                                            </div>
                                            <!-- Post Item Readmore Button End-->

                                        </div>
                                        <!-- Post Item Body End -->

                                    </div>
                                    <!-- Post Item End -->

                                </div>
                            @endforeach

                            @if (empty($blog))
                                <div class="alert alert-info p-3 rounded-3">Все още нямате качени статии</div>
                            @endif

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Page Service Single End -->

    <div class="bg-modal">
        <form class="custom-modal" method="POST" action="{{ route('dashboard.blog.delete') }}">
            @csrf
            @method('delete')
            <input type="hidden" class="blogHiddenId" name="blogId">
            <h3>
                Сигурни ли сте, че искате да изтриете тази статия?
            </h3>

            <div class="d-flex justify-content-center gap-3 mt-4">

                <button type="submit" class="btn btn-danger">
                    Да, изтрий
                </button>

                <button type="button" class="btn btn-info text-white closeBtn">
                    Отказ
                </button>

            </div>

        </form>
    </div>

</x-frontend>
