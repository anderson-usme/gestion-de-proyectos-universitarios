<?php
require_once '../controlador/ResponsableEntregableController.php';
require_once '../controlador/ResponsableController.php';
require_once '../controlador/EntregableController.php';

$relacionController = new ResponsableEntregableController();
$responsableController = new ResponsableController();
$entregableController = new EntregableController();

$responsables = $responsableController->listarConDetalles();
$entregables = $entregableController->listarConDetalles();

// Obtener relaciones si se selecciona un responsable
$idResponsable = $_GET['responsable'] ?? null;
$relaciones = $idResponsable ? $relacionController->listarPorResponsable($idResponsable) : [];

include 'header.php';
?>

<h2>Asignación de Responsables a Entregables</h2>

<!-- Filtro por responsable -->
<div class="card">
    <h3>Seleccionar Responsable</h3>
    <form method="GET" class="filter-form">
        <div class="form-group">
            <label for="responsable">Responsable:</label>
            <select id="responsable" name="responsable" onchange="this.form.submit()">
                <option value="">Seleccionar responsable...</option>
                <?php foreach ($responsables as $responsable): ?>
                <option value="<?php echo $responsable['id']; ?>" 
                    <?php echo $idResponsable == $responsable['id'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($responsable['nombre'] . ' - ' . $responsable['tipo_responsable']); ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
    </form>
</div>

<?php if ($idResponsable): ?>
<div class="actions">
    <button onclick="mostrarFormulario('form-asignar-entregable')" class="btn-primary">Asignar Entregable</button>
</div>

<!-- Formulario Asignar Entregable -->
<div id="form-asignar-entregable" class="form-modal" style="display: none;">
    <div class="modal-content">
        <h3>Asignar Entregable al Responsable</h3>
        <form method="POST" action="../controlador/ResponsableEntregableController.php">
            <input type="hidden" name="action" value="crear">
            <input type="hidden" name="id_responsable" value="<?php echo $idResponsable; ?>">
            
            <div class="form-group">
                <label for="id_entregable">Entregable:</label>
                <select id="id_entregable" name="id_entregable" required>
                    <option value="">Seleccionar entregable...</option>
                    <?php foreach ($entregables as $entregable): ?>
                    <option value="<?php echo $entregable['id']; ?>">
                        <?php echo htmlspecialchars($entregable['codigo'] . ' - ' . $entregable['titulo']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-primary">Asignar</button>
                <button type="button" onclick="ocultarFormulario('form-asignar-entregable')" class="btn-secondary">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<!-- Lista de Entregables Asignados -->
<div class="table-container">
    <h3>Entregables Asignados</h3>
    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Entregable</th>
                <th>Producto</th>
                <th>Fecha Asignación</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($relaciones) > 0): ?>
                <?php foreach ($relaciones as $relacion): ?>
                <tr>
                    <td><?php echo htmlspecialchars($relacion['codigo']); ?></td>
                    <td><?php echo htmlspecialchars($relacion['entregable']); ?></td>
                    <td><?php echo htmlspecialchars($relacion['producto']); ?></td>
                    <td><?php echo htmlspecialchars($relacion['fecha_asociacion']); ?></td>
                    <td class="actions">
                        <a href="../controlador/ResponsableEntregableController.php?action=eliminar&id_responsable=<?php echo $idResponsable; ?>&id_entregable=<?php echo $relacion['id_entregable']; ?>" 
                           class="btn-danger" onclick="return confirm('¿Está seguro?')">Desasignar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center">No hay entregables asignados a este responsable.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php else: ?>
    <div class="alert alert-info">Selecciona un responsable para ver y gestionar sus entregables asignados.</div>
<?php endif; ?>

<?php include 'footer.php'; ?>