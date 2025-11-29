<?php
require_once '../controlador/ProyectoController.php';
require_once '../controlador/ProductoController.php';
require_once '../controlador/EntregableController.php';
require_once '../controlador/PresupuestoController.php';

$proyectoController = new ProyectoController();
$productoController = new ProductoController();
$entregableController = new EntregableController();
$presupuestoController = new PresupuestoController();

$proyectos = $proyectoController->listarConDetalles();
$productos = $productoController->listarConDetalles();
$entregables = $entregableController->listarConDetalles();
$presupuestos = $presupuestoController->listarConDetalles();

// Estadísticas
$totalProyectos = count($proyectos);
$proyectosActivos = count(array_filter($proyectos, function($p) { 
    return $p['estado'] === 'En ejecución'; 
}));
$proyectosFinalizados = count(array_filter($proyectos, function($p) { 
    return $p['estado'] === 'Finalizado'; 
}));

$totalProductos = count($productos);
$totalEntregables = count($entregables);

$totalPresupuesto = array_sum(array_column($presupuestos, 'monto_solicitado'));
$presupuestoAprobado = array_sum(array_column($presupuestos, 'monto_aprobado'));

include 'header.php';
?>

<div class="page-header">
    <h2><i class="fas fa-tachometer-alt"></i> Dashboard</h2>
    <p>Vista general del sistema de gestión de proyectos</p>
</div>

<!-- Estadísticas Mejoradas -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-project-diagram"></i>
        </div>
        <div class="stat-info">
            <h3>Total Proyectos</h3>
            <div class="stat-number"><?php echo $totalProyectos; ?></div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-play-circle"></i>
        </div>
        <div class="stat-info">
            <h3>En Ejecución</h3>
            <div class="stat-number"><?php echo $proyectosActivos; ?></div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="stat-info">
            <h3>Finalizados</h3>
            <div class="stat-number"><?php echo $proyectosFinalizados; ?></div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-cube"></i>
        </div>
        <div class="stat-info">
            <h3>Total Productos</h3>
            <div class="stat-number"><?php echo $totalProductos; ?></div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-tasks"></i>
        </div>
        <div class="stat-info">
            <h3>Entregables</h3>
            <div class="stat-number"><?php echo $totalEntregables; ?></div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-money-bill-wave"></i>
        </div>
        <div class="stat-info">
            <h3>Presupuesto Total</h3>
            <div class="stat-number">$<?php echo number_format($totalPresupuesto, 0); ?></div>
        </div>
    </div>
</div>

