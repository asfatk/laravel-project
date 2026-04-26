<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Event - MY Community</title>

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

/* Hero */
.hero {
  height: 50vh;
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
  color: white;
  background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
              url('https://source.unsplash.com/1600x600/?muslimah-event') center/cover;
}

/* Card */
.card {
  border: none;
  border-radius: 20px;
  transition: 0.3s;
}
.card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

/* Badge */
.badge-custom {
  background: linear-gradient(to right, #f8a5c2, #c084fc, #7dafff);
}

/* CTA */
.cta {
  background: linear-gradient(to right, #f8a5c2, #c084fc, #7dafff);
  color: white;
  padding: 40px;
  border-radius: 20px;
  text-align: center;
}

/* Footer */
footer {
  background: linear-gradient(to right, #f8a5c2, #c084fc, #7dafff);
  color: white;
  padding: 20px;
  margin-top: 40px;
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
        <li class="nav-item"><a class="nav-link" href="{{ url('/tentang') }}">Tentang</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/berita') }}">Berita</a></li>
        <li class="nav-item"><a class="nav-link active" href="{{ url('/event') }}">Event</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/galeri') }}">Galeri</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero -->
<section class="hero">
  <div>
    <h1>Event MY Community</h1>
    <p>Kegiatan inspiratif untuk muslimah muda</p>
  </div>
</section>

<!-- Upcoming Event -->
<section class="container my-5">
  <h2 class="text-center fw-bold mb-4">✨ Upcoming Event</h2>

  <div class="card shadow-sm p-4 text-center">
    <h3>Workshop Muslimah Kreatif 2026</h3>
    <p class="text-muted">📅 10 Mei 2026 | 📍 Online & Offline</p>
    <p>
      Pelatihan kreatif untuk mengembangkan skill muslimah dalam bidang desain,
      bisnis, dan personal branding.
    </p>
    <span class="badge badge-custom p-2">Segera Dibuka</span>
  </div>
</section>

<!-- Daftar Event -->
<section class="container my-5">
  <h2 class="text-center fw-bold mb-4">Event Lainnya</h2>

  <div class="row">

    <div class="col-md-4">
      <div class="card shadow-sm mb-4">
        <img src="https://source.unsplash.com/400x300/?islamic-event" class="card-img-top">
        <div class="card-body">
          <h5>Kajian Akbar</h5>
          <p>Kajian bersama ustadzah inspiratif.</p>
          <small>📅 Juni 2026</small>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card shadow-sm mb-4">
        <img src="https://source.unsplash.com/400x300/?women-community" class="card-img-top">
        <div class="card-body">
          <h5>Community Gathering</h5>
          <p>Silaturahmi dan sharing session.</p>
          <small>📅 Juli 2026</small>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card shadow-sm mb-4">
        <img src="https://source.unsplash.com/400x300/?charity-event" class="card-img-top">
        <div class="card-body">
          <h5>Bakti Sosial</h5>
          <p>Kegiatan sosial bersama masyarakat.</p>
          <small>📅 Agustus 2026</small>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- CTA -->
<section class="container my-5">
  <div class="cta">
    <h3>Yuk Ikut Event Kami!</h3>
    <p>Bergabunglah dan jadi muslimah yang aktif, kreatif, dan inspiratif 💖</p>
    <a href="#" class="btn btn-light">Daftar Sekarang</a>
  </div>
</section>

<!-- Footer -->
<footer class="text-center">
  <p>© 2026 Muslimah Youth Community</p>
  <p>Instagram | Email | Contact</p>
</footer>

<!-- Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>