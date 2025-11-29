<?php
require_once '../controlador/ProductoController.php';

$controller = new ProductoController();

// Obtener el ID del producto a editar
$id = $_GET['id'] ?? 0;
$producto = $controller->ver($id);

if (!$producto) {
    header('Location: productos.php?error=Producto no encontrado');
    exit();
}

// Manejar actualización
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'actualizar') {
    $resultado = $controller->manejarAccion();
    if ($resultado && $resultado['success']) {
        header('Location: productos.php?success=Producto actualizado correctamente');
        exit();
    } else {
        $error = $resultado['error'] ?? 'Error al actualizar el producto';
    }
}

include 'header.php';
?>

<h2>Editar Producto</h2>

<?php if (isset($error)): ?>
    <div class="alert alert-error"><?php echo $error; ?></div>
<?php endif; ?>

<div class="card">
    <form method="POST">
        <input type="hidden" name="action" value="actualizar">
        <input type="hidden" name="id" value="<?php echo $producto['id']; ?>">
        
        <div class="form-group">
            <label for="codigo">Código:</label>
            <input type="text" id="codigo" name="codigo" value="<?php echo htmlspecialchars($producto['codigo']); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="titulo">Título:</label>
            <input type="text" id="titulo" name="titulo" value="<?php echo htmlspecialchars($producto['titulo']); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="descripcion">Descripción:</label>
            <textarea id="descripcion" name="descripcion" required><?php echo htmlspecialchars($producto['descripcion']); ?></textarea>
        </div>
        
        <div class="form-group">
            <label for="id_tipo_producto">Tipo de Producto:</label>
            <select id="id_tipo_producto" name="id_tipo_producto" required>
                <option value="1" <?php echo $producto['id_tipo_producto'] == 1 ? 'selected' : ''; ?>>Software</option>
                <option value="2" <?php echo $producto['id_tipo_producto'] == 2 ? 'selected' : ''; ?>>Hardware</option>
                <option value="3" <?php echo $producto['id_tipo_producto'] == 3 ? 'selected' : ''; ?>>Servicio</option>
                <option value="4" <?php echo $producto['id_tipo_producto'] == 4 ? 'selected' : ''; ?>>Documento</option>
            </select>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn-primary">Actualizar Producto</button>
            <a href="productos.php" class="btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>