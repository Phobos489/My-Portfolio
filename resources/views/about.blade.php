<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Me</title>
    <link rel="icon" type="image/jpg" href="{{ asset('assets/name.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Abel&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/about.css') }}">
    <script src="{{ asset('js/about.js') }}" defer></script>
</head>
<body>
    <div id="dotBackground" aria-hidden="true"></div>

    <nav class="navbar navbar-expand-lg navbar-light" aria-label="Main navigation">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}" aria-label="Back to home page">
                <img src="{{ asset('assets/name.png') }}" alt="Rio Syamsuri logo">
            </a>
        </div>
    </nav>

    <main class="about-page-shell">
        <div class="about-layout">
            <div class="about-main-content">
                <header class="about-header">
                    <h1 class="about-page-title animate-left">About Me</h1>
                    <div class="about-line animate-left"></div>
                    <div class="about-line2 animate-right"></div>
                    <p class="about-introduction animate-left">
                        I am a graduate of the Informatics Engineering (S1) program at Universitas Binaniaga Indonesia with five months of internship experience as a Full-Stack Developer. I have experience developing web-based applications, building REST APIs, and designing and managing databases. Proficient in Node.js, TypeScript, Laravel, PHP, and MySQL, with a strong interest in pursuing a career in Full-Stack Development and AI integration.
                    </p>
                </header>

                <section class="resume-section" aria-labelledby="education-title">
                    <div class="section-heading animate-left">
                        <span class="section-number">01</span>
                        <h2 id="education-title">Education</h2>
                    </div>

                    <article class="animate-left resume-entry">
                        <p class="resume-period">Sep 2022 - Aug 2026</p>
                        <h3>Universitas Binaniaga Indonesia</h3>
                        <p class="resume-subtitle">Informatics Engineering</p>
                        <ul>
                            <li>Actively involved in independent projects.</li>
                            <li>Built an AI-integrated website for a school.</li>
                        </ul>
                    </article>

                    <article class="animate-left resume-entry">
                        <p class="resume-period">Jul 2019 - Jun 2022</p>
                        <h3>SMK Putra Pakuan Bogor</h3>
                        <p class="resume-subtitle">Computer and Network Engineering</p>
                        <ul>
                            <li>Active in extracurricular activities.</li>
                            <li>Computer assembly and maintenance, operating system installation, and computer network configuration.</li>
                        </ul>
                    </article>
                </section>

                <section class="resume-section" aria-labelledby="certifications-title">
                    <div class="section-heading animate-left">
                        <span class="section-number">02</span>
                        <h2 id="certifications-title">Certifications</h2>
                    </div>

                    <article class="animate-left resume-entry resume-entry-compact">
                        <p class="resume-period">Sep 2026 - Sep 2029</p>
                        <h3>BNSP Indonesia Junior Coder Competency Certificate</h3>
                        <p class="resume-subtitle">Badan Nasional Sertifikasi Profesi (BNSP)</p>
                    </article>

                    <article class="animate-left resume-entry resume-entry-compact">
                        <p class="resume-period">Aug 2026 - Now</p>
                        <h3>English Conversation Test UNBIN</h3>
                        <p class="resume-subtitle">MAXY Academy</p>
                    </article>

                    <article class="animate-left resume-entry resume-entry-compact">
                        <p class="resume-period">Sep 2025 - Now</p>
                        <h3>CCNA: Introduction to Networks</h3>
                        <p class="resume-subtitle">Cisco Networking Academy</p>
                    </article>
                </section>

                <section class="resume-section resume-section-last" aria-labelledby="achievement-title">
                    <div class="section-heading animate-left">
                        <span class="section-number">03</span>
                        <h2 id="achievement-title">Achievement</h2>
                    </div>

                    <article class="animate-left resume-entry resume-entry-compact achievement-entry">
                        <p class="resume-period">Oct 2025 - Oct 2075</p>
                        <h3>Copyright Certificate: Poster Pengenalan Komputer dan Internet Bagi Anak SMP-SMA di Desa Tajurhalang</h3>
                        <p class="resume-subtitle">Direktorat Jenderal Kekayaan Intelektual (DJKI)</p>
                    </article>
                </section>
            </div>

            <aside class="about-photo-column" aria-label="Profile photo">
                <div class="about-photo-sticky">
                    <div class="about-photo-frame animate-right">
                        <img src="{{ asset('assets/about.jpg') }}" alt="Photo of Rio Syamsuri" class="about-profile-photo">
                    </div>
                </div>
            </aside>
        </div>
    </main>
</body>
</html>
