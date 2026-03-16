<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalles de Empleado</title>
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

        .detail-container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }

        .btn-editar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
        }

        .btn-editar:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            color: white;
        }

        .btn-eliminar {
            color: #dc3545;
            border: 2px solid #dc3545;
        }

        .btn-eliminar:hover {
            background-color: #dc3545;
            border-color: #dc3545;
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
            <div class="row justify-content-center">
                <div class="col-lg-8 col-md-10">
                    <div class="mb-4">
                        <a href="{{ route('empleados.index') }}" class="text-white text-decoration-none">
                            <i class="bi bi-arrow-left"></i> Volver al listado
                        </a>
                    </div>

                    <div class="detail-container">
                        <h1 class="mb-4">
                            <i class="bi bi-person text-primary"></i> Detalles del Empleado
                        </h1>

                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="text-muted">Nombre</h5>
                                <p class="fs-5">{{ $empleado->nombre }}</p>
                            </div>
                            <div class="col-md-6">
                                <h5 class="text-muted">Apellido</h5>
                                <p class="fs-5">{{ $empleado->apellido }}</p>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <h5 class="text-muted">Teléfono</h5>
                                <p class="fs-5">{{ $empleado->telefono ?? 'No especificado' }}</p>
                            </div>
                            <div class="col-md-6">
                                <h5 class="text-muted">Empresa</h5>
                                <p class="fs-5">
                                    @if($empleado->empresa)
                                        <a href="{{ route('empresas.show', $empleado->empresa) }}" class="text-decoration-none">
                                            {{ $empleado->empresa->nombre }}
                                        </a>
                                    @else
                                        Sin empresa
                                    @endif
                                </p>
                            </div>
                        </div>

                        <!-- Botones -->
                        <div class="d-grid gap-3 d-md-flex justify-content-md-end mt-5">
                            <a href="{{ route('empleados.edit', $empleado) }}" class="btn btn-editar btn-lg">
                                <i class="bi bi-pencil"></i> Editar Empleado
                            </a>
                            <form action="{{ route('empleados.destroy', $empleado) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este empleado?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-eliminar btn-lg">
                                    <i class="bi bi-trash"></i> Eliminar Empleado
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- FOOTER -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-6 mb-4 mb-md-0">
                    <h6 class="fw-bold">
                        <i class="bi bi-people"></i> Gestión Empleados
                    </h6>
                    <p class="small text-white-50">Sistema de gestión integral de empresas y empleados</p>
                </div>
                <div class="col-md-6">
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