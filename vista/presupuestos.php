<?php
require_once '../controlador/PresupuestoController.php';
require_once '../controlador/ProyectoController.php';

$presupuestoController = new PresupuestoController();
$proyectoController = new ProyectoController();

// Manejar acciones
$resultado = $presupuestoController->manejarAccion();
if ($resultado) {
    if (isset($resultado['success']) && $resultado['success']) {
        $mensaje = $resultado['message'];
    } elseif (isset($resultado['error'])) {
        $error = $resultado['error'];
    }
}

$presupuestos = $presupuestoController->listarConDetalles();
$proyectos = $proyectoController->listarConDetalles();

include 'header.php';
?>

<h2>💰 Gestión de Presupuestos</h2>

<?php if (isset($mensaje)): ?>
    <div class="alert alert-success">✅ <?php echo $mensaje; ?></div>
<?php endif; ?>

<?php if (isset($error)): ?>
    <div class="alert alert-error">❌ <?php echo $error; ?></div>
<?php endif; ?>

<div class="actions">
    <button onclick="mostrarFormulario('form-crear-presupuesto')" class="btn-primary">➕ Nuevo Presupuesto</button>
</div>

<!-- Formulario Crear Presupuesto -->
<div id="form-crear-presupuesto" class="form-modal" style="display: none;">
    <div class="modal-content">
        <h3>➕ Crear Presupuesto</h3>
        <form method="POST">
            <input type="hidden" name="action" value="crear">
            
            <div class="form-group">
                <label for="id_proyecto">📊 Proyecto:</label>
                <select id="id_proyecto" name="id_proyecto" required>
                    <option value="">Seleccionar proyecto...</option>
                    <?php foreach ($proyectos as $proyecto): ?>
                    <option value="<?php echo $proyecto['id']; ?>">
                        <?php echo htmlspecialchars($proyecto['codigo'] . ' - ' . $proyecto['titulo']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="monto_solicitado">💰 Monto Solicitado:</label>
                <input type="number" id="monto_solicitado" name="monto_solicitado" step="0.01" min="0" required placeholder="0.00">
            </div>
            
            <div class="form-group">
                <label for="periodo_anio">📅 Año:</label>
                <input type="number" id="periodo_anio" name="periodo_anio" value="<?php echo date('Y'); ?>" min="2020" max="2030" required>
            </div>
            
            <div class="form-group">
                <label for="observaciones">📝 Observaciones:</label>
                <textarea id="observaciones" name="observaciones" placeholder="Observaciones adicionales"></textarea>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-primary">💾 Guardar</button>
                <button type="button" onclick="ocultarFormulario('form-crear-presupuesto')" class="btn-secondary">❌ Cancelar</button>
            </div>
        </form>
    </div>
</div>

<!-- Tabla de Presupuestos -->
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>📊 Proyecto</th>
                <th>💰 Solicitado</th>
                <th>💰 Aprobado</th>
                <th>🔄 Estado</th>
                <th>📅 Año</th>
                <th>⚙️ Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($presupuestos) > 0): ?>
                <?php foreach ($presupuestos as $presupuesto): ?>
                <tr>
                    <td><?php echo htmlspecialchars($presupuesto['proyecto']); ?></td>
                    <td>$<?php echo number_format($presupuesto['monto_solicitado'], 2); ?></td>
                    <td>
                        <?php if ($presupuesto['monto_aprobado']): ?>
                            $<?php echo number_format($presupuesto['monto_aprobado'], 2); ?>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="estado-badge estado-<?php echo strtolower($presupuesto['estado']); ?>">
                            <?php echo htmlspecialchars($presupuesto['estado']); ?>
                        </span>
                    </td>
                    <td><?php echo htmlspecialchars($presupuesto['periodo_anio']); ?></td>
                    <td class="actions">
                        <a href="editar_presupuesto.php?id=<?php echo $presupuesto['id']; ?>" class="btn-warning">✏️ Editar</a>
                        <a href="presupuestos.php?action=eliminar&id=<?php echo $presupuesto['id']; ?>" 
                           class="btn-danger" onclick="return confirm('¿Está seguro de eliminar este presupuesto?')">🗑️ Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center">📭 No hay presupuestos registrados</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<style>
.estado-pendiente { background: #fff3cd; color: #856404; }
.estado-aprobado { background: #d4edda; color: #155724; }
.estado-rechazado { background: #f8d7da; color: #721c24; }
</style>

<?php include 'footer.php'; ?>