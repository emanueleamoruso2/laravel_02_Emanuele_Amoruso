<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>HomePage</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<link rel="stylesheet" href="../../../public/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg bg-black text-white">
<div class="container-fluid">
<a class="navbar-brand text-white" href="/Home">Logo</a>
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
<span class="navbar-toggler-icon"></span>
</button>
<div class="collapse navbar-collapse" id="navbarSupportedContent">
<ul class="navbar-nav mx-auto mb-2 mb-lg-0">
<li class="nav-item text-white">
<a class="nav-link text-white" aria-current="page" href="/Home">Home</a>
</li>
<li class="nav-item text-white">
<a class="nav-link text-white" href="{{route('aboutUs')}}">Chi Siamo</a>
</li>
<li class="nav-item text-white">
<a class="nav-link text-white" href="{{route('Servizi')}}">Servizi</a>
</li>
</ul>
</div>
</div>
</nav>

<div class="container-fluid vh-100">
<div class="row justify-content-center align-items-center vh-100">
<div class="col-12 text-center text-black">
    Dettagli della persona: {{$people['nome']}} {{$people['Cognome']}}
</div>
</div>
</div>





<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>