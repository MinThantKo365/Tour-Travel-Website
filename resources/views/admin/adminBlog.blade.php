@extends('admin.layout')
@section('content')

<section class="pt-3 container h-auto w-75 pb-1 mt-2">
    @if ($blogCount == 0)
        <div class="d-flex justify-content-center align-items-center" style="height: 80vh;">
            <h4 class="text-muted">No blog posts available.</h4>
        </div>
    @else
        @foreach ($blogs as $blog)
            @php
                $images = $blog->images;
                $imageCount = $images->count();
            @endphp

            <div class="card mb-3">
                <div class="card-body position-relative">

                    {{-- Dropdown --}}
                    <div class="dropdown position-absolute top-0 end-0 m-2">
                        <button class="btn btn-light btn-sm" type="button" data-bs-toggle="dropdown">
                            <i class="fa-solid fa-ellipsis"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            @if ($blog->active_status == 1)
                                <form action="{{ route('admin_suspend_blog', $blog->id) }}" method="POST">@csrf
                                    <li><button class="dropdown-item" type="submit">Suspend</button></li>
                                </form>
                            @else
                                <form action="{{ route('admin_unsuspend_blog', $blog->id) }}" method="POST">@csrf
                                    <li><button class="dropdown-item" type="submit">Unsuspend</button></li>
                                </form>
                            @endif
                        </ul>
                    </div>

                    {{-- User info --}}
                    <div class="d-flex align-items-center mb-1">
                        <img src="{{ asset($blog->user->profile_img == null ? 'images/default.jpg' : 'profile_images/' . $blog->user->profile_img) }}"
                            class="rounded-circle me-2" width="43" height="40" />
                        <div>
                            <h6 class="mb-0">{{ $blog->user->name ?? 'Unknown' }}</h6>
                            <small class="text-muted">{{ $blog->created_at->diffForHumans() }}</small>
                        </div>
                    </div>

                    {{-- Title & Content --}}
                    <h5 class="fw-bold mb-2">{{ $blog->title }}</h5>
                    <p class="text-blog-p">{{ $blog->content }}</p>

                    {{-- Images --}}
                    @if ($imageCount > 0)
                        <div class="container text-center bg-light mb-2">
                            <div class="row justify-content-center mb-1">
                                @foreach ($images->take(4) as $i => $image)
                                    <div class="col-6 mb-1 px-0 position-relative">
                                        <img src="{{ asset($image->blog_image_url) }}" class="img-fluid rounded"
                                            style="width:100%; height:250px; object-fit:cover; cursor:pointer;"
                                            data-bs-toggle="modal" data-bs-target="#imageModal-{{ $blog->id }}"
                                            onclick="setSlide({{ $blog->id }}, {{ $i }})">

                                        @if ($i == 3 && $imageCount > 4)
                                            <div style="position:absolute;top:0;left:0;width:100%;height:100%;
                                                background:rgba(0,0,0,0.5);display:flex;align-items:center;justify-content:center;
                                                border-radius:0.5rem;cursor:pointer;"
                                                data-bs-toggle="modal" data-bs-target="#imageModal-{{ $blog->id }}"
                                                onclick="setSlide({{ $blog->id }}, {{ $i }})">
                                                <span class="text-white fw-bold fs-4">+{{ $imageCount - 4 }}</span>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Modal Slider --}}
                        <div class="modal fade" id="imageModal-{{ $blog->id }}" tabindex="-1">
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
                                            <button class="carousel-control-prev" type="button"
                                                data-bs-target="#carousel-{{ $blog->id }}" data-bs-slide="prev">
                                                <span class="carousel-control-prev-icon"></span>
                                            </button>
                                            <button class="carousel-control-next" type="button"
                                                data-bs-target="#carousel-{{ $blog->id }}" data-bs-slide="next">
                                                <span class="carousel-control-next-icon"></span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Likes & Comments --}}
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

                    {{-- Comment Modal --}}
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
                                                class="rounded-circle me-2" style="width: 50px; height: 50px;" />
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

                            </div>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="row g-2">
                        <div class="col-6">
                            <form action="{{ route('toggleStar', $blog->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="btn w-100 {{ $blog->ratings()->where('user_id', Auth::id())->exists() ? 'btn-warning border-dark' : 'btn-outline-primary' }}">
                                    <i class="fa-solid fa-star"></i>
                                    {{ $blog->ratings()->where('user_id', Auth::id())->exists() ? 'Stared' : 'Give Star' }}
                                </button>
                            </form>
                        </div>
                        <div class="col-6">
                            <button type="button" class="btn btn-outline-primary w-100" data-bs-toggle="modal"
                                data-bs-target="#commentModal-{{ $blog->id }}">
                                <i class="fa-solid fa-comment"></i> Comment
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        @endforeach
    @endif

    {{-- Pagination --}}
    @if ($blogs->lastPage() > 1)
        <div class="d-flex justify-content-center mt-3 mb-1">
            <ul class="pagination" style="background-color: transparent;">
                <li class="page-item {{ $blogs->onFirstPage() ? 'disabled' : '' }}">
                    <a class="page-link" href="{{ $blogs->previousPageUrl() ?? '#' }}"><i
                            class="fa-solid fa-angle-left"></i></a>
                </li>
                @for ($i = 1; $i <= $blogs->lastPage(); $i++)
                    <li class="page-item {{ $i == $blogs->currentPage() ? 'active' : '' }}">
                        <a class="page-link" href="{{ $blogs->url($i) }}">{{ $i }}</a>
                    </li>
                @endfor
                <li class="page-item {{ $blogs->currentPage() == $blogs->lastPage() ? 'disabled' : '' }}">
                    <a class="page-link" href="{{ $blogs->nextPageUrl() ?? '#' }}"><i
                            class="fa-solid fa-angle-right"></i></a>
                </li>
            </ul>
        </div>
    @endif
</section>

@endsection

<script>
    function setSlide(blogId, index) {
        let carouselEl = document.querySelector('#carousel-' + blogId);
        if (!carouselEl) return;
        let carousel = bootstrap.Carousel.getInstance(carouselEl) || new bootstrap.Carousel(carouselEl);
        carousel.to(index);
    }
</script>
