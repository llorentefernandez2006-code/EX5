<?php
 include "autenticacion.php";
 include "cabecera.php";
?>
<div class="row justify-content-center mt-4">
    <div class="col-lg-10">

        <!-- Mensaje principal -->
        <div class="alert alert-success shadow-sm d-flex align-items-center">
            <i class="bi bi-house-door-fill fs-3 me-3"></i>
            <div>
                <h4 class="alert-heading mb-1">Menú Principal</h4>
                <p class="mb-0">
                    Utiliza el menú de navegación superior para acceder de forma rápida a todas las funcionalidades del sistema.
                </p>
            </div>
        </div>

        <!-- Tarjeta resumen -->
        <div class="card shadow border-0 mt-4">
            <div class="card-header bg-gradient bg-primary text-white">
                <h5 class="mb-0">
                    <i class="bi bi-info-circle-fill me-2"></i>
                    Resumen del Sistema
                </h5>
            </div>

            <div class="card-body">
                <p class="lead">
                    Esta aplicación web permite la gestión completa de una base de datos MySQL mediante una interfaz clara e intuitiva.
                </p>

                <hr>

                <p class="fw-bold mb-2">Funcionalidades disponibles:</p>

                <div class="row">
                    <div class="col-md-6">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <i class="bi bi-database text-primary me-2"></i>
                                <strong>Conexión & Estructura</strong><br>
                                <small class="text-muted">Gestión de bases de datos y tablas</small>
                            </li>
                            <li class="list-group-item">
                                <i class="bi bi-plus-circle text-success me-2"></i>
                                <strong>Insertar</strong><br>
                                <small class="text-muted">Añadir nuevos registros</small>
                            </li>
                        </ul>
                    </div>

                    <div class="col-md-6">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <i class="bi bi-search text-info me-2"></i>
                                <strong>Consultar</strong><br>
                                <small class="text-muted">Búsqueda y visualización de datos</small>
                            </li>
                            <li class="list-group-item">
                                <i class="bi bi-pencil-square text-warning me-2"></i>
                                <strong>Modificar</strong><br>
                                <small class="text-muted">Actualizar y eliminar registros</small>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>