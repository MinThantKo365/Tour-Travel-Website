@extends('users.layout')
@section('content')

<div class="container py-1 pt-4">
    <div class="d-flex align-items-center justify-content-end mb-2">
        <a href="{{ route('createBlogPage') }}" class="btn btn-dark ms-5">
            <i class="fa fa-plus me-1"></i> Create new post
        </a>
    </div>
</div>

<div class="pt-3 container-fluid h-auto w-75">
    <section class="container pb-1 mt-2" style="min-height:800px">

        @forelse ($blogs as $blog)
            @php
                $images = $blog->images;
                $imageCount = $images->count();
            @endphp

            <div class="card mb-3">
                <div class="card-body position-relative">

 
                    @if (Auth::id() == $blog->user_id)
                    <div class="dropdown position-absolute top-0 end-0 m-2">
                        <button class="btn btn-light btn-sm" type="button" data-bs-toggle="dropdown">
                            <i class="fa-solid fa-ellipsis"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('editBlogPage',$blog->id) }}">Edit</a></li>
                                <li><a class="dropdown-item" href="{{ route('deleteBlog',$blog->id) }}">Delete</a></li>
                            </ul>
                        </div>
                        @endif

       
                    <div class="d-flex align-items-center mb-1">
                        <img src="{{ asset($blog->user->profile_img == null ? 'images/default.jpg' : 'profile_images/'.$blog->user->profile_img) }}"
                             class="rounded-circle me-2"
                             width="45" height="45" />

                        <div>
                            <h6 class="mb-0">{{ $blog->user->name }}</h6>
                            <small class="text-muted">{{ $blog->created_at->diffForHumans() }}</small>
                        </div>
                    </div>

                 
                    <h5 class="fw-bold mb-2">{{ $blog->title }}</h5>
                    <p class="text-blog-p">{{ $blog->content }}</p>

               
                    @if($imageCount > 0)
                        <div class="container text-center bg-light">
                            <div class="row justify-content-center mb-1">

                                @foreach ($images->take(4) as $i => $image)
                                    <div class="col-6 mb-1 px-0 position-relative">

                                        {{-- Image --}}
                                        <img src="{{ asset($image->blog_image_url) }}"
                                             class="img-fluid rounded"
                                             style="width:100%; height:250px; object-fit:cover; cursor:pointer;"
                                             data-bs-toggle="modal"
                                             data-bs-target="#imageModal-{{ $blog->id }}"
                                             onclick="setSlide({{ $blog->id }}, {{ $i }})">

                                     
                                        @if ($i == 3 && $imageCount > 4)
                                            <div style="
                                                position:absolute; top:0; left:0; 
                                                width:100%; height:100%;
                                                background:rgba(0,0,0,0.5);
                                                display:flex; align-items:center; 
                                                justify-content:center;
                                                border-radius:0.5rem;
                                                cursor:pointer;
                                            "
                                            data-bs-toggle="modal"
                                            data-bs-target="#imageModal-{{ $blog->id }}"
                                            onclick="setSlide({{ $blog->id }}, {{ $i }})">
                                                <span class="text-white fw-bold fs-4">
                                                    +{{ $imageCount - 4 }}
                                                </span>
                                            </div>
                                        @endif

                                    </div>
                                @endforeach

                            </div>
                        </div>

                 
                        <div class="modal fade" id="imageModal-{{ $blog->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content">
                                    <div class="modal-body p-0">

                                        <div id="carousel-{{ $blog->id }}" class="carousel slide">
                                            <div class="carousel-inner">

                                                @foreach ($images as $index => $image)
                                                    <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                                                        <img src="{{ asset($image->blog_image_url) }}"
                                                             class="d-block w-100"
                                                             style="max-height:550px; object-fit:contain;">
                                                    </div>
                                                @endforeach

                                            </div>

                                            {{-- Controls --}}
                                            <button class="carousel-control-prev" type="button"
                                                    data-bs-target="#carousel-{{ $blog->id }}"
                                                    data-bs-slide="prev">
                                                <span class="carousel-control-prev-icon"></span>
                                            </button>

                                            <button class="carousel-control-next" type="button"
                                                    data-bs-target="#carousel-{{ $blog->id }}"
                                                    data-bs-slide="next">
                                                <span class="carousel-control-next-icon"></span>
                                            </button>

                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>

                    @endif

                    {{-- Like + Comment Count --}}
                    <div class="row mb-1 d-flex justify-content-md-between">
                        <div class="col-auto me-3 d-flex align-items-center">
                            <i class="bi bi-hand-thumbs-up-fill me-1"></i>
                            <span>{{ $blog->blog_ratings ?? 0 }} Stars</span>
                        </div>

                        <div class="col-auto d-flex align-items-center">
                            <i class="bi bi-chat-fill me-1"></i>
                            <span>{{ $blog->comments_count ?? 0 }} Comments</span>
                        </div>
                    </div>

                    <hr class="my-1 mb-2">

                    {{-- Action Buttons --}}
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <form action="{{ route('toggleStar', $blog->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="btn btn-sm w-100
                                    {{ $blog->ratings()->where('user_id', Auth::id())->exists()
                                        ? 'btn-warning border-dark'
                                        : 'btn-outline-primary' }}">
                                    <i class="fa-solid fa-star"></i>
                                    {{ $blog->ratings()->where('user_id', Auth::id())->exists() ? 'Stared' : 'Give Star' }}
                                </button>
                            </form>
                        </div>

                        <div class="col-6">
                            <button type="button" class="btn btn-sm btn-outline-primary w-100"
                                    data-bs-toggle="modal"
                                    data-bs-target="#commentModal-{{ $blog->id }}">
                                <i class="fa-solid fa-comment"></i> Comment
                            </button>
                        </div>
                    </div>

                    {{-- COMMENT MODAL --}}
                    <div class="modal fade" id="commentModal-{{ $blog->id }}" tabindex="-1">
                        <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
                            <div class="modal-content">

                                <div class="modal-header">
                                    <h1 class="modal-title fs-5">Comment</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">

                                    @forelse($blog->comments as $comment)
                                        <div class="d-flex mb-2">

                                            <img src="{{ asset($comment->user->profile_img == null ? 'images/default.jpg' : 'profile_images/' . $comment->user->profile_img) }}"
                                                 class="rounded-circle me-2"
                                                 style="width: 50px; height: 50px;" />

                                            <div class="bg-light p-2 rounded-3 w-100">
                                                <h6 class="mb-1">{{ $comment->user->name }}</h6>
                                                <p class="mb-0">{{ $comment->comment }}</p>
                                                <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                                            </div>

                                        </div>
                                    @empty
                                        <p class="text-muted text-center">No comments yet.</p>
                                    @endforelse

                                </div>

                                <div class="modal-footer">
                                    <form action="{{ route('addComment', $blog->id) }}" method="POST" class="d-flex w-100">
                                        @csrf
                                        <input type="text" name="comment" class="form-control me-2"
                                               placeholder="Write a comment..." required>

                                        <button type="submit" class="btn btn-primary">
                                            <i class="fa-solid fa-paper-plane"></i>
                                        </button>
                                    </form>
                                </div>

                            </div>
                        </div>
                    </div>
                    {{-- END COMMENT MODAL --}}

                </div>
            </div>

        @empty
            <div class="d-flex justify-content-center align-items-center" style="height: 80vh;">
                <h4 class="text-muted">No blog posts available.</h4>
            </div>
        @endforelse

        {{-- Pagination --}}
        @if ($blogs->lastPage() > 1)
            <div class="d-flex justify-content-center mt-3 mb-1">
                <ul class="pagination" style="background-color: transparent;">
                    <li class="page-item {{ $blogs->onFirstPage() ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ $blogs->previousPageUrl() }}">
                            <i class="fa-solid fa-angle-left"></i>
                        </a>
                    </li>

                    @for ($i = 1; $i <= $blogs->lastPage(); $i++)
                        <li class="page-item {{ $i == $blogs->currentPage() ? 'active' : '' }}">
                            <a class="page-link" href="{{ $blogs->url($i) }}">{{ $i }}</a>
                        </li>
                    @endfor

                    <li class="page-item {{ $blogs->currentPage() == $blogs->lastPage() ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ $blogs->nextPageUrl() }}">
                            <i class="fa-solid fa-angle-right"></i>
                        </a>
                    </li>
                </ul>
            </div>
        @endif

    </section>
</div>

@endsection


<script>
function setSlide(blogId, index) {
    let carouselElement = document.querySelector('#carousel-' + blogId);
    let carousel = bootstrap.Carousel.getInstance(carouselElement);

    if (!carousel) {
        carousel = new bootstrap.Carousel(carouselElement);
    }

    carousel.to(index);
}
</script>
