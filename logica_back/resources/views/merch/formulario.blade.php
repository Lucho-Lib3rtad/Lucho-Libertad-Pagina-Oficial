<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos - Lucho Libertad</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="Luciano Di Primio">
    <link rel="icon" href="{{ asset('assets/LOGO.ico') }}" type="image/x-ico">
    <meta name="theme-color" content="#000000">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top bg-dark border-bottom border-body" data-bs-theme="dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="{{ url('/') }}">
      <img src="{{ asset('assets/LETRAS LOGO.png') }}" alt="Lucho LIBERTAD" width="200" height="100">
    </a>
    <img src="{{ asset('assets/LOGO.png') }}" alt="LOGOTIPO" width="100" height="100">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link active" href="#">En el Pie</a></li>
        <li class="nav-item"><a class="nav-link" href="https://linktr.ee/lucholibertad" target="_blank">Linktr.ee</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Secciones</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">INICIOS</a></li>
            <li><a class="dropdown-item" href="#">DISCOGRAFÍA</a></li>
            <li><a class="dropdown-item" href="#">PRODUCTOS</a></li>
          </ul>
        </li>
        <li class="nav-item"><a class="nav-link disabled">Lucho Libertad</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <div class="row text-center mb-4">
    <div class="col-md-6">
      <img src="{{ asset('assets/CUADRO.png') }}" class="img-fluid rounded" alt="Cuadro" width="500" height="670">
      <p class="mt-2"><strong>Cuadro decorativo exclusivo</strong></p>
    </div>
    <div class="col-md-6">
      <img src="{{ asset('assets/MERCH.jpg') }}" class="img-fluid rounded" alt="Remeras" width="750" height="400">
      <p class="mt-2"><strong>Remeras edición limitada</strong></p>
    </div>
  </div>
</div>
  @section('content')
<div class="container">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <h2>Encargar Producto</h2>

    <form method="POST" action="{{ route('merch.procesar') }}">
        @csrf

        <div class="mb-3">
            <label for="name">Nombre</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}">
            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label for="email">Correo Electrónico</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}">
            @error('email') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label for="comment">Comentario</label>
            <textarea name="comment" class="form-control">{{ old('comment') }}</textarea>
        </div>

        <div class="mb-3">
            <label>Género</label><br>
            <label><input type="radio" name="gender" value="female"> Mujer</label>
            <label><input type="radio" name="gender" value="male"> Hombre</label>
            <label><input type="radio" name="gender" value="other"> Otro</label>
            @error('gender') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <button type="submit" class="btn btn-primary">Encargar</button>
    </form>
</div>


</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
