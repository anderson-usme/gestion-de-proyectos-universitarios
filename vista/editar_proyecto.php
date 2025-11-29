<?php
require_once '../controlador/ProyectoController.php';

$controller = new ProyectoController();

// Obtener el ID del proyecto a editar
$id = $_GET['id'] ?? 0;
$proyecto = $controller->ver($id);

if (!$proyecto) {
    header('Location: proyectos.php?error=Proyecto no encontrado');
    exit();
}

// Manejar actualización
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'actualizar') {
    $resultado = $controller->manejarAccion();
    if ($resultado && $resultado['success']) {
        header('Location: proyectos.php?success=Proyecto actualizado correctamente');
        exit();
    } else {
        $error = $resultado['error'] ?? 'Error al actualizar el proyecto';
    }
}

include 'header.php';
?>

<h2>Editar Proyecto</h2>

<?php if (isset($error)): ?>
    <div class="alert alert-error"><?php echo $error; ?></div>
<?php endif; ?>

<div class="card">
    <form method="POST">
        <input type="hidden" name="action" value="actualizar">
        <input type="hidden" name="id" value="<?php echo $proyecto['id']; ?>">
        
        <div class="form-group">
            <label for="codigo">Código:</label>
            <input type="text" id="codigo" name="codigo" value="<?php echo htmlspecialchars($proyecto['codigo']); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="titulo">Título:</label>
            <input type="text" id="titulo" name="titulo" value="<?php echo htmlspecialchars($proyecto['titulo']); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="descripcion">Descripción:</label>
            <textarea id="descripcion" name="descripcion" required><?php echo htmlspecialchars($proyecto['descripcion']); ?></textarea>
        </div>
        
        <div class="form-group">
            <label for="id_tipo_proyecto">Tipo de Proyecto:</label>
            <select id="id_tipo_proyecto" name="id_tipo_proyecto" required>
                <option value="1" <?php echo $proyecto['id_tipo_proyecto'] == 1 ? 'selected' : ''; ?>>Estratégico</option>
                <option value="2" <?php echo $proyecto['id_tipo_proyecto'] == 2 ? 'selected' : ''; ?>>Operativo</option>
                <option value="3" <?php echo $proyecto['id_tipo_proyecto'] == 3 ? 'selected' : ''; ?>>Investigación</option>
                <option value="4" <?php echo $proyecto['id_tipo_proyecto'] == 4 ? 'selected' : ''; ?>>Infraestructura</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="id_responsable">Responsable:</label>
            <select id="id_responsable" name="id_responsable" required>
                <option value="1" <?php echo $proyecto['id_responsable'] == 1 ? 'selected' : ''; ?>>Laura Gómez</option>
                <option value="2" <?php echo $proyecto['id_responsable'] == 2 ? 'selected' : ''; ?>>Carlos Ramírez</option>
                <option value="3" <?php echo $proyecto['id_responsable'] == 3 ? 'selected' : ''; ?>>Ana Torres</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="fecha_inicio">Fecha Inicio:</label>
            <input type="date" id="fecha_inicio" name="fecha_inicio" value="<?php echo $proyecto['fecha_inicio']; ?>" required>
        </div>
        
        <div class="form-group">
            <label for="fecha_fin_prevista">Fecha Fin Prevista:</label>
            <input type="date" id="fecha_fin_prevista" name="fecha_fin_prevista" value="<?php echo $proyecto['fecha_fin_prevista']; ?>" required>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn-primary">Actualizar Proyecto</button>
            <a href="proyectos.php" class="btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>