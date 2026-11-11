
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Homepage</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
        crossorigin="anonymous">

    <link rel="stylesheet" href="/style.css">
</head>

<body>

    <nav class="navbar navbar-expand-lg bg-black">
        <div class="container-fluid container-custom">

            <a class="navbar-brand logo" href="{{ route('Homepage') }}">
                <img src="https://picsum.photos/100" alt="Logo" class="logo">
            </a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent"
                aria-expanded="false"
                aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">

                    <li class="nav-item">
                        <a class="nav-link" aria-current="page"
                            href="{{ route('Homepage') }}">
                            Home
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('Articoli') }}">
                            Circuiti
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            Servizi
                        </a>
                    </li>

                </ul>
            </div>

        </div>
    </nav>

    <div class="container-fluid background vh-100">

        <div class="row justify-content-center align-items-start h-100">

            <div class="col-12 text-center testo-circuito fs-1">
                Dettagli del circuito {{ $circuito['name'] }}
            </div>

            <div class="col-12 col-md-6 d-flex justify-content-center align-items-center ps-0 col-custom">

                <img src="{{ $circuito['Foto'] }}"
                    alt="{{ $circuito['name'] }}"
                    class="img-fluid ps-3">

            </div>

            <div class="col-12 col-md-6 d-flex flex-column justify-content-center align-items-center col-custom">

                <ul class="list d-flex justify-content-center flex-column align-items-start">

                    <li class="item">
                        Nome circuito: {{ $circuito['name'] }}
                    </li>

                    <li class="item">
                        Lunghezza circuito: {{ $circuito['Lunghezza'] }}
                    </li>

                    <li class="item">
                        Tempo Percorrenza: {{ $circuito['Tempo'] }}
                    </li>

                </ul>

            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous">
    </script>

</body>

</html>
