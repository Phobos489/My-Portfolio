<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Welcome</title>
  <link rel="icon" type="image/jpg" href="{{ asset('assets/name.png') }}">
  <!-- External CSS Libraries -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Abel&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}">
  <script src="{{ asset('js/portfolio.js') }}" defer></script>
</head>
<body>
<!-- <div id="dotBackground"></div> -->
<!-- https://www.canva.com/design/DAGfhqPFqTY/vQNjzjGBByTuKde6AaMnHA/edit -->
<video id="videoBackground" autoplay muted playsinline>
  <source src="{{ asset('assets/fbk.mp4') }}" type="video/mp4">
  Your browser does not support the video tag.
</video>

<button id="scrollButton" class="scroll-button">
  <i class="fas fa-arrow-up"></i> <!-- Ikon panah ke atas -->
</button>

  <!-- Navigation Bar -->
  <nav class="navbar navbar-expand-lg navbar-light">
    <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center" id="navbarIcon">
  <img src="{{ asset('assets/name.png') }}" alt="Profile">
</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <div class="ms-auto">
          <i class="fas fa-bars" id="menuIcon"></i> <!-- Ikon menu dari Font Awesome -->
        </div>
      </div>
    </div>
  </nav>

  <!-- Lingkaran animasi -->
  <div id="circleAnimation" class="circle-animation"></div>

  <div id="mobileMenu" class="mobile-menu">
    <i class="fas fa-times" id="closeIcon"></i>
    <ul>
      <li class="menu-text">Menu</li>
      <li><a href="#about">About</a></li>
      <li><a href="#project">Project</a></li>
      <li><a href="#contact">Contact</a></li>
    </ul>
  </div>

  <!-- Hero Section -->
<section id="hero">
  <div class="vertical-line-hero"></div>
  <div class="container d-flex align-items-center">
    <div class="hero-content">
      <p class="lead hero-profession">Rio Syamsuri</p>
      <h1 class="display-4 hero-title">Fullstack Developer</h1>
      <!-- Tambahkan garis di sini -->
      <div class="hero-line animate-hero-line"></div>
      <div class="hero-line2 animate-hero-line2"></div>
      <p class="hero-description">
        Hi, I'm Rio, a Full-Stack Developer who enjoys turning ideas into fast, reliable web applications, from clean REST APIs and well-structured databases to polished user interfaces. I'm currently exploring how AI can be integrated into modern products, and I'm open to new opportunities and collaborations.
      </p>
      <button type="button" class="btn btn-secondary" id="downloadcv">Download CV</button>
      <button type="button" class="btn btn-outline-secondary" id="moreButton">Next</button>
    </div>
    <div class="hero-image ms-5">
      <img src="{{ asset('assets/hero.jpg') }}" alt="Profile" class="hero-profile-img animate-hero-image">
    </div>
  </div>
</section>

  <!-- About Section -->
<section id="about" class="py-5">
  <div class="container d-flex align-items-center">
    <div class="about-image me-5">
      <img src="{{ asset('assets/about.jpg') }}" alt="About Image" class="about-profile-img animate-about-image">
    </div>
    <div class="about-content">
      <h2 class="about-title animate animate-title">About Me</h2>
      <!-- Tambahkan garis di sini -->
      <div class="about-line animate-about-line"></div>
      <div class="about-line2 animate-about-line2"></div>
      <p class="text animate animate-text">
        If you want to know me better, let me introduce myself further.
      </p>
      <button type="button" class="btn btn-outline-secondary animate animate-button" onclick="window.location.href='{{ route('about') }}'">Learn More</button>
    </div>
  </div>
</section>

  <!-- Project Section -->
  <section id="project">
    <div class="container">
      <!-- Judul "My Project" -->
      <div class="project-title-container text-center">
        <h2 class="project-title animate animate-title">My Project</h2>
        <!-- Tambahkan garis di sini -->
      <div class="project-line animate-project-line"></div>
      <div class="project-line2 animate-project-line2"></div>
      </div>

      <!-- Container untuk gambar dan konten -->
      <div class="project-content-wrapper">
        <div class="project-images">
          <div class="project-image animate-project-image">
            <img src="{{ asset('assets/dukcapil.png') }}" alt="Dukcapil Haltimkab Project" class="project-img dukcapil-img">
          </div>
          <div class="project-image animate-project-image">
            <img src="{{ asset('assets/devchat3.png') }}" alt="Devhat Project" class="project-img devchat-img">
          </div>
          <div class="project-image animate-project-image">
            <img src="{{ asset('assets/student_app2.png') }}" alt="Student App Project" class="project-img student-img">
          </div>
        </div>
        <div class="project-content">
          <p class="project-description animate animate-text">
            The following are some of the projects I have made. This showcases my skills and expertise in web and mobile development.
          </p>
          <!-- Di dalam section project -->
<button type="button" class="btn btn-outline-secondary animate animate-button" onclick="window.location.href='{{ route('projects') }}'">Show Projects</button>
        </div>
      </div>
    </div>
  </section>

  <!-- Contact Section -->
  <section id="contact" class="py-5">
    <div class="container d-flex align-items-center">
      <div class="contact-content me-5">
        <h2 class="contact-title animate animate-title">Contact Me</h2>
      <!-- Tambahkan garis di sini -->
      <div class="contact-line animate-contact-line"></div>
      <div class="contact-line2 animate-contact-line2"></div>
        <p class="contact-text animate animate-text">
          If you have any questions you'd like to ask, don't hesitate to contact me!
        </p>
        <p class="social-text animate animate-text"><a class="email-link" href="https://mail.google.com/mail/?view=cm&fs=1&to=riosyamsuri@gmail.com" target="_blank" rel="noopener noreferrer">riosyamsuri@gmail.com</a></p>
        <div class="social-icons-wrapper">
          <div class="wrapper">
            <a class="social animate-icon" id="whatsappIcon" href="https://wa.me/6285158110489" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
              <span class="whatsapp"></span>
            </a>
            <a class="social animate-icon" id="instagramIcon" href="https://www.instagram.com/phobos489" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
              <span class="instagram"></span>
            </a>
            <a class="social animate-icon" id="facebookIcon" href="https://web.facebook.com/rioo489" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
              <span class="facebook"></span>
            </a>
            <a class="social animate-icon" id="xIcon" href="https://x.com/phobos489" target="_blank" rel="noopener noreferrer" aria-label="X">
              <span class="x"></span>
            </a>
            <a class="social animate-icon" id="githubIcon" href="https://github.com/Phobos489" target="_blank" rel="noopener noreferrer" aria-label="GitHub">
              <span class="github"></span>
            </a>
          </div>
        </div>
      </div>
      <div class="contact-image">
        <img src="{{ asset('assets/contact.png') }}" alt="Contact Image" class="contact-profile-img animate-contact-image">
      </div>
    </div>
  </section>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" defer></script>
</body>
</html>