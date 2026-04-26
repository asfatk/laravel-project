<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Berita - MY Community</title>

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
  height: 40vh;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  text-align: center;
  background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
              url('https://source.unsplash.com/1600x600/?muslimah-community') center/cover;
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

/* Sidebar */
.sidebar {
  background: white;
  border-radius: 15px;
  padding: 20px;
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
        <li class="nav-item"><a class="nav-link active" href="{{ url('/berita') }}">Berita</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/event') }}">Event</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/galeri') }}">Galeri</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero -->
<section class="hero">
  <div>
    <h1>Berita MY Community</h1>
    <p>Update kegiatan & inspirasi muslimah muda</p>
  </div>
</section>

<!-- Content -->
<div class="container my-5">
  <div class="row">

    <!-- BERITA UTAMA -->
    <div class="col-md-8">

      <!-- Artikel 1 -->
      <div class="card mb-4 shadow-sm">
        <img src="https://source.unsplash.com/800x400/?hijab" class="card-img-top">
        <div class="card-body">
          <h4>Kajian Rutin Muslimah Setiap Pekan</h4>
          <p>Kegiatan kajian rutin MY Community menjadi sarana meningkatkan iman dan ilmu bagi para anggota.</p>
        </div>
      </div>

      <!-- Artikel 2 -->
      <div class="card mb-4 shadow-sm">
        <img src="https://source.unsplash.com/800x400/?muslim-women" class="card-img-top">
        <div class="card-body">
          <h4>Sharing Session: Self Development Muslimah</h4>
          <p>Diskusi interaktif mengenai pengembangan diri dan potensi muslimah di era modern.</p>
        </div>
      </div>

      <!-- Artikel 3 -->
      <div class="card mb-4 shadow-sm">
        <img src="https://source.unsplash.com/800x400/?islamic-event" class="card-img-top">
        <div class="card-body">
          <h4>Event Ramadhan Penuh Berkah</h4>
          <p>Program spesial Ramadhan dengan kegiatan sosial, kajian, dan berbagi bersama.</p>
        </div>
      </div>

      <!-- Artikel 4 -->
      <div class="card mb-4 shadow-sm">
        <img src="https://source.unsplash.com/800x400/?charity" class="card-img-top">
        <div class="card-body">
          <h4>Bakti Sosial MY Community</h4>
          <p>Kegiatan sosial sebagai bentuk kepedulian terhadap masyarakat sekitar.</p>
        </div>
      </div>

      <!-- Artikel 5 -->
      <div class="card mb-4 shadow-sm">
        <img src="https://source.unsplash.com/800x400/?study-group" class="card-img-top">
        <div class="card-body">
          <h4>Belajar Bersama Muslimah</h4>
          <p>Program belajar bersama untuk meningkatkan wawasan akademik dan spiritual.</p>
        </div>
      </div>

    </div>

    <!-- SIDEBAR -->
    <div class="col-md-4">

      <!-- Kategori -->
      <div class="sidebar mb-4 shadow-sm">
        <h5 class="fw-bold">Kategori</h5>
        <ul class="list-unstyled">
          <li>📌 Kajian</li>
          <li>📌 Event</li>
          <li>📌 Inspirasi</li>
          <li>📌 Sosial</li>
        </ul>
      </div>

      <!-- Berita Populer -->
      <div class="sidebar shadow-sm">
        <h5 class="fw-bold">Berita Populer</h5>
        <ul class="list-unstyled">
          <li>✨ Kajian Pekanan</li>
          <li>✨ Event Ramadhan</li>
          <li>✨ Workshop Muslimah</li>
          <li>✨ Gathering Community</li>
        </ul>
      </div>

    </div>

  </div>
</div>

<!-- Footer -->
<footer class="text-center">
  <p>© 2026 Muslimah Youth Community</p>
  <p>Instagram | Email | Contact</p>
</footer>

<!-- Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>