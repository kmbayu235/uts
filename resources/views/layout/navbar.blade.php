<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="{{ url('/') }}">🍽️ Toko Makanan</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="{{ route('makanan.index') }}">Makanan</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('kategori.index') }}">Kategori</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('supplier.index') }}">Supplier</a></li>
      </ul>
    </div>
  </div>
</nav>
