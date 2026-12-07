<x-frontend>

    @section('SEO')
        <title>Блог</title>
    @endsection

    <div class="page-blog">
        <div class="container">
            <div class="row">

                @forelse ($blogs as $blog)
                    <div class="col-xl-4 col-lg-4 col-md-6 mb-4">

                        <!-- Blog Card -->
                        <div class="post-item blog-dark-card wow fadeInUp">

                            <!-- Image -->
                            <div class="blog-card-image">
                                <a href="{{ route('blog.show', $blog->blog_slug) }}">
                                    <img src="{{ asset('images/blog/' . $blog->blog_image) }}"
                                        alt="{{ $blog->blog_name }}">
                                </a>
                            </div>

                            <!-- Body -->
                            <div class="blog-card-body">

                                <!-- Date -->
                                <div class="blog-card-date">
                                    <i class="fa-regular fa-calendar"></i>
                                    <span>
                                        {{ $blog->created_at->format('d.m.Y') }}
                                    </span>
                                </div>

                                <!-- Title -->
                                <h3 class="blog-card-title">
                                    <a href="{{ route('blog.show', $blog->blog_slug) }}">
                                        {{ $blog->blog_name }}
                                    </a>
                                </h3>

                                <!-- Excerpt -->
                                <p class="blog-card-text">
                                    {{ Str::limit(strip_tags($blog->blog_content), 110, '...') }}
                                </p>

                                <!-- Read more -->
                                <div class="blog-card-footer">
                                    <a href="{{ route('blog.show', $blog->blog_slug) }}" class="blog-read-more">
                                        <span>Прочети повече</span>
                                        <div class="blog-read-more-icon">
                                            →
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <h3>Няма качени статии</h3>

                    </div>
                @endforelse

            </div>
        </div>
    </div>


</x-frontend>
