<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Empleados</title>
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

        .card-empleado {
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .card-empleado:hover {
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
                <i class="bi bi-people"></i> Gestión Empleados
            </a>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <main>
        <div class="container">
            <div class="row mb-4">
                <div class="col-md-6">
                    <h1 class="text-white mb-2">
                        <i class="bi bi-list-ul"></i> Listado de Empleados
                    </h1>
                    <p class="text-white-50">Gestiona todos tus empleados registrados</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="{{ route('empresas.index') }}" class="btn btn-outline-light me-2">
                        <i class="bi bi-building"></i> Ver Empresas
                    </a>
                    <button onclick="window.location.href='{{ route('empleados.create') }}'" class="btn btn-crear btn-lg">
                        <i class="bi bi-plus-circle"></i> Nuevo Empleado
                    </button>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- TABLA/TARJETAS DE EMPLEADOS -->
            @if($empleados->count() > 0)
                <div class="row g-4">
                    @foreach ($empleados as $empleado)
                        <div class="col-lg-4 col-md-6">
                            <div class="card card-empleado">
                                <div class="card-body">
                                    <h5 class="card-title">
                                        <i class="bi bi-person text-primary"></i> {{ $empleado->nombre }} {{ $empleado->apellido }}
                                    </h5>
                                    <p class="card-text text-muted mb-2">
                                        <i class="bi bi-building"></i> {{ $empleado->empresa->nombre ?? 'Sin empresa' }}
                                    </p>
                                    <p class="card-text text-muted mb-3">
                                        <i class="bi bi-telephone"></i> {{ $empleado->telefono ?? 'No especificado' }}
                                    </p>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('empleados.show', $empleado) }}" class="btn btn-sm btn-primary" title="Ver detalles">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('empleados.edit', $empleado) }}" class="btn btn-sm btn-warning" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('empleados.destroy', $empleado) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este empleado?')">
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
                    @endforeach
                </div>
            @else
                <div class="text-center">
                    <div class="card">
                        <div class="card-body">
                            <i class="bi bi-people text-muted" style="font-size: 3rem;"></i>
                            <h5 class="card-title text-muted mt-3">No hay empleados registrados</h5>
                            <p class="card-text text-muted">Comienza creando tu primer empleado.</p>
                            <a href="{{ route('empleados.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i> Crear Primer Empleado
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </main>

    <!-- FOOTER -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4 mb-md-0">
                    <h6 class="fw-bold">
                        <i class="bi bi-people"></i> Gestión Empleados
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