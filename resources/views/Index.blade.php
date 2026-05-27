<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <title>{{ $profile->name ?? 'My Portfolio' }}</title>
  </head>
  <body class="mt-4">

    <nav class="navbar fixed-top navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
    <a class="navbar-brand" href="#">{{ $profile->name ?? 'Ardis Pradana Wicaksono' }}</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#Home">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#About">About me</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#Portofolio">Portfolio</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#Contact">Contact-me</a>
        </li>
      </ul>
    </div>
    </div>
</nav>


<section id="Home" class="position-relative overflow-hidden" style="height: 100vh;">
    
    <div id="carouselExampleCaptions" class="carousel slide carousel-fade" data-bs-ride="carousel" style="height: 100%;">
        <div class="carousel-inner" style="height: 100%;">
            <div class="carousel-item active" style="height: 100%;">
                <img class="d-block w-100" src="{{ asset('img/BG_1.png') }}" style="object-fit: cover; height: 100vh; filter: brightness(40%);" alt="...">
            </div>
            <div class="carousel-item" style="height: 100%;">
                <img class="d-block w-100" src="{{ asset('img/BG_2.png') }}" style="object-fit: cover; height: 100vh; filter: brightness(40%);" alt="...">
            </div>
        </div>
    </div>

    <div class="position-absolute top-50 start-50 translate-middle text-center w-100 text-white" style="z-index: 10;">
        <img class="rounded-circle img-thumbnail mb-4 shadow-lg border-0" 
             src="{{ $profile && $profile->image ? asset('storage/' . $profile->image) : asset('img/Ardis.jpeg') }}" 
             alt="{{ $profile->name ?? 'Ardis' }}" 
             style="width: 300px; height: 300px; object-fit: cover;">
        <h1 class="display-2 fw-bold" style="letter-spacing: 2px">{{ $profile->name ?? 'Default Name' }}</h1>
        <p class="fs-3 fw-light">{{ $profile->title ?? 'Default' }}</p>
        
        <a href="#About" class="btn btn-outline-light btn-lg mt-4 rounded-pill px-4">See My Work</a>
    </div>
    
</section>


<section id="About" class="about py-5 bg-light">
    <div class="container">
        <div class="row align-items-center g-5 pt-5 pb-5">
            <div class="col-lg-5">
                <img src="{{ $about && $about->image ? asset('storage/' . $about->image) : asset('img/MC.jpeg') }}" alt="About Me"
                    class="img-fluid rounded shadow-sm w-100">
            </div>
            <div class="col-lg-7">
                <h2 class="fw-bold mb-4">About</h2>
                <div class="text-muted mb-5" style="text-align: justify;">
                    {!! $about->description ?? 'Hello! My name is Ardis...' !!}
                </div>
                
                <div class="row g-4">
                    @foreach($skills as $skill)
                    <div class="col-md-6">
                        <div>
                            <h5 class="fw-bold mb-2">{{ $skill->title }}</h5>
                            <p class="text-muted small mb-0">
                                {{ $skill->description }}
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>

            </div>
        </div>
    </div>
</section>

<section id="Portofolio" class="Portofolio bg-light mt-4">
<div class="container">
    <div class="row mb-4">
        <div class="col text-center">
            <h2>Portfolio</h2>
        </div>
    </div>

    <div class="row g-4">
        @foreach($projects as $project)
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0">
                <img class="card-img-top" src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}">
                <div class="card-body text-center">
                    <h5 class="card-title fw-bold">{{ $project->title }}</h5>
                    <p class="card-text text-muted small">{{ $project->description }}</p>
                </div>
            </div>           
        </div>
        @endforeach
    </div>
</div>
</section>

<section id="Contact" class="contact py-5 bg-light">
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
                                {{ $profile->location ?? 'Salatiga, Central Java, Indonesia' }}
                            </p>
                        </div>

                        <div class="mb-3">
                            <h6 class="fw-semibold mb-1">📧 Email</h6>
                            <p class="text-muted mb-0">
                                {{ $profile->email ?? 'ardis@example.com' }}
                            </p>
                        </div>

                        <div class="mb-3">
                            <h6 class="fw-semibold mb-1">📱 Phone</h6>
                            <p class="text-muted mb-0">
                                {{ $profile->phone ?? '+62 xxx-xxxx-xxxx' }}
                            </p>
                        </div>

                        <div class="mb-1">
                            <h6 class="fw-semibold mb-1">🌐 Availability</h6>
                            <p class="text-muted mb-0">
                                Open for internships, freelance projects, and academic collaborations.
                            </p>
                        </div>
                    </div>
                </div>

            </div>

            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 p-lg-5">

                        <h4 class="fw-bold mb-4">Send a Message</h4>

                        <form action="#" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="nama" class="form-label">Full Name</label>
                                <input type="text" name="nama" class="form-control rounded-3"
                                    id="nama" placeholder="Enter your full name" required>
                            </div>

                            <div class="mb-3">
                                <label for="telp" class="form-label">Phone Number</label>
                                <input type="text" name="telp" class="form-control rounded-3"
                                    id="telp" placeholder="Enter your phone number">
                            </div>

                            <div class="mb-3">
                                <label for="pesan" class="form-label">Message</label>
                                <textarea name="pesan" class="form-control rounded-3"
                                    id="pesan" rows="4"
                                    placeholder="Write your message here..." required></textarea>
                            </div>

                            <div class="d-grid">
                                <button type="submit"
                                    class="btn btn-primary btn-lg rounded-3">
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

 <footer class="bg-dark text-white">  
    <div class="container">
        <div class="row pt-3">
            <div class="col text-center">
                <p>Copyright {{ date('Y') }}.</p>
            </div>
        </div>
    </div>
 </footer>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
</html>