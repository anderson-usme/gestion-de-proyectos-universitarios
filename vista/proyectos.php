<?php
require_once '../controlador/ProyectoController.php';

$controller = new ProyectoController();

// Manejar acciones
$resultado = $controller->manejarAccion();
if ($resultado && isset($resultado['success']) && $resultado['success']) {
    $mensaje = $resultado['message'];
} elseif ($resultado && isset($resultado['error'])) {
    $error = $resultado['error'];
}

$proyectos = $controller->listarConDetalles();

include 'header.php';
?>

<h2>Gestión de Proyectos</h2>

<?php if (isset($mensaje)): ?>
    <div class="alert alert-success"><?php echo $mensaje; ?></div>
<?php endif; ?>

<?php if (isset($error)): ?>
    <div class="alert alert-error"><?php echo $error; ?></div>
<?php endif; ?>

<div class="actions">
    <button onclick="mostrarFormulario('form-crear-proyecto')" class="btn-primary">Nuevo Proyecto</button>
</div>

<!-- Formulario Crear Proyecto -->
<div id="form-crear-proyecto" class="form-modal" style="display: none;">
    <div class="modal-content">
        <h3>Crear Nuevo Proyecto</h3>
        <form method="POST">
            <input type="hidden" name="action" value="crear">
            
            <div class="form-group">
                <label for="codigo">Código:</label>
                <input type="text" id="codigo" name="codigo" required>
            </div>
            
            <div class="form-group">
                <label for="titulo">Título:</label>
                <input type="text" id="titulo" name="titulo" required>
            </div>
            
            <div class="form-group">
                <label for="descripcion">Descripción:</label>
                <textarea id="descripcion" name="descripcion" required></textarea>
            </div>
            
            <div class="form-group">
                <label for="id_tipo_proyecto">Tipo de Proyecto:</label>
                <select id="id_tipo_proyecto" name="id_tipo_proyecto" required>
                    <option value="">Seleccionar...</option>
                    <option value="1">Estratégico</option>
                    <option value="2">Operativo</option>
                    <option value="3">Investigación</option>
                    <option value="4">Infraestructura</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="id_responsable">Responsable:</label>
                <select id="id_responsable" name="id_responsable" required>
                    <option value="">Seleccionar...</option>
                    <option value="1">Laura Gómez</option>
                    <option value="2">Carlos Ramírez</option>
                    <option value="3">Ana Torres</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="fecha_inicio">Fecha Inicio:</label>
                <input type="date" id="fecha_inicio" name="fecha_inicio" required>
            </div>
            
            <div class="form-group">
                <label for="fecha_fin_prevista">Fecha Fin Prevista:</label>
                <input type="date" id="fecha_fin_prevista" name="fecha_fin_prevista" required>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-primary">Guardar</button>
                <button type="button" onclick="ocultarFormulario('form-crear-proyecto')" class="btn-secondary">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<!-- Lista de Proyectos -->
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Título</th>
                <th>Tipo</th>
                <th>Responsable</th>
                <th>Estado</th>
                <th>Fecha Inicio</th>
                <th>Fecha Fin</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($proyectos as $proyecto): ?>
            <tr>
                <td><?php echo htmlspecialchars($proyecto['codigo']); ?></td>
                <td><?php echo htmlspecialchars($proyecto['titulo']); ?></td>
                <td><?php echo htmlspecialchars($proyecto['tipo_proyecto']); ?></td>
                <td><?php echo htmlspecialchars($proyecto['responsable']); ?></td>
                <td>
                    <span class="estado-badge estado-<?php echo strtolower(str_replace(' ', '-', $proyecto['estado'])); ?>">
                        <?php echo htmlspecialchars($proyecto['estado']); ?>
                    </span>
                </td>
                <td><?php echo htmlspecialchars($proyecto['fecha_inicio']); ?></td>
                <td><?php echo htmlspecialchars($proyecto['fecha_fin_prevista']); ?></td>
                <td class="actions">
                    <a href="editar_proyecto.php?id=<?php echo $proyecto['id']; ?>" class="btn-warning">Editar</a>
                    <a href="proyectos.php?action=eliminar&id=<?php echo $proyecto['id']; ?>" 
                       class="btn-danger" onclick="return confirm('¿Está seguro?')">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>