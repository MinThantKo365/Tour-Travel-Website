@extends('users.layout')
@section('content')
    <div class="pt-2 mt-1">
        @if (session('success'))
            <div class="alert alert-success text-success alert-dismissible fade show" role="alert">
                <ul class="mb-0" style="list-style-type: square;">
                    {{ session('success') }}
                </ul>
                <button type="button" class="btn-close btn-close-dark" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger text-danger bg-dark alert-dismissible fade show" role="alert">
                <ul class="mb-0" style="list-style-type: square;">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"
                    aria-label="Close"></button>
            </div>
        @endif
    </div>
    <section class="login-wr">
        <div class="container-lg pb-5 mb-5">
            <div class="row justify-content-center ">
                <div class="col-md-8 ">
                    <div class="card shadow-sm border-2 border-dark">
                        <div class="card-header text-light text-center" style="background: #14213D">
                            <h4 class="mb-0">Create Blog</h4>
                        </div>

                        <div class="card-body">
                            <form action="{{ route('editBlogPost',$blog->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <div class="mb-3 row">
                                    <label for="title" class="col-sm-2 col-form-label">Title</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="title" name="title"
                                            placeholder="Insert title here"  value="{{ old('title', $blog->title) }}">
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label for="content" class="col-sm-2 col-form-label">Content</label>
                                    <div class="col-sm-10">
                                        <textarea class="form-control" id="content" name="content" rows="4" placeholder="Add some content here">{{ old('content', $blog->content) }}</textarea>
                                    </div>
                                </div>

                           

                                <div class="text-end">
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                    <button type="reset" class="btn btn-outline-danger">Cancel</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
