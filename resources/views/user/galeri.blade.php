<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Galeri - MY Community</title>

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
  text-align: center;
  color: white;
  background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
              url('https://source.unsplash.com/1600x600/?muslimah,hijab') center/cover;
}

/* Gallery */
.gallery img {
  border-radius: 15px;
  transition: 0.3s;
}
.gallery img:hover {
  transform: scale(1.05);
  box-shadow: 0 10px 25px rgba(0,0,0,0.2);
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
        <li class="nav-item"><a class="nav-link" href="{{ url('/event') }}">Event</a></li>
        <li class="nav-item"><a class="nav-link active" href="{{ url('/galeri') }}">Galeri</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero -->
<section class="hero">
  <div>
    <h1>Galeri MY Community</h1>
    <p>Dokumentasi kegiatan muslimah inspiratif</p>
  </div>
</section>

<!-- Galeri -->
<section class="container my-5">
  <h2 class="text-center fw-bold mb-4">Kegiatan Kami</h2>

  <div class="row gallery">

    <div class="col-md-4 mb-4">
      <img src="https://source.unsplash.com/400x300/?hijab,study" class="img-fluid">
    </div>

    <div class="col-md-4 mb-4">
      <img src="https://source.unsplash.com/400x300/?muslim-women,community" class="img-fluid">
    </div>

    <div class="col-md-4 mb-4">
      <img src="https://source.unsplash.com/400x300/?hijab,gathering" class="img-fluid">
    </div>

    <div class="col-md-4 mb-4">
      <img src="https://source.unsplash.com/400x300/?muslimah,event" class="img-fluid">
    </div>

    <div class="col-md-4 mb-4">
      <img src="https://source.unsplash.com/400x300/?hijab,smile" class="img-fluid">
    </div>

    <div class="col-md-4 mb-4">
      <img src="https://source.unsplash.com/400x300/?muslim-women,learning" class="img-fluid">
    </div>

    <div class="col-md-4 mb-4">
      <img src="https://source.unsplash.com/400x300/?hijab,class" class="img-fluid">
    </div>

    <div class="col-md-4 mb-4">
      <img src="https://source.unsplash.com/400x300/?muslimah,discussion" class="img-fluid">
    </div>

    <div class="col-md-4 mb-4">
      <img src="https://source.unsplash.com/400x300/?hijab,friends" class="img-fluid">
    </div>

  </div>
</section>

<!-- Quote -->
<section class="container text-center my-5">
  <h4 class="fw-bold">"Bersama dalam kebaikan, tumbuh menjadi muslimah inspiratif"</h4>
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