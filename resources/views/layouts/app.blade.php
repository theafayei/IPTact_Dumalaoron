<!DOCTYPE html>
<html>
<head>
    <title>SHOP app</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

    {{-- <center><h1>DeliShop</h1>
    <nav>
        <a href="/customers" style="color:rgb(153, 39, 58)">Customers</a> |
        <a href="/deliveries" style="color:rgb(153, 39, 58)">Deliveries</a> |
        <a href="/stocks" style="color:rgb(153, 39, 58)">Stocks</a>
    </nav>
   </center>
    <hr style="height: 6px; background-color: rgb(207, 129, 142);">

    @yield('content') --}}

    <nav class="navbar navbar-expand-lg" style="background-color: #846BBEFF;">
        <div class="container">
            <a class="navbar-brand text-white fw-bold" href="/">DeliShop</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="/customers">Customers</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="/deliveries">Deliveries</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="/stocks">Stocks</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        @yield('content')
    </div>
</body>
</html>
