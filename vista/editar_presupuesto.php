<?php
require_once '../controlador/PresupuestoController.php';
require_once '../controlador/ProyectoController.php';

$presupuestoController = new PresupuestoController();
$proyectoController = new ProyectoController();

// Obtener el ID del presupuesto a editar
$id = $_GET['id'] ?? 0;
$presupuesto = $presupuestoController->ver($id);
$proyectos = $proyectoController->listarConDetalles();

if (!$presupuesto) {
    header('Location: presupuestos.php?error=Presupuesto no encontrado');
    exit();
}

// Manejar actualización
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'actualizar') {
    $resultado = $presupuestoController->manejarAccion();
    if ($resultado && $resultado['success']) {
        header('Location: presupuestos.php?success=Presupuesto actualizado correctamente');
        exit();
    } else {
        $error = $resultado['error'] ?? 'Error al actualizar el presupuesto';
    }
}

include 'header.php';
?>

<h2>Editar Presupuesto</h2>

<?php if (isset($error)): ?>
    <div class="alert alert-error"><?php echo $error; ?></div>
<?php endif; ?>

<div class="card">
    <form method="POST">
        <input type="hidden" name="action" value="actualizar">
        <input type="hidden" name="id" value="<?php echo $presupuesto['id']; ?>">
        
        <div class="form-group">
            <label for="id_proyecto">Proyecto:</label>
            <select id="id_proyecto" name="id_proyecto" required disabled>
                <option value="">Seleccionar proyecto...</option>
                <?php foreach ($proyectos as $proyecto): ?>
                <option value="<?php echo $proyecto['id']; ?>" 
                    <?php echo $presupuesto['id_proyecto'] == $proyecto['id'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($proyecto['codigo'] . ' - ' . $proyecto['titulo']); ?>
                </option>
                <?php endforeach; ?>
            </select>
            <small>El proyecto no puede ser modificado una vez creado el presupuesto</small>
        </div>
        
        <div class="form-group">
            <label for="monto_solicitado">Monto Solicitado:</label>
            <input type="number" id="monto_solicitado" name="monto_solicitado" step="0.01" min="0" 
                   value="<?php echo $presupuesto['monto_solicitado']; ?>" required>
        </div>
        
        <div class="form-group">
            <label for="monto_aprobado">Monto Aprobado:</label>
            <input type="number" id="monto_aprobado" name="monto_aprobado" step="0.01" min="0"
                   value="<?php echo $presupuesto['monto_aprobado'] ?? ''; ?>">
        </div>
        
        <div class="form-group">
            <label for="estado">Estado:</label>
            <select id="estado" name="estado" required>
                <option value="Pendiente" <?php echo $presupuesto['estado'] == 'Pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                <option value="Aprobado" <?php echo $presupuesto['estado'] == 'Aprobado' ? 'selected' : ''; ?>>Aprobado</option>
                <option value="Rechazado" <?php echo $presupuesto['estado'] == 'Rechazado' ? 'selected' : ''; ?>>Rechazado</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="periodo_anio">Año:</label>
            <input type="number" id="periodo_anio" name="periodo_anio" value="<?php echo $presupuesto['periodo_anio']; ?>" min="2020" max="2030" required>
        </div>
        
        <div class="form-group">
            <label for="observaciones">Observaciones:</label>
            <textarea id="observaciones" name="observaciones"><?php echo htmlspecialchars($presupuesto['observaciones'] ?? ''); ?></textarea>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn-primary">Actualizar Presupuesto</button>
            <a href="presupuestos.php" class="btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>