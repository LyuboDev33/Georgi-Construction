<x-frontend>

    @section('SEO')
        <title>{{ $article->blog_name }}</title>
    @endsection


    <!-- Page Single Post Start -->
    <div class="page-single-post">

        <div class="container">

            <div class="row">

                <div class="col-lg-12">

                    <!-- Post Single Content Start -->
                    <div class="post-content">

                        <!-- Post Meta Start -->
                        <div class="post-item-meta mb-4">

                            <ul>

                                <li>
                                    <i class="fa-solid fa-calendar-days"></i>

                                    {{ $article->created_at->format('d.m.Y') }}
                                </li>

                            </ul>

                        </div>
                        <!-- Post Meta End -->


                        <!-- Post Title Start -->
                        <div class="section-title mb-4">

                            <h1 class="text-anime-style-3 mb-4 text-center">
                                {{ $article->blog_name }}f
                            </h1>

                        </div>
                        <!-- Post Title End -->

                                             <!-- Floating Image -->
                            <div class="floating-blog-image">

                                <img src="{{ asset('/images/blog/' . $article->blog_image) }}"
                                     alt="{{ $article->blog_name }}">

                            </div>


                        <!-- Post Entry Start -->
                        <div class="post-entry clearfix">


                            {!! $article->blog_content !!}

                        </div>
                        <!-- Post Entry End -->

                    </div>
                    <!-- Post Single Content End -->

                </div>

            </div>

        </div>

    </div>
    <!-- Page Single Post End -->

</x-frontend>
