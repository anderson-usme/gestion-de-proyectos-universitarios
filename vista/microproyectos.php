<?php
require_once '../controlador/ProyectoController.php';

$controller = new ProyectoController();

// Obtener proyectos padre para filtrar
$proyectosPadre = array_filter($controller->listarConDetalles(), function($proyecto) {
    return $proyecto['id_proyecto_padre'] === null;
});

// Filtrar microproyectos si se especifica un proyecto padre
$idProyectoPadre = $_GET['proyecto_padre'] ?? null;
$microproyectos = $idProyectoPadre ? $controller->listarMicroproyectos($idProyectoPadre) : [];

include 'header.php';
?>

<h2>Gestión de Microproyectos</h2>

<!-- Filtro por proyecto padre -->
<div class="card">
    <h3>Filtrar por Proyecto Padre</h3>
    <form method="GET" class="filter-form">
        <div class="form-group">
            <label for="proyecto_padre">Proyecto Padre:</label>
            <select id="proyecto_padre" name="proyecto_padre" onchange="this.form.submit()">
                <option value="">Todos los proyectos</option>
                <?php foreach ($proyectosPadre as $proyecto): ?>
                <option value="<?php echo $proyecto['id']; ?>" 
                    <?php echo $idProyectoPadre == $proyecto['id'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($proyecto['codigo'] . ' - ' . $proyecto['titulo']); ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
    </form>
</div>

<div class="actions">
    <button onclick="mostrarFormulario('form-crear-microproyecto')" class="btn-primary">Nuevo Microproyecto</button>
</div>

<!-- Formulario Crear Microproyecto -->
<div id="form-crear-microproyecto" class="form-modal" style="display: none;">
    <div class="modal-content">
        <h3>Crear Microproyecto</h3>
        <form method="POST" action="proyectos.php">
            <input type="hidden" name="action" value="crear">
            
            <div class="form-group">
                <label for="id_proyecto_padre">Proyecto Padre:</label>
                <select id="id_proyecto_padre" name="id_proyecto_padre" required>
                    <option value="">Seleccionar proyecto padre...</option>
                    <?php foreach ($proyectosPadre as $proyecto): ?>
                    <option value="<?php echo $proyecto['id']; ?>">
                        <?php echo htmlspecialchars($proyecto['codigo'] . ' - ' . $proyecto['titulo']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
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
                <button type="button" onclick="ocultarFormulario('form-crear-microproyecto')" class="btn-secondary">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<!-- Lista de Microproyectos -->
<?php if ($idProyectoPadre && count($microproyectos) > 0): ?>
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Título</th>
                <th>Responsable</th>
                <th>Estado</th>
                <th>Fecha Inicio</th>
                <th>Fecha Fin</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($microproyectos as $microproyecto): ?>
            <tr>
                <td><?php echo htmlspecialchars($microproyecto['codigo']); ?></td>
                <td><?php echo htmlspecialchars($microproyecto['titulo']); ?></td>
                <td><?php echo htmlspecialchars($microproyecto['responsable']); ?></td>
                <td>
                    <span class="estado-badge estado-<?php echo strtolower(str_replace(' ', '-', $microproyecto['estado'])); ?>">
                        <?php echo htmlspecialchars($microproyecto['estado']); ?>
                    </span>
                </td>
                <td><?php echo htmlspecialchars($microproyecto['fecha_inicio']); ?></td>
                <td><?php echo htmlspecialchars($microproyecto['fecha_fin_prevista']); ?></td>
                <td class="actions">
                    <a href="editar_proyecto.php?id=<?php echo $microproyecto['id']; ?>" class="btn-warning">Editar</a>
                    <a href="proyectos.php?action=eliminar&id=<?php echo $microproyecto['id']; ?>" 
                       class="btn-danger" onclick="return confirm('¿Está seguro?')">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php elseif ($idProyectoPadre): ?>
    <div class="alert alert-info">No hay microproyectos para este proyecto.</div>
<?php else: ?>
    <div class="alert alert-info">Selecciona un proyecto padre para ver sus microproyectos.</div>
<?php endif; ?>

<?php include 'footer.php'; ?>