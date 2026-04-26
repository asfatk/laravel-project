<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tentang - Muslimah Youth Community</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
  font-family: 'Segoe UI', sans-serif;
  background: linear-gradient(to right, #fde2f3, #e5d4ff, #d4e4ff);
}

/* Navbar */
.navbar {
  background: linear-gradient(to right, #f8a5c2, #c084fc, #7dafff);
}

/* Hero kecil */
.hero-about {
  height: 40vh;
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
  color: white;
  background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
              url('https://source.unsplash.com/1600x600/?muslimah') center/cover;
}

/* Card */
.card {
  border: none;
  border-radius: 20px;
}

/* Footer */
footer {
  background: linear-gradient(to right, #f8a5c2, #c084fc, #7dafff);
  color: white;
  padding: 20px;
  margin-top: 50px;
}
</style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">MY Community</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="{{ url('/beranda') }}">Home</a></li>
        <li class="nav-item"><a class="nav-link active" href="{{ url('/tentang') }}">Tentang</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/berita') }}">Berita</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/event') }}">Event</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/galeri') }}">Galeri</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero -->
<section class="hero-about">
  <div>
    <h1>Tentang Kami</h1>
    <p>Muslimah Youth Community</p>
  </div>
</section>

<!-- Deskripsi -->
<section class="container my-5 text-center">
  <h2 class="fw-bold mb-3">Apa itu MY Community?</h2>
  <p>
    Muslimah Youth Community adalah komunitas yang menjadi wadah bagi muslimah muda
    untuk berkembang, berbagi inspirasi, dan mempererat ukhuwah dalam lingkungan
    yang positif, kreatif, dan islami.
  </p>
</section>

<!-- Visi Misi -->
<section class="container my-5">
  <h2 class="text-center fw-bold mb-4">Visi & Misi</h2>
  <div class="row">

    <!-- Visi -->
    <div class="col-md-6">
      <div class="card shadow-sm p-4 text-center">
        <h5 class="fw-bold">Visi</h5>
        <p>
          Menjadi komunitas muslimah muda yang inspiratif, berilmu,
          serta memiliki akhlak mulia.
        </p>
      </div>
    </div>

    <!-- Misi -->
    <div class="col-md-6">
      <div class="card shadow-sm p-4 text-center">
        <h5 class="fw-bold">Misi</h5>
        <ul class="text-start">
          <li>Mengadakan kajian rutin</li>
          <li>Menyelenggarakan kegiatan sosial</li>
          <li>Mengembangkan kreativitas muslimah</li>
          <li>Membangun ukhuwah yang kuat</li>
        </ul>
      </div>
    </div>

  </div>
</section>

<!-- Quote -->
<section class="container text-center my-5">
  <h4 class="fw-bold">"Muslimah Hebat, Berilmu, dan Menginspirasi"</h4>
</section>

<!-- Footer -->
<footer class="text-center">
  <p>© 2026 Muslimah Youth Community</p>
  <p>Instagram | Email | Contact</p>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>