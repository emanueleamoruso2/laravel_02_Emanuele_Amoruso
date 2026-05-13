<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Homepage</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg bg-black sticky-top">
<div class="container-fluid container-custom">
<a class="navbar-brand logo" href="{{route('Homepage')}}"><img src="https://picsum.photos/100" alt="Logo" class="logo"></a>
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
<span class="navbar-toggler-icon"></span>
</button>
<div class="collapse navbar-collapse" id="navbarSupportedContent">
<ul class="navbar-nav mx-auto mb-2 mb-lg-0">
<li class="nav-item">
<a class="nav-link" aria-current="page" href="{{route('Homepage')}}">Home</a>
</li>
<li class="nav-item">
<a class="nav-link" href="{{route('Articoli')}}">Circuiti</a>
</li>
<li class="nav-item">
<a class="nav-link" href="#">Servizi</a>
</li>
</ul>
</div>
</div>
</nav>
<div class="container-fluid vh-100 background">
<div class="row vh-100 justify-content-center align-items-center">
<div class="col-12">
<h1 class=" text-danger text-center">I tre Circuiti Storici della Formula 1</h1>
</div>
@foreach($circuito as $circuito)
<div class="col-12 col-md-3 d-flex flex-row justify-content-center align-items-center">
<div class="card" style="width: 21rem;">
<img src="{{$circuito['Foto']}}" class="card-img-top img-fluid foto" alt="Foto">
<div class="card-body">
<h2 class="card-title">{{$circuito['name']}}</h2>
<p class="card-text">{{$circuito['Lunghezza']}}</p>
<a href="{{route('circuitodetail',[$circuito['name']])}}" class="btn btn-primary">Vai al dettaglio</a>
</div>
</div>
</div>
@endforeach
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>