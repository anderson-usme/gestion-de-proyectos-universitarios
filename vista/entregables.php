<?php
require_once '../controlador/EntregableController.php';

$controller = new EntregableController();

// Manejar acciones
$resultado = $controller->manejarAccion();
if ($resultado) {
    if (isset($resultado['success']) && $resultado['success']) {
        $mensaje = $resultado['message'];
    } elseif (isset($resultado['error'])) {
        $error = $resultado['error'];
    }
}

$entregables = $controller->listarConDetalles();

include 'header.php';
?>

<h2>📋 Gestión de Entregables</h2>

<?php if (isset($mensaje)): ?>
    <div class="alert alert-success">✅ <?php echo $mensaje; ?></div>
<?php endif; ?>

<?php if (isset($error)): ?>
    <div class="alert alert-error">❌ <?php echo $error; ?></div>
<?php endif; ?>

<div class="actions">
    <button onclick="mostrarFormulario('form-crear-entregable')" class="btn-primary">➕ Nuevo Entregable</button>
</div>

<!-- Formulario Crear Entregable -->
<div id="form-crear-entregable" class="form-modal" style="display: none;">
    <div class="modal-content">
        <h3>➕ Crear Entregable</h3>
        <form method="POST">
            <input type="hidden" name="action" value="crear">
            
            <div class="form-group">
                <label for="codigo">🔤 Código:</label>
                <input type="text" id="codigo" name="codigo" required placeholder="Ej: E-001">
            </div>
            
            <div class="form-group">
                <label for="titulo">📝 Título:</label>
                <input type="text" id="titulo" name="titulo" required placeholder="Nombre del entregable">
            </div>
            
            <div class="form-group">
                <label for="descripcion">📄 Descripción:</label>
                <textarea id="descripcion" name="descripcion" required placeholder="Descripción detallada del entregable"></textarea>
            </div>
            
            <div class="form-group">
                <label for="fecha_inicio">📅 Fecha Inicio:</label>
                <input type="date" id="fecha_inicio" name="fecha_inicio" required>
            </div>
            
            <div class="form-group">
                <label for="fecha_fin_prevista">📅 Fecha Fin Prevista:</label>
                <input type="date" id="fecha_fin_prevista" name="fecha_fin_prevista" required>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-primary">💾 Guardar</button>
                <button type="button" onclick="ocultarFormulario('form-crear-entregable')" class="btn-secondary">❌ Cancelar</button>
            </div>
        </form>
    </div>
</div>

<!-- Tabla de Entregables -->
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>🔤 Código</th>
                <th>📝 Título</th>
                <th>📦 Producto</th>
                <th>👤 Responsable</th>
                <th>📅 Fecha Fin</th>
                <th>⚙️ Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($entregables) > 0): ?>
                <?php foreach ($entregables as $entregable): ?>
                <tr>
                    <td><?php echo htmlspecialchars($entregable['codigo']); ?></td>
                    <td><?php echo htmlspecialchars($entregable['titulo']); ?></td>
                    <td><?php echo htmlspecialchars($entregable['producto'] ?? 'Sin producto'); ?></td>
                    <td><?php echo htmlspecialchars($entregable['responsable'] ?? 'Sin responsable'); ?></td>
                    <td><?php echo htmlspecialchars($entregable['fecha_fin_prevista']); ?></td>
                    <td class="actions">
                        <a href="editar_entregable.php?id=<?php echo $entregable['id']; ?>" class="btn-warning">✏️ Editar</a>
                        <a href="entregables.php?action=eliminar&id=<?php echo $entregable['id']; ?>" 
                           class="btn-danger" onclick="return confirm('¿Está seguro de eliminar este entregable?')">🗑️ Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center">📭 No hay entregables registrados</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>