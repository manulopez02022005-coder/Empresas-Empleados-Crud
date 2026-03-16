<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Empresas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        main {
            flex: 1;
            padding: 40px 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        footer {
            background-color: #212529;
            color: #fff;
            padding: 30px 0;
            margin-top: auto;
        }

        .card-empresa {
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .card-empresa:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }

        .btn-crear {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
        }

        .btn-crear:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            color: white;
        }
    </style>
</head>

<body>
    <!-- HEADER / NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="bi bi-building"></i> Gestión Empresas
            </a>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <main>
        <div class="container">
            <div class="row mb-4">
                <div class="col-md-6">
                    <h1 class="text-white mb-2">
                        <i class="bi bi-list-ul"></i> Listado de Empresas
                    </h1>
                    <p class="text-white-50">Gestiona todas tus empresas registradas</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="{{ route('empleados.index') }}" class="btn btn-outline-light me-2">
                        <i class="bi bi-people"></i> Ver Empleados
                    </a>
                    <button onclick="window.location.href='{{ route('empresas.create') }}'" class="btn btn-crear btn-lg">
                        <i class="bi bi-plus-circle"></i> Nueva Empresa
                    </button>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- TABLA/TARJETAS DE EMPRESAS -->
            @foreach ($empresas as $empresa)
                <div class="row g-4">
                    <!-- Estas tarjetas se reemplazarán con el loop de empresas -->
                    <div class="col-lg-4 col-md-6">
                        <div class="card card-empresa">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <i class="bi bi-building text-primary"></i> {{ $empresa->nombre }}
                                </h5>
                                <p class="card-text text-muted mb-2">
                                    <i class="bi bi-geo-alt"></i> {{$empresa->direccion}}
                                </p>
                                <p class="card-text text-muted mb-3">
                                    <i class="bi bi-telephone"></i> {{$empresa->telefono}}
                                </p>
                                <div class="badge bg-info mb-3">{{$empresa->empleados()->count()}} empleados</div>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('empresas.show', $empresa) }}" class="btn btn-sm btn-primary" title="Ver detalles">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('empresas.edit', $empresa) }}" class="btn btn-sm btn-warning" title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('empresas.destroy', $empresa) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de que deseas eliminar esta empresa?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Eliminar">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </main>

    <!-- FOOTER -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4 mb-md-0">
                    <h6 class="fw-bold">
                        <i class="bi bi-building"></i> Gestión Empresas
                    </h6>
                    <p class="small text-white-50">Sistema de gestión integral de empresas y empleados</p>
                </div>

                <div class="col-md-4">
                    <h6 class="fw-bold">Contacto</h6>
                    <p class="small text-white-50 mb-0">
                        <i class="bi bi-envelope"></i> info@gestionempresas.com
                    </p>
                    <p class="small text-white-50">
                        <i class="bi bi-telephone"></i> +1 800 123 456
                    </p>
                </div>
            </div>
            <hr class="bg-white-50 mt-4 mb-3">
            <div class="text-center">
                <small class="text-white-50">&copy; 2026 Gestión Empresas. Todos los derechos reservados.</small>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>