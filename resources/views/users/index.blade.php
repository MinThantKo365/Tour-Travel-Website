@extends('users.layout')
@section('content')

<!-- Hero Section -->
<section class="bg-light text-center py-5">
    <div class="container">
        <h1 class="display-4 fw-bold">Welcome to Bagan Tours</h1>
        <p class="lead mb-4">Explore the best travel packages and discover the beauty of Bagan</p>
        <a href="{{ route('tour') }}" class="btn btn-primary btn-lg">View Tours</a>
    </div>
</section>

<!-- About Section -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 mb-4 mb-md-0">
                <img src="{{ asset('images/home.jpg') }}" class="bg-secondary" style="width:100%; height:400px; border-radius:10px;">
            </div>
            <div class="col-md-6">
                <h2 class="fw-bold">About Us</h2>
                <p class="text-muted">The company's name is Mystic Nature Bagan, or MNB for short. The brand has been in operation for over four years, beginning on January 21, 2021. Mystic Nature, the primary company, established various subsidiary companies, one of which, MNB, was unique in its focus on Bagan tourism. MNB is an expert at making travel and tour packages for the historic city Bagan in Myanmar. There are lots of famous spots, such as thousands of ancient pagodas and temples, valuable historical and cultural sites like fresco paintings and stone carvings, in Bagan. It has views of sunrises and sunsets, as well as other natural wonders.  The primary purpose Mystic Nature established this branch was to provide travel experiences in that historic location.</p>
                <a href="{{ route('contactUs') }}" class="btn btn-outline-primary">Contact Us</a>
            </div>
        </div>
    </div>
</section>


<!-- Testimonials Section -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">What Our Clients Say</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card p-3 shadow-sm">
                    <div class="bg-secondary mb-2" style="width:100%; height:100px; border-radius:5px;">There is a good tours and travel website I ever visited.</div>
                    <h6 class="fw-bold mb-0">Aung La</h6>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3 shadow-sm">
                    <div class=" bg-secondary mb-2" style="width:100%; height:100px; border-radius:5px;">Thanks for the travel information. I really appreciate the effort you put into providing such clear and useful details. Excellent work!</div>
                    <h6 class="fw-bold mb-0">Ethan Mark</h6>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3 shadow-sm">
                    <div class=" bg-secondary mb-2" style="width:100%; height:100px; border-radius:5px;">MNB、素敵な旅でした！景色もサービスも最高で、とても楽しい時間を過ごせました。ありがとうございます！</div>
                    <h6 class="fw-bold mb-0">Sasake Hakura</h6>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="bg-light py-5">
    <div class="container">
        <h2 class="text-center fw-bold mb-4">Get In Touch</h2>
        <form class="mx-auto" style="max-width:600px;">
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" placeholder="Your Name">
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" placeholder="Your Email">
            </div>
            <div class="mb-3">
                <label for="message" class="form-label">Message</label>
                <textarea class="form-control" id="message" rows="4" placeholder="Your Message"></textarea>
            </div>
            <button type="submit" class="btn btn-primary w-100">Send Message</button>
        </form>
    </div>
</section>

@endsection
