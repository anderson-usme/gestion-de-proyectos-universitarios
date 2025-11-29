<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestión de Proyectos Universitarios</title>
    <link rel="stylesheet" href="css/estilos.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <h1><i class="fas fa-project-diagram"></i> Sistema Proyectos</h1>
                <nav>
                    <ul>
                        <li><a href="dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a></li>
                        
                        <li class="dropdown">
                            <a href="#"><i class="fas fa-project-diagram"></i> Proyectos ▾</a>
                            <ul class="dropdown-menu">
                                <li><a href="proyectos.php"><i class="fas fa-list"></i> Todos los Proyectos</a></li>
                                <li><a href="microproyectos.php"><i class="fas fa-sitemap"></i> Microproyectos</a></li>
                            </ul>
                        </li>
                        
                        <li class="dropdown">
                            <a href="#"><i class="fas fa-cube"></i> Productos ▾</a>
                            <ul class="dropdown-menu">
                                <li><a href="productos.php"><i class="fas fa-boxes"></i> Gestión de Productos</a></li>
                                <li><a href="entregables.php"><i class="fas fa-tasks"></i> Entregables</a></li>
                                <li><a href="proyecto_producto.php"><i class="fas fa-link"></i> Asociaciones</a></li>
                            </ul>
                        </li>
                        
                        <li><a href="presupuestos.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'presupuestos.php' ? 'active' : ''; ?>">
                            <i class="fas fa-money-bill-wave"></i> Presupuestos
                        </a></li>

                        <li class="dropdown">
                            <a href="#"><i class="fas fa-ellipsis-h"></i> Más ▾</a>
                            <ul class="dropdown-menu">
                                <li><a href="usuarios.php"><i class="fas fa-user"></i> Usuarios</a></li>
                                <li><a href="responsables.php"><i class="fas fa-user-tie"></i> Responsables</a></li>
                                <li><a href="tipo_responsable.php"><i class="fas fa-tags"></i> Tipos de Responsable</a></li>
                                <li><a href="responsable_entregable.php"><i class="fas fa-user-check"></i> Asignaciones</a></li>
                                <li><a href="variables_estrategicas.php"><i class="fas fa-chart-line"></i> Variables</a></li>
                                <li><a href="objetivos_estrategicos.php"><i class="fas fa-bullseye"></i> Objetivos</a></li>
                                <li><a href="metas_estrategicas.php"><i class="fas fa-flag"></i> Metas</a></li>
                                <li><a href="meta_proyecto.php"><i class="fas fa-project-diagram"></i> Alineación</a></li>
                                <li><a href="estados.php"><i class="fas fa-toggle-on"></i> Estados</a></li>
                                <li><a href="tipos_proyecto.php"><i class="fas fa-folder"></i> Tipos de Proyecto</a></li>
                                <li><a href="tipos_producto.php"><i class="fas fa-cubes"></i> Tipos de Producto</a></li>
                            </ul>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>
    <main class="container">