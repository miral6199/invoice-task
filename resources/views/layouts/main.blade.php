<!DOCTYPE html>
<html>

<head>
    <title>Laravel 8 CRUD Application </title>
</head>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">My Laravel App</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a href="{{ url('/items') }}" class="nav-link {{ request()->is('items*') ? 'active' : '' }}">Item</a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('/customer') }}" class="nav-link {{ request()->is('customer*') ? 'active' : '' }}">Customer</a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('/invoices') }}" class=" nav-link {{ request()->is('invoices*') ? 'active' : '' }}">invoices</a>
                    </li>
                </ul>


            </div>
        </div>
    </nav>
    <div class="container">
        @yield('content')
    </div>
    <script src="https://jsdelivr.net"></script>
</body>

</html>