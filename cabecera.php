
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Control</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* ====== BASE ====== */
        body {
            background-color: #f1f5f9;
            font-family: Arial, Helvetica, sans-serif;
            min-height: 100vh;
        }

        /* ====== NAVBAR ====== */
        .navbar {
            background-color: #ffffff;
            border-bottom: 2px solid #22c55e;
        }

        .navbar-brand {
            font-size: 1.2rem;
            font-weight: bold;
            color: #14532d !important;
        }

        /* ====== LINKS ====== */
        .nav-link {
            color: #14532d !important;
            font-weight: 500;
        }

        .nav-link:hover {
            background-color: #dcfce7;
            border-radius: 0.25rem;
        }

        /* ====== DROPDOWN ====== */
        .dropdown-menu {
            border-radius: 0;
            border: 1px solid #d1fae5;
            padding: 0;
        }

        .dropdown-item {
            padding: 0.75rem 1rem;
            color: #14532d;
        }

        .dropdown-item:hover {
            background-color: #22c55e;
            color: white;
        }

        /* ====== LOGOUT ====== */
        .nav-link.text-danger {
            color: #991b1b !important;
            font-weight: bold;
        }

        .nav-link.text-danger:hover {
            background-color: #fee2e2;
            border-radius: 0.25rem;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">

        <a class="navbar-brand" href="#">
            Panel Administración
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuPrincipal">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                       Conexion
                    </a>
                    <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="db_connect.php"> Conectar</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="db_create.php"> Crear BD</a></li>
                            <li><a class="dropdown-item" href="db_drop.php"> Borrar BD</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="table_create_guests.php"> Crear Tabla</a></li>
                            <li><a class="dropdown-item" href="table_check_exists.php"> Verificar Tabla</a></li>
                            <li><a class="dropdown-item" href="table_drop.php"> Borrar Tabla</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                    Insertar
                    </a>
                    <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="data_insert_single.php"> Registro Único</a></li>
                            <li><a class="dropdown-item" href="data_insert_single_get_last_id.php"> Último ID</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="data_insert_multiple_simple.php"> Múltiple Simple</a></li>
                            <li><a class="dropdown-item" href="data_insert_multiple_prepared.php"> Múltiple Preparado</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="form_insert.php"> Por Formulario</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                    Consultar
                    </a>
                    <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="data_count.php"> Contar Registros</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="data_select_all.php">Ver Todos</a></li>
                            <li><a class="dropdown-item" href="data_select_where.php"> Filtrar (Doe)</a></li>
                            <li><a class="dropdown-item" href="data_select_orderby.php"> Ordenar</a></li>
                            <li><a class="dropdown-item" href="data_select_where_orderby_html_table.php"> Tabla HTML</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="form_search.php"> Buscar (Form)</a></li>
                            <li><a class="dropdown-item" href="form_order.php"> Ordenar (Form)</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                    Modificar
                    </a>
                    <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="data_update.php"> Actualizar (id=2)</a></li>
                            <li><a class="dropdown-item" href="data_delete.php">Borrar (id=3)</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="form_update.php"> Actualizar (Form)</a></li>
                            <li><a class="dropdown-item" href="form_delete.php"> Borrar (Form)</a></li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-danger" href="logout.php">
                        Cerrar sesión
                    </a>
                </li>

            </ul>
        </div>
    </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
