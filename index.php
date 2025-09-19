<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Jhen</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.5/font/bootstrap-icons.css" rel="stylesheet">
  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

  <style>
    :root {
      --brand: #0d6efd;
      --muted: #6c757d
    }

    body {
      font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, 'Helvetica Neue', Arial;
    }

    .hero {
      background-image: url('https://images.unsplash.com/photo-1496307042754-b4aa456c4a2d?auto=format&fit=crop&w=1600&q=60');
      background-size: cover;
      background-position: center;
      color: white;
      min-height: 72vh;
      display: flex;
      align-items: center;
    }

    .hero-overlay {
      background: rgba(13, 110, 253, 0.18);
      padding: 4rem 0
    }

    .feature-icon {
      font-size: 2rem
    }

    .card-cta {
      background: linear-gradient(90deg, rgba(13, 110, 253, 0.08), rgba(13, 110, 253, 0.02));
    }

    footer {
      background: #0b1220;
      color: #cfe0ff
    }

    .section-title {
      letter-spacing: 0.2px
    }
  </style>
</head>

<body>

  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">Jhen</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navMenu">
        <ul class="navbar-nav ms-auto align-items-lg-center">
          <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
          <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
          <li class="nav-item"><a class="nav-link" href="#contact">Contact Us</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- HERO -->
  <header id="home" class="hero">
    <div class="hero-overlay w-100">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-7">
            <h1 class="display-5 fw-bold">Learn about AI/ML in just a few minutes</h1>
            <p class="lead mb-4">Modern Machine Learning tools and Artificial Intelligence crafted to grow your business. Clean, responsive, and ready to scale.</p>
            <a href="#contact" class="btn btn-lg btn-light me-2">Contact Us</a>
            <a href="#portfolio" class="btn btn-outline-light btn-lg">See Our Work</a>
          </div>
          <div class="col-lg-5 d-none d-lg-block text-end">
            <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=800&q=60" alt="team" class="img-fluid rounded shadow-lg" style="max-height:340px; object-fit:cover;">
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- ABOUT -->
  <section id="about" class="py-5">
    <div class="container">
      <div class="row g-4 align-items-center">
        <div class="col-md-6">
          <h2 class="section-title">About</h2>
          <p class="text-muted">This project is an AI/ML-focused innovation hub specializing in machine learning models, intelligent automation, and data-driven strategy. We collaborate with startups and established enterprises to deliver scalable, human-centered solutions that learn, adapt, and drive measurable impact.</p>
          <ul class="list-unstyled">
            <li class="mb-2"><i class="bi bi-check2-square text-primary me-2"></i> Custom AI models tailored to your business needs</li>
            <li class="mb-2"><i class="bi bi-check2-square text-primary me-2"></i> Scalable machine learning pipelines and data solutions</li>
            <li class="mb-2"><i class="bi bi-check2-square text-primary me-2"></i> Continuous model monitoring and performance optimization</li>
          </ul>
        </div>
        <div class="col-md-6">
          <div class="ratio ratio-16x9 shadow rounded">
            <iframe
              width="560"
              height="315"
              src="https://www.youtube.com/embed/qYNweeDHiyU"
              title="Intro video"
              frameborder="0"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
              allowfullscreen>
            </iframe>

          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- COMPUTER SCIENCE PROMOTION -->
  <section id="cs" class="py-5 bg-light">
    <div class="container">
      <div class="text-center mb-5">
        <h3 class="section-title">Why Computer Science?</h3>
        <p class="text-muted">Exploring technology, solving problems, and shaping the future through innovation.</p>
      </div>

      <div class="row g-4">
        <div class="col-md-4">
          <div class="card h-100 border-0 shadow-sm card-cta">
            <div class="card-body">
              <div class="mb-3 feature-icon text-primary"><i class="bi bi-cpu-fill"></i></div>
              <h5 class="card-title">Innovation & AI</h5>
              <p class="card-text text-muted">Discover how Artificial Intelligence and Machine Learning are transforming industries worldwide.</p>
              <a href="#contact" class="stretched-link text-decoration-none">Get involved <i class="bi bi-arrow-right"></i></a>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card h-100 border-0 shadow-sm card-cta">
            <div class="card-body">
              <div class="mb-3 feature-icon text-primary"><i class="bi bi-laptop"></i></div>
              <h5 class="card-title">Coding & Development</h5>
              <p class="card-text text-muted">Build real-world applications, from web platforms to mobile apps, and sharpen your problem-solving skills.</p>
              <a href="#contact" class="stretched-link text-decoration-none">Start coding <i class="bi bi-arrow-right"></i></a>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card h-100 border-0 shadow-sm card-cta">
            <div class="card-body">
              <div class="mb-3 feature-icon text-primary"><i class="bi bi-diagram-3-fill"></i></div>
              <h5 class="card-title">Community & Growth</h5>
              <p class="card-text text-muted">Collaborate with peers, join hackathons, and prepare for careers in tech with hands-on experience.</p>
              <a href="#contact" class="stretched-link text-decoration-none">Join us <i class="bi bi-arrow-right"></i></a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>


  <!-- PORTFOLIO -->
  <section id="services" class="py-5">
    <div class="container">
      <div class="text-center mb-5">
        <h3 class="section-title">Selected Work</h3>
        <p class="text-muted">A small selection of projects we've shipped recently.</p>
      </div>

      <div class="row g-4">
        <div class="col-md-4">
          <div class="card h-100 border-0 shadow-sm">
            <img src="https://picsum.photos/id/1/1000/1000" class="card-img-top" alt="project">
            <div class="card-body">
              <h5 class="card-title">E‑Commerce Redesign</h5>
              <p class="card-text text-muted">Conversion-focused design and fast checkout flow.</p>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card h-100 border-0 shadow-sm">
            <img src="https://picsum.photos/id/668/1000/1000" class="card-img-top" alt="project">
            <div class="card-body">
              <h5 class="card-title">SaaS Dashboard</h5>
              <p class="card-text text-muted">Design system and scalable UI components for product teams.</p>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card h-100 border-0 shadow-sm">
            <img src="https://picsum.photos/id/625/1000/1000" class="card-img-top" alt="project">
            <div class="card-body">
              <h5 class="card-title">Marketing Microsite</h5>
              <p class="card-text text-muted">Campaign-focused landing page with analytics hooks.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

