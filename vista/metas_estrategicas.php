<?php
require_once '../controlador/MetaEstrategicaController.php';
require_once '../controlador/ObjetivoEstrategicoController.php';

$metaController = new MetaEstrategicaController();
$objetivoController = new ObjetivoEstrategicoController();

$metas = $metaController->listarConDetalles();
$objetivos = $objetivoController->listarConDetalles();

include 'header.php';
?>

<h2>Metas Estratégicas</h2>

<div class="actions">
    <button onclick="mostrarFormulario('form-crear-meta')" class="btn-primary">Nueva Meta</button>
</div>

<!-- Formulario Crear Meta -->
<div id="form-crear-meta" class="form-modal" style="display: none;">
    <div class="modal-content">
        <h3>Crear Meta Estratégica</h3>
        <form method="POST" action="../controlador/MetaEstrategicaController.php">
            <input type="hidden" name="action" value="crear">
            
            <div class="form-group">
                <label for="id_obj">Objetivo Estratégico:</label>
                <select id="id_obj" name="id_obj" required>
                    <option value="">Seleccionar objetivo...</option>
                    <?php foreach ($objetivos as $objetivo): ?>
                    <option value="<?php echo $objetivo['id']; ?>">
                        <?php echo htmlspecialchars($objetivo['titulo']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="titulo">Título:</label>
                <input type="text" id="titulo" name="titulo" required>
            </div>
            
            <div class="form-group">
                <label for="descripcion">Descripción:</label>
                <textarea id="descripcion" name="descripcion" required></textarea>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-primary">Guardar</button>
                <button type="button" onclick="ocultarFormulario('form-crear-meta')" class="btn-secondary">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<!-- Tabla de Metas -->
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Objetivo Estratégico</th>
                <th>Variable</th>
                <th>Descripción</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($metas as $meta): ?>
            <tr>
                <td><?php echo $meta['id']; ?></td>
                <td><?php echo htmlspecialchars($meta['titulo']); ?></td>
                <td><?php echo htmlspecialchars($meta['objetivo_estrategico']); ?></td>
                <td><?php echo htmlspecialchars($meta['variable_estrategica']); ?></td>
                <td><?php echo htmlspecialchars(substr($meta['descripcion'], 0, 100)) . '...'; ?></td>
                <td class="actions">
                    <a href="editar_meta.php?id=<?php echo $meta['id']; ?>" class="btn-warning">Editar</a>
                    <a href="../controlador/MetaEstrategicaController.php?action=eliminar&id=<?php echo $meta['id']; ?>" 
                       class="btn-danger" onclick="return confirm('¿Está seguro?')">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>