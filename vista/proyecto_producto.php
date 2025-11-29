<?php
require_once '../controlador/ProyectoProductoController.php';
require_once '../controlador/ProyectoController.php';
require_once '../controlador/ProductoController.php';

$relacionController = new ProyectoProductoController();
$proyectoController = new ProyectoController();
$productoController = new ProductoController();

$proyectos = $proyectoController->listarConDetalles();
$productos = $productoController->listarConDetalles();

// Obtener relaciones si se selecciona un proyecto
$idProyecto = $_GET['proyecto'] ?? null;
$relaciones = $idProyecto ? $relacionController->listarPorProyecto($idProyecto) : [];

include 'header.php';
?>

<h2>Asociación de Proyectos con Productos</h2>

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
    <button onclick="mostrarFormulario('form-asociar-producto')" class="btn-primary">Asociar Producto</button>
</div>

<!-- Formulario Asociar Producto -->
<div id="form-asociar-producto" class="form-modal" style="display: none;">
    <div class="modal-content">
        <h3>Asociar Producto al Proyecto</h3>
        <form method="POST" action="../controlador/ProyectoProductoController.php">
            <input type="hidden" name="action" value="crear">
            <input type="hidden" name="id_proyecto" value="<?php echo $idProyecto; ?>">
            
            <div class="form-group">
                <label for="id_producto">Producto:</label>
                <select id="id_producto" name="id_producto" required>
                    <option value="">Seleccionar producto...</option>
                    <?php foreach ($productos as $producto): ?>
                    <option value="<?php echo $producto['id']; ?>">
                        <?php echo htmlspecialchars($producto['codigo'] . ' - ' . $producto['titulo']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-primary">Asociar</button>
                <button type="button" onclick="ocultarFormulario('form-asociar-producto')" class="btn-secondary">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<!-- Lista de Productos Asociados -->
<div class="table-container">
    <h3>Productos Asociados</h3>
    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Producto</th>
                <th>Tipo</th>
                <th>Fecha Asociación</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($relaciones) > 0): ?>
                <?php foreach ($relaciones as $relacion): ?>
                <tr>
                    <td><?php echo htmlspecialchars($relacion['codigo']); ?></td>
                    <td><?php echo htmlspecialchars($relacion['producto']); ?></td>
                    <td><?php echo htmlspecialchars($relacion['tipo_producto']); ?></td>
                    <td><?php echo htmlspecialchars($relacion['fecha_asociacion']); ?></td>
                    <td class="actions">
                        <a href="../controlador/ProyectoProductoController.php?action=eliminar&id_proyecto=<?php echo $idProyecto; ?>&id_producto=<?php echo $relacion['id_producto']; ?>" 
                           class="btn-danger" onclick="return confirm('¿Está seguro?')">Desasociar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center">No hay productos asociados a este proyecto.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php else: ?>
    <div class="alert alert-info">Selecciona un proyecto para ver y gestionar sus productos asociados.</div>
<?php endif; ?>

<?php include 'footer.php'; ?>