<div class="dashboard-grid">
    <!-- Proyectos por Estado -->
    <div class="chart-card">
        <div class="chart-header">
            <i class="fas fa-chart-pie"></i>
            <h3>Distribución de Proyectos</h3>
        </div>
        <div class="chart-body">
            <div class="progress-list">
                <?php
                $estados = [];
                foreach ($proyectos as $proyecto) {
                    $estado = $proyecto['estado'] ?: 'Sin estado';
                    $estados[$estado] = ($estados[$estado] ?? 0) + 1;
                }
                
                foreach ($estados as $estado => $cantidad):
                    $porcentaje = $totalProyectos > 0 ? round(($cantidad / $totalProyectos) * 100, 1) : 0;
                    $estadoClase = strtolower(str_replace(' ', '-', $estado));
                ?>
                <div class="progress-item">
                    <div class="progress-header">
                        <div class="progress-title">
                            <i class="fas fa-folder"></i>
                            <?php echo htmlspecialchars($estado); ?>
                        </div>
                        <span class="progress-badge estado-<?php echo $estadoClase; ?>">
                            <?php echo $cantidad; ?> proyectos
                        </span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill progress-<?php echo $estadoClase; ?>" style="width: <?php echo $porcentaje; ?>%"></div>
                    </div>
                    <div class="progress-info">
                        <span>Progreso</span>
                        <span><?php echo $porcentaje; ?>%</span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Proyectos Recientes -->
    <div class="chart-card">
        <div class="chart-header">
            <i class="fas fa-clock"></i>
            <h3>Proyectos Recientes</h3>
        </div>
        <div class="chart-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Proyecto</th>
                            <th>Estado</th>
                            <th>Responsable</th>
                            <th>Fecha Inicio</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $proyectosRecientes = array_slice($proyectos, 0, 5);
                        foreach ($proyectosRecientes as $proyecto): 
                        ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($proyecto['codigo']); ?></strong><br>
                                <small class="text-muted"><?php echo htmlspecialchars($proyecto['titulo']); ?></small>
                            </td>
                            <td>
                                <span class="progress-badge estado-<?php echo strtolower(str_replace(' ', '-', $proyecto['estado'])); ?>">
                                    <?php echo htmlspecialchars($proyecto['estado']); ?>
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($proyecto['responsable']); ?></td>
                            <td><?php echo htmlspecialchars($proyecto['fecha_inicio']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Acciones Rápidas -->
<div class="chart-card">
    <div class="chart-header">
        <i class="fas fa-bolt"></i>
        <h3>Acciones Rápidas</h3>
    </div>
    <div class="chart-body">
        <div class="quick-actions">
            <a href="proyectos.php?action=create" class="quick-action">
                <i class="fas fa-plus-circle"></i>
                <span>Nuevo Proyecto</span>
            </a>
            <a href="productos.php?action=create" class="quick-action">
                <i class="fas fa-cube"></i>
                <span>Nuevo Producto</span>
            </a>
            <a href="presupuestos.php?action=create" class="quick-action">
                <i class="fas fa-money-bill"></i>
                <span>Registrar Presupuesto</span>
            </a>
            <a href="entregables.php?action=create" class="quick-action">
                <i class="fas fa-tasks"></i>
                <span>Nuevo Entregable</span>
            </a>
            <a href="proyectos.php" class="quick-action">
                <i class="fas fa-list"></i>
                <span>Ver Todos los Proyectos</span>
            </a>
            <a href="reportes.php" class="quick-action">
                <i class="fas fa-chart-bar"></i>
                <span>Generar Reportes</span>
            </a>
        </div>
    </div>
</div>

<!-- Resumen de Presupuestos -->
<div class="chart-card">
    <div class="chart-header">
        <i class="fas fa-chart-line"></i>
        <h3>Resumen de Presupuestos</h3>
    </div>
    <div class="chart-body">
        <div class="progress-list">
            <div class="progress-item">
                <div class="progress-header">
                    <div class="progress-title">
                        <i class="fas fa-money-bill-wave"></i>
                        Presupuesto Total Solicitado
                    </div>
                    <span class="progress-badge estado-en-ejecucion">
                        $<?php echo number_format($totalPresupuesto, 2); ?>
                    </span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill progress-en-ejecucion" style="width: 100%"></div>
                </div>
            </div>
            
            <div class="progress-item">
                <div class="progress-header">
                    <div class="progress-title">
                        <i class="fas fa-check-circle"></i>
                        Presupuesto Aprobado
                    </div>
                    <span class="progress-badge estado-finalizado">
                        $<?php echo number_format($presupuestoAprobado, 2); ?>
                    </span>
                </div>
                <div class="progress-bar">
                    <?php 
                    $porcentajeAprobado = $totalPresupuesto > 0 ? round(($presupuestoAprobado / $totalPresupuesto) * 100, 1) : 0;
                    ?>
                    <div class="progress-fill progress-finalizado" style="width: <?php echo $porcentajeAprobado; ?>%"></div>
                </div>
                <div class="progress-info">
                    <span>Tasa de Aprobación</span>
                    <span><?php echo $porcentajeAprobado; ?>%</span>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Estilos adicionales específicos para dashboard */
.progress-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.progress-item {
    background: var(--light-color);
    padding: 1.25rem;
    border-radius: 10px;
    border-left: 4px solid var(--primary-color);
    transition: all 0.3s ease;
}

.progress-item:hover {
    background: white;
    transform: translateX(5px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

.progress-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.75rem;
}

.progress-title {
    font-weight: 600;
    color: var(--dark-color);
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.progress-badge {
    padding: 0.3rem 0.8rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
}

.progress-bar {
    height: 8px;
    background: var(--gray-light);
    border-radius: 10px;
    overflow: hidden;
    margin-bottom: 0.5rem;
}

.progress-fill {
    height: 100%;
    border-radius: 10px;
    transition: width 1s ease-in-out;
}

.progress-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.85rem;
    color: var(--gray);
}

/* Estados de color específicos */
.estado-en-ejecucion { background: var(--success-color); color: white; }
.estado-finalizado { background: var(--info-color); color: white; }
.estado-pendiente { background: var(--warning-color); color: white; }
.estado-suspendido { background: var(--danger-color); color: white; }
.estado-sin-estado { background: var(--gray); color: white; }

.progress-en-ejecucion { background: var(--success-color); }
.progress-finalizado { background: var(--info-color); }
.progress-pendiente { background: var(--warning-color); }
.progress-suspendido { background: var(--danger-color); }
</style>

<?php include 'footer.php'; ?>