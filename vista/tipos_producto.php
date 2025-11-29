<?php
require_once '../controlador/TipoProductoController.php';

$controller = new TipoProductoController();
$tipos = $controller->listar();

include 'header.php';
?>

<h2>Tipos de Producto</h2>

<div class="actions">
    <button onclick="mostrarFormulario('form-crear-tipo')" class="btn-primary">Nuevo Tipo</button>
</div>

<!-- Formulario Crear Tipo -->
<div id="form-crear-tipo" class="form-modal" style="display: none;">
    <div class="modal-content">
        <h3>Crear Tipo de Producto</h3>
        <form method="POST" action="../controlador/TipoProductoController.php">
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
                <button type="button" onclick="ocultarFormulario('form-crear-tipo')" class="btn-secondary">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<!-- Tabla de Tipos -->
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
            <?php foreach ($tipos as $tipo): ?>
            <tr>
                <td><?php echo $tipo['id']; ?></td>
                <td><?php echo htmlspecialchars($tipo['nombre']); ?></td>
                <td><?php echo htmlspecialchars($tipo['descripcion']); ?></td>
                <td class="actions">
                    <a href="editar_tipo_producto.php?id=<?php echo $tipo['id']; ?>" class="btn-warning">Editar</a>
                    <a href="../controlador/TipoProductoController.php?action=eliminar&id=<?php echo $tipo['id']; ?>" 
                       class="btn-danger" onclick="return confirm('¿Está seguro?')">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>