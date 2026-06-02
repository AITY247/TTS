<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <title>{{ $portofolio->name }}</title>
  </head>
  <body class="mt-4">

<!-- NAVBAR -->
<nav class="navbar fixed-top navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">{{ $portofolio->name }}</a>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#Home">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#About">About me</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#Porto">Portofolio</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#Contact">Contact-me</a>
        </li>
      </ul>
      
      <div class="d-flex mt-2 mt-lg-0">
        <a href="{{ url('/login') }}" target="_blank" class="btn btn-outline-light px-4 rounded-pill">
          Admin Panel
        </a>
      </div>
    </div>
    
  </div>
</nav>

<!-- Home Section -->
<section id="Home" class="position-relative overflow-hidden" style="height: 100vh;">
    <div id="carouselExampleCaptions" class="carousel slide carousel-fade" data-bs-ride="carousel" style="height: 100%;">
        <div class="carousel-inner" style="height: 100%;">
            @if($portofolio && !empty($portofolio->background_images))
                @foreach($portofolio->background_images as $index => $bg)
                    <div class="carousel-item {{ $index == 0 ? 'active' : '' }}" style="height: 100%;">
                        <img class="d-block w-100" src="{{ asset('storage/'.$bg) }}" style="object-fit: cover; height: 100vh; filter: brightness(40%);" alt="Background">
                    </div>
                @endforeach
            @else
                <div class="carousel-item active" style="height: 100%; background-color: #333;"></div>
            @endif
        </div>
    </div>

    <div class="position-absolute top-50 start-50 translate-middle text-center w-100 text-white" style="z-index: 10;">
        <img class="rounded-circle img-thumbnail mb-4 shadow-lg border-0" 
            src="{{ $portofolio && $portofolio->image ? asset('storage/'.$portofolio->image) : asset('img/Ardis.jpeg') }}" 
            alt="portofolio" style="width: 250px; height: 250px; object-fit: cover;">
        
        <h1 class="display-2 fw-bold" style="letter-spacing: 2px;">{{ $portofolio->name }}</h1>
        
        <p class="fs-3 fw-light mb-2">{{ $portofolio->title }}</p>

        <div class="d-flex justify-content-center flex-wrap gap-3 mb-4 opacity-75">
            <span class="fs-5 fw-light">{{ $portofolio->username }}</span>
            <span class="fs-5 fw-light">|</span>
            <span class="fs-5 fw-light">{{ $portofolio->email }}</span>
            <span class="fs-5 fw-light">|</span>
            <span class="fs-5 fw-light">{{ $portofolio->phone_number }}</span>
        </div>
        
        <a href="#Porto" class="btn btn-outline-light btn-lg rounded-pill px-4 shadow">See My Work</a>
    </div>
    
</section>

