<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Masuk') - ChemSale</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <style>
        body { background: linear-gradient(135deg,#1e40af,#16a34a); min-height:100vh; display:flex; align-items:center; }
        .auth-card { max-width:420px; margin:auto; border:none; border-radius:1rem; box-shadow:0 10px 30px rgba(0,0,0,.2); }
        .brand { font-weight:700; color:#1e40af; }
    </style>
</head>
<body>
<div class="container">
    <div class="card auth-card p-4">
        <div class="text-center mb-4">
            <a href="{{ route('home') }}" class="text-decoration-none brand fs-3"><i class="bi bi-flask2 me-1"></i>ChemSale</a>
        </div>
        @yield('content')
    </div>
</div>
</body>
</html>
