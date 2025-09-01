<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelompok 6</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: "Segoe UI", sans-serif;
      background-image: url('img/download.jpeg');
      background-size: cover;
      background-attachment: fixed;
      background-position: center;
      min-height: 100vh;
    }

    /* Hero */
    .hero {
      background: linear-gradient(rgba(30, 58, 138, 0.7), rgba(59, 130, 246, 0.7)),
        url('img/keluarga besar kelompok 6.jpeg') no-repeat center/cover;
      color: white;
      height: 85vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
    }

    .hero h1 {
      font-size: 4rem;
      font-weight: bold;
    }

    .hero p {
      font-size: 1.2rem;
      margin-top: 10px;
    }

    /* Section About */
    .section-title {
      font-weight: bold;
      font-size: 2.5rem;
    }

    .section-subtitle {
      color: #555;
      max-width: 700px;
      margin: auto;
      font-size: 1rem;
    }

    /* Card Anggota */
    .member-card {
      border: none;
      background: white;
      border-radius: 15px;
      transition: all 0.4s ease;
      padding: 20px 15px;
      text-align: center;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
    }

    .member-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.25);
    }

    .member-card img {
      width: 150px;
      height: 150px;
      object-fit: cover;
      border-radius: 50%;
      margin-bottom: 15px;
      border: 5px solid #f8f9fa;
    }

    .member-card h5 {
      font-weight: bold;
      margin-bottom: 5px;
    }

    .member-role {
      font-size: 0.95rem;
      font-weight: 600;
      color: #0d6efd;
    }

    footer {
      background: #1f2937;
      color: white;
      padding: 20px 0;
      text-align: center;
      margin-top: 50px;
    }

    /* Animasi Scroll */
    .fade-in {
      opacity: 0;
      transform: translateY(40px);
      transition: all 0.8s ease-in-out;
    }

    .fade-in.show {
      opacity: 1;
      transform: translateY(0);
    }
  </style>
</head>

<body>
  <!-- Navbar -->
  <nav class="navbar shadow-sm" 
     style="background: linear-gradient(90deg, #2563eb, #3b82f6); 
            border-bottom: 4px solid #facc15;">
  <div class="container justify-content-center">
    <a class="navbar-brand fw-bolder font-monospace fs-2 text-light" 
       style="text-shadow: 2px 2px 15px rgba(0,0,0,0.6); letter-spacing: 2px;">
      ✨ Kelompok <span class="text-warning">6</span> ✨
    </a>
  </div>
</nav>



  <!-- Hero -->
  <section class="hero">
    <div class="container">
      <h1>HELLO!</h1>
      <p>Selamat datang di website kelompok 6</p>
      <a href="#about" class="btn btn-light btn-lg mt-3">MULAI SEKARANG!!</a>
    </div>
  </section>

  <!-- About Us -->
  <section class="py-5" id="about">
    <div class="container text-center">
      <h2 class="section-title mb-3">anggota <span class="text-primary">kelompok</span></h2>
      <p class="section-subtitle mb-5">
       
      </p>

      <div class="row g-4 justify-content-center">
        <!-- Member -->
        <div class="col-md-4 col-lg-3 fade-in">
          <div class="member-card">
            <img src="img/dika.jpeg" alt="Andika">
            <h5>Andika Rafif Maulana</h5>
            <p class="member-role">Ketua Kelompok</p>
          </div>
        </div>

        <div class="col-md-4 col-lg-3 fade-in">
          <div class="member-card">
            <img src="img/akbar.jpg" alt="Akbar">
            <h5>Akbar Zharatte</h5>
            <p class="member-role">Anggota</p>
          </div>
        </div>

        <div class="col-md-4 col-lg-3 fade-in">
          <div class="member-card">
            <img src="img/daffa.jpg" alt="Daffa">
            <h5>Daffa Aditya Putra</h5>
            <p class="member-role">Anggota</p>
          </div>
        </div>

        <div class="col-md-4 col-lg-3 fade-in">
          <div class="member-card">
            <img src="img/firda.jpeg" alt="Firda">
            <h5 class="text-primary">Firda Agustin</h5>
            <p class="member-role">Anggota</p>
          </div>
        </div>

        <div class="col-md-4 col-lg-3 fade-in">
          <div class="member-card">
            <img src="img/eca.jpg" alt="Reisa">
            <h5 class="text-primary">Reisa Nurajmia</h5>
            <p class="member-role">Anggota</p>
          </div>
        </div>

        <div class="col-md-4 col-lg-3 fade-in">
          <div class="member-card">
            <img src="img/anisa.jpg" alt="Annisa">
            <h5 class="text-primary">Annisa Maulida</h5>
            <p class="member-role">Anggota</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ... Bagian About Us sebelumnya ... -->

