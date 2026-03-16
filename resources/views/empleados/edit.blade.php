<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Empleado</title>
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

        .form-container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }

        .form-label {
            font-weight: 600;
            color: #333;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .btn-guardar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            font-weight: 600;
            padding: 10px 30px;
        }

        .btn-guardar:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            color: white;
        }

        .btn-cancelar {
            color: #667eea;
            border: 2px solid #667eea;
            font-weight: 600;
            padding: 10px 30px;
        }

        .btn-cancelar:hover {
            background-color: #667eea;
            border-color: #667eea;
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
                        <a href="{{ route('empleados.show', $empleado) }}" class="text-white text-decoration-none">
                            <i class="bi bi-arrow-left"></i> Volver a detalles
                        </a>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="form-container">
                        <h1 class="mb-4">
                            <i class="bi bi-pencil text-primary"></i> Editar Empleado
                        </h1>

                        <form action="{{ route('empleados.update', $empleado) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <!-- Campo Nombre -->
                            <div class="mb-4">
                                <label for="nombre" class="form-label">
                                    <i class="bi bi-person text-primary"></i> Nombre
                                </label>
                                <input type="text" class="form-control form-control-lg" id="nombre" name="nombre"
                                    value="{{ old('nombre', $empleado->nombre) }}" placeholder="Ej: Juan" required>
                                <small class="form-text text-muted">Ingresa el nombre del empleado</small>
                            </div>

                            <!-- Campo Apellido -->
                            <div class="mb-4">
                                <label for="apellido" class="form-label">
                                    <i class="bi bi-person text-success"></i> Apellido
                                </label>
                                <input type="text" class="form-control form-control-lg" id="apellido" name="apellido"
                                    value="{{ old('apellido', $empleado->apellido) }}" placeholder="Ej: Pérez" required>
                                <small class="form-text text-muted">Ingresa el apellido del empleado</small>
                            </div>

                            <!-- Campo Teléfono -->
                            <div class="mb-4">
                                <label for="telefono" class="form-label">
                                    <i class="bi bi-telephone text-info"></i> Teléfono
                                </label>
                                <input type="tel" class="form-control form-control-lg" id="telefono" name="telefono"
                                    value="{{ old('telefono', $empleado->telefono) }}" placeholder="Ej: +1 234 567 890">
                                <small class="form-text text-muted">Número de contacto (opcional)</small>
                            </div>

                            <!-- Campo Empresa -->
                            <div class="mb-4">
                                <label for="empresa_id" class="form-label">
                                    <i class="bi bi-building text-warning"></i> Empresa
                                </label>
                                <select class="form-select form-select-lg" id="empresa_id" name="empresa_id" required>
                                    <option value="">Selecciona una empresa</option>
                                    @foreach($empresas as $empresa)
                                        <option value="{{ $empresa->id }}" {{ old('empresa_id', $empleado->empresa_id) == $empresa->id ? 'selected' : '' }}>
                                            {{ $empresa->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="form-text text-muted">Selecciona la empresa a la que pertenece el empleado</small>
                            </div>

                            <!-- Botones -->
                            <div class="d-grid gap-3 d-md-flex justify-content-md-end mt-5">
                                <a href="{{ route('empleados.show', $empleado) }}" class="btn btn-cancelar btn-lg">
                                    <i class="bi bi-x-circle"></i> Cancelar
                                </a>
                                <button type="submit" class="btn btn-guardar btn-lg">
                                    <i class="bi bi-check-circle"></i> Actualizar Empleado
                                </button>
                            </div>
                        </form>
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