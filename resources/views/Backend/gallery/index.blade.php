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

                        <a href="{{ route('createObjectView') }}" class="btn-theme mb-3 w-fit">
                            Създай проект
                        </a>

                        <hr class="w-100 mt-1">

                        @foreach ($projects as $project)
                            <div class="col-xl-4 col-md-6 mb-4">

                                <!-- Post Item Start -->
                                <div class="post-item">

                                    <!-- Post Featured Image Start -->
                                    <div class="post-featured-image">
                                        <a href="{{ route('dashboard.project.single', $project->slug) }}"
                                           data-cursor-text="View">
                                            <figure>
                                                <img src="{{ asset('images/projects/' . $project->main_image) }}"
                                                     alt="{{ $project->title }}">
                                            </figure>
                                        </a>
                                    </div>
                                    <!-- Post Featured Image End -->

                                    <!-- Post Item Body Start -->
                                    <div class="post-item-body">

                                        <div class="post-content-box">

                                            <div class="post-item-meta">
                                                <ul>
                                                     <li>
                                                        {{ $project->name }}
                                                    </li>
                                                    <li>
                                                        {{ $project->created_at->format('M d, Y') }}
                                                    </li>
                                                </ul>
                                            </div>

                                            <div class="post-item-content">
                                                <h2>
                                                    <a href="{{ route('dashboard.project.single', $project->slug) }}">
                                                        {{ $project->title }}
                                                    </a>
                                                </h2>
                                            </div>

                                        </div>

                                        <!-- Actions -->
                                        <div class="post-item-btn gap-3">

                                            <a href="{{ route('dashboard.project.single', $project->slug) }}"
                                               class="btn btn-info">
                                                Редактирай
                                            </a>

                                            <button type="button"
                                                    class="btn btn-danger deleteProject">
                                                Изтрий
                                            </button>

                                            <input type="hidden"
                                                   value="{{ $project->id }}"
                                                   class="projectId">

                                        </div>

                                    </div>
                                    <!-- Post Item Body End -->

                                </div>
                                <!-- Post Item End -->

                            </div>
                        @endforeach

                        @if ($projects->isEmpty())
                            <div class="alert alert-info p-3 rounded-3">
                                Все още нямате качени проекти
                            </div>
                        @endif

                    </div>

                </div>
            </div>
        </div>
    </section>
    <!-- Page Service Single End -->


    <!-- Delete Modal -->
    <div class="bg-modal">

        <form class="custom-modal"
              method="POST"
              action="{{ route('deleteObject') }}">

            @csrf

            <input type="hidden"
                   class="projectHiddenId"
                   name="projectId">

            <h3>
                Сигурни ли сте, че искате да изтриете този проект?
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
