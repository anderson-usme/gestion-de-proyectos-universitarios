<?php
require_once '../controlador/ProductoController.php';

$controller = new ProductoController();

// Manejar acciones
$resultado = $controller->manejarAccion();
if ($resultado) {
    if (isset($resultado['success']) && $resultado['success']) {
        $mensaje = $resultado['message'];
    } elseif (isset($resultado['error'])) {
        $error = $resultado['error'];
    }
}

$productos = $controller->listarConDetalles();

include 'header.php';
?>

<h2>📦 Gestión de Productos</h2>

<?php if (isset($mensaje)): ?>
    <div class="alert alert-success">✅ <?php echo $mensaje; ?></div>
<?php endif; ?>

<?php if (isset($error)): ?>
    <div class="alert alert-error">❌ <?php echo $error; ?></div>
<?php endif; ?>

<div class="actions">
    <button onclick="mostrarFormulario('form-crear-producto')" class="btn-primary">➕ Nuevo Producto</button>
</div>

<!-- Formulario Crear Producto -->
<div id="form-crear-producto" class="form-modal" style="display: none;">
    <div class="modal-content">
        <h3>➕ Crear Producto</h3>
        <form method="POST">
            <input type="hidden" name="action" value="crear">
            
            <div class="form-group">
                <label for="codigo">🔤 Código:</label>
                <input type="text" id="codigo" name="codigo" required placeholder="Ej: P-001">
            </div>
            
            <div class="form-group">
                <label for="titulo">📝 Título:</label>
                <input type="text" id="titulo" name="titulo" required placeholder="Nombre del producto">
            </div>
            
            <div class="form-group">
                <label for="descripcion">📄 Descripción:</label>
                <textarea id="descripcion" name="descripcion" required placeholder="Descripción detallada del producto"></textarea>
            </div>
            
            <div class="form-group">
                <label for="id_tipo_producto">📑 Tipo de Producto:</label>
                <select id="id_tipo_producto" name="id_tipo_producto" required>
                    <option value="">Seleccionar tipo...</option>
                    <option value="1">💻 Software</option>
                    <option value="2">🖥️ Hardware</option>
                    <option value="3">🔧 Servicio</option>
                    <option value="4">📄 Documento</option>
                </select>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-primary">💾 Guardar</button>
                <button type="button" onclick="ocultarFormulario('form-crear-producto')" class="btn-secondary">❌ Cancelar</button>
            </div>
        </form>
    </div>
</div>

<!-- Tabla de Productos -->
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>🔤 Código</th>
                <th>📝 Título</th>
                <th>📑 Tipo</th>
                <th>📄 Descripción</th>
                <th>⚙️ Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($productos) > 0): ?>
                <?php foreach ($productos as $producto): ?>
                <tr>
                    <td><?php echo htmlspecialchars($producto['codigo']); ?></td>
                    <td><?php echo htmlspecialchars($producto['titulo']); ?></td>
                    <td><?php echo htmlspecialchars($producto['tipo_producto']); ?></td>
                    <td><?php echo htmlspecialchars(substr($producto['descripcion'], 0, 100)) . '...'; ?></td>
                    <td class="actions">
                        <a href="editar_producto.php?id=<?php echo $producto['id']; ?>" class="btn-warning">✏️ Editar</a>
                        <a href="productos.php?action=eliminar&id=<?php echo $producto['id']; ?>" 
                           class="btn-danger" onclick="return confirm('¿Está seguro de eliminar este producto?')">🗑️ Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center">📭 No hay productos registrados</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>