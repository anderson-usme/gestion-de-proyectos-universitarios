<?php
require_once '../controlador/EstadoController.php';

$controller = new EstadoController();
$estados = $controller->listar();

include 'header.php';
?>

<h2>Estados del Sistema</h2>

<div class="actions">
    <button onclick="mostrarFormulario('form-crear-estado')" class="btn-primary">Nuevo Estado</button>
</div>

<!-- Formulario Crear Estado -->
<div id="form-crear-estado" class="form-modal" style="display: none;">
    <div class="modal-content">
        <h3>Crear Estado</h3>
        <form method="POST" action="../controlador/EstadoController.php">
            <input type="hidden" name="action" value="crear">
            
            <div class="form-group">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" required>
            </div>
            
            <div class="form-group">
                <label for="descripcion">Descripción:</label>
                <textarea id="descripcion" name="descripcion" required></textarea>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-primary">Guardar</button>
                <button type="button" onclick="ocultarFormulario('form-crear-estado')" class="btn-secondary">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<!-- Tabla de Estados -->
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($estados as $estado): ?>
            <tr>
                <td><?php echo $estado['id']; ?></td>
                <td><?php echo htmlspecialchars($estado['nombre']); ?></td>
                <td><?php echo htmlspecialchars($estado['descripcion']); ?></td>
                <td class="actions">
                    <a href="editar_estado.php?id=<?php echo $estado['id']; ?>" class="btn-warning">Editar</a>
                    <a href="../controlador/EstadoController.php?action=eliminar&id=<?php echo $estado['id']; ?>" 
                       class="btn-danger" onclick="return confirm('¿Está seguro?')">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>