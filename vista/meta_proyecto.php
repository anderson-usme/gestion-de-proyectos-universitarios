<?php
require_once '../controlador/MetaProyectoController.php';
require_once '../controlador/MetaEstrategicaController.php';
require_once '../controlador/ProyectoController.php';

$relacionController = new MetaProyectoController();
$metaController = new MetaEstrategicaController();
$proyectoController = new ProyectoController();

$metas = $metaController->listarConDetalles();
$proyectos = $proyectoController->listarConDetalles();

// Obtener relaciones si se selecciona un proyecto
$idProyecto = $_GET['proyecto'] ?? null;
$relaciones = $idProyecto ? $relacionController->listarPorProyecto($idProyecto) : [];

include 'header.php';
?>

<h2>Alineación de Proyectos con Metas Estratégicas</h2>

<!-- Filtro por proyecto -->
<div class="card">
    <h3>Seleccionar Proyecto</h3>
    <form method="GET" class="filter-form">
        <div class="form-group">
            <label for="proyecto">Proyecto:</label>
            <select id="proyecto" name="proyecto" onchange="this.form.submit()">
                <option value="">Seleccionar proyecto...</option>
                <?php foreach ($proyectos as $proyecto): ?>
                <option value="<?php echo $proyecto['id']; ?>" 
                    <?php echo $idProyecto == $proyecto['id'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($proyecto['codigo'] . ' - ' . $proyecto['titulo']); ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
    </form>
</div>

<?php if ($idProyecto): ?>
<div class="actions">
    <button onclick="mostrarFormulario('form-asociar-meta')" class="btn-primary">Asociar Meta</button>
</div>

<!-- Formulario Asociar Meta -->
<div id="form-asociar-meta" class="form-modal" style="display: none;">
    <div class="modal-content">
        <h3>Asociar Meta Estratégica al Proyecto</h3>
        <form method="POST" action="../controlador/MetaProyectoController.php">
            <input type="hidden" name="action" value="crear">
            <input type="hidden" name="id_proyecto" value="<?php echo $idProyecto; ?>">
            
            <div class="form-group">
                <label for="id_meta">Meta Estratégica:</label>
                <select id="id_meta" name="id_meta" required>
                    <option value="">Seleccionar meta...</option>
                    <?php foreach ($metas as $meta): ?>
                    <option value="<?php echo $meta['id']; ?>">
                        <?php echo htmlspecialchars($meta['titulo'] . ' - ' . $meta['objetivo_estrategico']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-primary">Asociar</button>
                <button type="button" onclick="ocultarFormulario('form-asociar-meta')" class="btn-secondary">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<!-- Lista de Metas Asociadas -->
<div class="table-container">
    <h3>Metas Estratégicas Asociadas</h3>
    <table>
        <thead>
            <tr>
                <th>Meta</th>
                <th>Objetivo</th>
                <th>Variable</th>
                <th>Fecha Asociación</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($relaciones) > 0): ?>
                <?php foreach ($relaciones as $relacion): ?>
                <tr>
                    <td><?php echo htmlspecialchars($relacion['meta_estrategica']); ?></td>
                    <td><?php echo htmlspecialchars($relacion['objetivo']); ?></td>
                    <td><?php echo htmlspecialchars($relacion['variable']); ?></td>
                    <td><?php echo htmlspecialchars($relacion['fecha_asociacion']); ?></td>
                    <td class="actions">
                        <a href="../controlador/MetaProyectoController.php?action=eliminar&id_meta=<?php echo $relacion['id_meta']; ?>&id_proyecto=<?php echo $idProyecto; ?>" 
                           class="btn-danger" onclick="return confirm('¿Está seguro?')">Desasociar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center">No hay metas estratégicas asociadas a este proyecto.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php else: ?>
    <div class="alert alert-info">Selecciona un proyecto para ver y gestionar sus metas estratégicas asociadas.</div>
<?php endif; ?>

<?php include 'footer.php'; ?>