<!-- About Section -->
<section id="About" class="about py-5 bg-light"  data-aos="fade-right" data-aos-duration="500">
    <div class="container">
        <div class="row align-items-center g-5 pt-5 pb-5">
            <div class="col-lg-5">
                <img src="{{ $about && $about->image ? asset('storage/'.$about->image) : asset('img/MC.jpeg') }}" 
                     alt="About Me" class="img-fluid rounded shadow-sm w-100">
            </div>
            <div class="col-lg-7">
                <h2 class="fw-bold mb-4">About</h2>
                <div class="text-muted mb-5" style="text-align: justify;">
                    {!! nl2br(e($about->description ?? 'Deskripsi about belum diisi.')) !!}
                </div>
                
                <div class="row g-4">
                    @forelse($skills as $skill)
                        <div class="col-md-6">
                            <div>
                                <h5 class="fw-bold mb-2">{{ $skill->title }}</h5>
                                <p class="text-muted small mb-0">
                                    {{ $skill->description }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted">Belum ada data skill.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Portofolio Section -->
<section id="Porto" class="Porto bg-light mt-4 pt-5 pb-5">
    <div class="container">
        <div class="row mb-4">
            <div class="col text-center">
                <h2>Portofolio</h2>
            </div>
        </div>

        <div class="row row-cols-1 row-cols-md-3 g-4">
            @forelse($projects as $project)
                <div class="col" data-aos="fade-up" data-aos-duration="1000">
                    <div class="card h-100 shadow-sm border-0">
                        <img class="card-img-top" src="{{ asset('storage/'.$project->image) }}" alt="{{ $project->title }}" style="height: 250px; object-fit: contain;">
                        <div class="card-body text-center">
                            <h5 class="card-title fw-bold">{{ $project->title }}</h5>
                            <p class="card-text text-muted small">{{ $project->description }}</p>
                        </div>
                    </div>            
                </div>
            @empty
                <div class="col-12 text-center text-muted">
                    <p>Belum ada project portofolio yang diupload.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="Contact" class="contact py-5 bg-white">
    <div class="container">
        <div class="row mb-5">
            <div class="col text-center">
                <h2 class="fw-bold">Contact Me</h2>
                <p class="text-muted">
                    Feel free to reach out for collaborations, projects, research, or just to say hello.
                </p>
            </div>
        </div>

        <div class="row justify-content-center g-4">
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm bg-dark text-white rounded-4 mb-4">
                    <div class="card-body text-center p-4">
                        <h4 class="fw-bold mb-3">Let's Connect</h4>
                        <p class="mb-0">
                            I'm always open to discussing software engineering,
                            cybersecurity, AI, and exciting new opportunities.
                        </p>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">Contact Information</h5>

                        <div class="mb-3">
                            <h6 class="fw-semibold mb-1">📍 Location</h6>
                            <p class="text-muted mb-0">
                                Salatiga, Central Java, Indonesia
                            </p>
                        </div>

                        <div class="mb-3">
                            <h6 class="fw-semibold mb-1">📧 Email</h6>
                            <p class="text-muted mb-0">
                                {{ $portofolio->email ?? 'email@example.com' }}
                            </p>
                        </div>

                        <div class="mb-3">
                            <h6 class="fw-semibold mb-1">📱 Phone</h6>
                            <p class="text-muted mb-0">
                                {{ $portofolio->phone_number ?? '+62 xxx-xxxx-xxxx' }}
                            </p>
                        </div>

                        <div class="mb-1">
                            <h6 class="fw-semibold mb-1">🌐 Availability</h6>
                            <p class="text-muted mb-0">
                                Open for internships, freelance projects,
                                and academic collaborations.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4 p-lg-5">
                        <h4 class="fw-bold mb-4">Send a Message</h4>

                        @if(session('success_message'))
                            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                                <strong>Terima kasih!</strong> {{ session('success_message') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form action="{{ route('messages.store') }}" method="POST">
                            @csrf <div class="mb-3">
                                <label for="name" class="form-label">Full Name</label>
                                <input type="text" class="form-control rounded-3 @error('name') is-invalid @enderror" 
                                    name="name" id="name" placeholder="Enter your full name" value="{{ old('name') }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="text" class="form-control rounded-3 @error('phone') is-invalid @enderror" 
                                    name="phone" id="phone" placeholder="628xxxxxxxxxx" value="{{ old('phone') }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="message" class="form-label">Message</label>
                                <textarea class="form-control rounded-3 @error('message') is-invalid @enderror" 
                                    name="message" id="message" rows="4" placeholder="Write your message here..." required>{{ old('message') }}</textarea>
                            </div>

                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-primary btn-lg rounded-3">
                                    Send Message
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Footer -->
<footer class="bg-dark text-white pt-4 pb-2">  
    <div class="container">
        <div class="row">
            <div class="col text-center">
                <p>Copyright &copy; {{ date('Y') }} {{ $portofolio->name}}. All Rights Reserved.</p>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init();
</script>
</body>
</html>