<!-- TESTIMONIALS -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-4">
      <h3 class="section-title">What clients say</h3>
    </div>

    <div class="row g-4">
      <div class="col-md-4">
        <blockquote class="blockquote d-flex flex-column justify-content-between h-100 p-4 bg-white rounded shadow-sm">
          <p class="mb-3">"Acme delivered a fantastic site on time — leads doubled within weeks."</p>
          <footer class="blockquote-footer mt-auto">Maya Lopez, <cite title="Company">BrightCo</cite></footer>
        </blockquote>
      </div>
      <div class="col-md-4">
        <blockquote class="blockquote d-flex flex-column justify-content-between h-100 p-4 bg-white rounded shadow-sm">
          <p class="mb-3">"Clear communication and thoughtful design — highly recommend."</p>
          <footer class="blockquote-footer mt-auto">Jonah Patel, <cite title="Company">Marketify</cite></footer>
        </blockquote>
      </div>
      <div class="col-md-4">
        <blockquote class="blockquote d-flex flex-column justify-content-between h-100 p-4 bg-white rounded shadow-sm">
          <p class="mb-3">"Fast, professional, and easy to work with."</p>
          <footer class="blockquote-footer mt-auto">Alyssa Chen, <cite title="Company">Nimble</cite></footer>
        </blockquote>
      </div>
    </div>
  </div>
</section>


  <!-- CONTACT -->
  <section id="contact" class="py-5">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-6">
          <h3 class="section-title">Get in touch</h3>
          <p class="text-muted">Tell us about your project and we'll get back within 1-2 business days.</p>

          <ul class="list-unstyled mb-4">
            <li class="mb-2"><i class="bi bi-geo-alt-fill me-2"></i> 123 Main Street, Manila</li>
            <li class="mb-2"><i class="bi bi-envelope-fill me-2"></i> hello@acme.co</li>
            <li class="mb-2"><i class="bi bi-telephone-fill me-2"></i> +63 912 345 6789</li>
          </ul>

          <div class="card border-0 shadow-sm">
            <div class="card-body">
              <?php if (isset($_GET['success'])): ?>
                <p style="color:green;">Message saved successfully!</p>
              <?php elseif (isset($_GET['error'])): ?>
                <p style="color:red;">Failed to save message. Please try again.</p>
              <?php endif; ?>
              <form action="contact.php" method="post" novalidate>
                <div class="mb-3">
                  <label for="name" class="form-label">Name</label>
                  <input type="text" class="form-control" id="name" name="name" required>
                </div>
                <div class="mb-3">
                  <label for="email" class="form-label">Email</label>
                  <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="mb-3">
                  <label for="message" class="form-label">Message</label>
                  <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
                </div>
                <button class="btn btn-primary">Send Message</button>
              </form>
            </div>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="ratio ratio-4x3 rounded overflow-hidden shadow-sm">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3875.777123456789!2d121.000000!3d14.599512!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397c7b5a1b1b1b1%3A0xabcdef1234567890!2sManila%2C%20Philippines!5e0!3m2!1sen!2sus!4v0000000000000" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="py-5 text-center bg-primary text-white">
    <div class="container">
      <h4 class="fw-bold">Ready to start your project?</h4>
      <p class="mb-3">Schedule a free discovery call — we'll help you scope the work.</p>
      <a class="btn btn-light btn-lg" href="#contact">Schedule a Call</a>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="py-4">
    <div class="container d-md-flex justify-content-between align-items-center">
      <div class="mb-3 mb-md-0">
        <a href="admin.php"><strong>Jhen Admin</strong></a>
        <!-- <div class="small text-muted">© <span id="year"></span> Acme Co. All rights reserved.</div> -->
      </div>
      <div>
        <a class="text-decoration-none text-light me-3" href="#"><i class="bi bi-twitter"></i></a>
        <a class="text-decoration-none text-light me-3" href="#"><i class="bi bi-facebook"></i></a>
        <a class="text-decoration-none text-light" href="#"><i class="bi bi-instagram"></i></a>
      </div>
    </div>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // small helpers
    document.getElementById('year').textContent = new Date().getFullYear();
  </script>

</body>

</html>