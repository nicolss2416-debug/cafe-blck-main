<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel principal — {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <span class="navbar-brand fw-bold">{{ config('app.name') }}</span>
            <div class="d-flex align-items-center gap-3">
                <span class="text-light small">
                    {{ auth()->user()->name }} ({{ auth()->user()->role->nombre }})
                </span>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">
                        Cerrar sesión
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="container py-5">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h1 class="h4 fw-bold mb-2">Bienvenido, {{ auth()->user()->name }}</h1>
                <p class="text-muted mb-0">
                    Rol asignado: <span class="badge bg-dark text-uppercase">{{ auth()->user()->role->nombre }}</span>
                </p>
                
<p class="text-secondary">
    Correo: {{ auth()->user()->email }}<br>
    Último acceso: {{ auth()->user()->ultimo_acceso?->format('d/m/Y H:i') }}
</p>
            </div>
        </div>
    </main>
</body>
</html>
