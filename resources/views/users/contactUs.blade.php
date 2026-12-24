@extends('users.layout')
@section('content')
    <div class="pt-2" style="margin-top: 2px">
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center shadow-sm" role="alert"
                style="border-left: 6px solid #dc3545;">
                <i class="bi bi-exclamation-triangle-fill me-2 fs-4 text-danger"></i>
                <div class="flex-grow-1">
                    <ul class="mb-0 ps-3" style="list-style-type: disc;">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
                <button type="button" class="btn-close ms-2" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center shadow-sm" role="alert"
                style="border-left: 6px solid #28a745;">
                <i class="bi bi-check-circle-fill me-2 fs-4 text-success"></i>
                <div class="flex-grow-1">
                    {{ session('success') }}
                </div>
                <button type="button" class="btn-close ms-2" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    </div>

    <section>
        <div class="contact-bigbox">
            <form action="{{ route('submitMsg') }}" class="contact-box" method="post">
                @csrf
                <div class="contact-row">
                    <h1 label class="text-light">Contact Us</h1>
                </div>
                <div class="contact-row"><label class="text-light">Username:</label>
                    <p>{{ Auth::user() ? Auth::user()->name : 'Guest' }}</p>
                </div>
                <div class="contact-row"><label class="text-light">Email:</label>
                    <p>{{ Auth::user() ? Auth::user()->email : 'guest@gmail.com' }}
                    </p>
                </div>
                <div class="contact-row">
                    <textarea name="msg" cols="30" rows="10" placeholder="Write a message for us"></textarea>
                </div>
                <div class="contact-row"><button type="submit" name="submitmsg" id="signup"
                        class="btn">Submit</button><br></div>
                {{-- <div class="contact-row"><a href="privacy&policy.php">Privacy&Policy</a></div> --}}
            </form>
        </div>
    </section>

@endsection