<!-- Hobby Section -->
<section class="py-5" id="hobby">
  <div class="container text-center">
    <h2 class="section-title mb-4">Deskripsi Umum  <span class="text-primary">Hobby Kelompok</span></h2>
    <p class="section-subtitle mb-5">
      Selain belajar dan bekerja sama sebagai sebuah tim, kami juga memiliki beragam hobi yang menjadi cara kami untuk bersantai, mengekspresikan diri, dan semakin mempererat kebersamaan. Dari bermain game, mendengarkan musik, hingga olahraga dan menulis, semua hobi ini membuat suasana kelompok kami semakin seru dan berwarna`
    </p>

    <div class="row g-4 justify-content-center">
      <!-- Hobby 1 -->
      <div class="col-md-4 col-lg-3 fade-in">
        <div class="hobby-card">
          <div class="hobby-icon">🎮</div>
          <h5>Daffa 'GAME'</h5>
          <p> bermain game untuk refreshing setelah belajar.</p>
        </div>
      </div>

      <!-- Hobby 2 -->
      <div class="col-md-4 col-lg-3 fade-in">
        <div class="hobby-card">
          <div class="hobby-icon">🎶</div>
          <h5> Firda 'Mendengarkan Musik'</h5>
          <p>Musik jadi teman setia saat belajar maupun santai.</p>
        </div>
      </div>

      <!-- Hobby 3 -->
      <div class="col-md-4 col-lg-3 fade-in">
        <div class="hobby-card">
          <div class="hobby-icon">⚽</div>
          <h5>reisa 'memasak'</h5>
          <p>karena saya suka mencoba hal baru dan berexperimen</p>
        </div>
      </div>

      <!-- Hobby 4 -->
      <div class="col-md-4 col-lg-3 fade-in">
        <div class="hobby-card">
          <div class="hobby-icon">📸</div>
          <h5>Anisa 'nonton film' </h5>
          <p>menambah wawasan terbaru</p>
        </div>
      </div>

      <!-- Hobby 5 -->
      <div class="col-md-4 col-lg-3 fade-in">
        <div class="hobby-card">
          <div class="hobby-icon">📚</div>
          <h5>Andika 'bola'</h5>
          <p>karena seru dan asik.</p>
        </div>
      </div>

      <!-- Hobby 6 -->
      <div class="col-md-4 col-lg-3 fade-in">
        <div class="hobby-card">
          <div class="hobby-icon">✍️</div>
          <h5> Akbar 'ngelawak'</h5>
          <p>karena membuat orang tersenyum itu mendapatkan pahala </p>
        </div>
      </div>
    </div>
  </div>
</section>

  <footer>
    <h6 class="lead fs-6 m-0">© 2025 Kelompok 6</h6>
  </footer>

  <script>
    // Animasi scroll
    const fadeElements = document.querySelectorAll('.fade-in');
    window.addEventListener('scroll', () => {
      fadeElements.forEach(el => {
        const rect = el.getBoundingClientRect().top;
        if (rect < window.innerHeight - 100) {
          el.classList.add('show');
        }
      });
    });
  </script>
</body>
</html>
