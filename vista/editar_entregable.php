<?php
require_once '../controlador/EntregableController.php';

$controller = new EntregableController();

// Obtener el ID del entregable a editar
$id = $_GET['id'] ?? 0;
$entregable = $controller->ver($id);

if (!$entregable) {
    header('Location: entregables.php?error=Entregable no encontrado');
    exit();
}

// Manejar actualización
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'actualizar') {
    $resultado = $controller->manejarAccion();
    if ($resultado && $resultado['success']) {
        header('Location: entregables.php?success=Entregable actualizado correctamente');
        exit();
    } else {
        $error = $resultado['error'] ?? 'Error al actualizar el entregable';
    }
}

include 'header.php';
?>

<h2>Editar Entregable</h2>

<?php if (isset($error)): ?>
    <div class="alert alert-error"><?php echo $error; ?></div>
<?php endif; ?>

<div class="card">
    <form method="POST">
        <input type="hidden" name="action" value="actualizar">
        <input type="hidden" name="id" value="<?php echo $entregable['id']; ?>">
        
        <div class="form-group">
            <label for="codigo">Código:</label>
            <input type="text" id="codigo" name="codigo" value="<?php echo htmlspecialchars($entregable['codigo']); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="titulo">Título:</label>
            <input type="text" id="titulo" name="titulo" value="<?php echo htmlspecialchars($entregable['titulo']); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="descripcion">Descripción:</label>
            <textarea id="descripcion" name="descripcion" required><?php echo htmlspecialchars($entregable['descripcion']); ?></textarea>
        </div>
        
        <div class="form-group">
            <label for="fecha_inicio">Fecha Inicio:</label>
            <input type="date" id="fecha_inicio" name="fecha_inicio" value="<?php echo $entregable['fecha_inicio']; ?>" required>
        </div>
        
        <div class="form-group">
            <label for="fecha_fin_prevista">Fecha Fin Prevista:</label>
            <input type="date" id="fecha_fin_prevista" name="fecha_fin_prevista" value="<?php echo $entregable['fecha_fin_prevista']; ?>" required>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn-primary">Actualizar Entregable</button>
            <a href="entregables.php" class="btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>