<?php
require_once '../controlador/ObjetivoEstrategicoController.php';
require_once '../controlador/VariableEstrategicaController.php';

$objetivoController = new ObjetivoEstrategicoController();
$variableController = new VariableEstrategicaController();

$objetivos = $objetivoController->listarConDetalles();
$variables = $variableController->listar();

include 'header.php';
?>

<h2>Objetivos Estratégicos</h2>

<div class="actions">
    <button onclick="mostrarFormulario('form-crear-objetivo')" class="btn-primary">Nuevo Objetivo</button>
</div>

<!-- Formulario Crear Objetivo -->
<div id="form-crear-objetivo" class="form-modal" style="display: none;">
    <div class="modal-content">
        <h3>Crear Objetivo Estratégico</h3>
        <form method="POST" action="../controlador/ObjetivoEstrategicoController.php">
            <input type="hidden" name="action" value="crear">
            
            <div class="form-group">
                <label for="id_var">Variable Estratégica:</label>
                <select id="id_var" name="id_var" required>
                    <option value="">Seleccionar variable...</option>
                    <?php foreach ($variables as $variable): ?>
                    <option value="<?php echo $variable['id']; ?>">
                        <?php echo htmlspecialchars($variable['titulo']); ?>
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
                <button type="button" onclick="ocultarFormulario('form-crear-objetivo')" class="btn-secondary">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<!-- Tabla de Objetivos -->
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Variable Estratégica</th>
                <th>Descripción</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($objetivos as $objetivo): ?>
            <tr>
                <td><?php echo $objetivo['id']; ?></td>
                <td><?php echo htmlspecialchars($objetivo['titulo']); ?></td>
                <td><?php echo htmlspecialchars($objetivo['variable_estrategica']); ?></td>
                <td><?php echo htmlspecialchars(substr($objetivo['descripcion'], 0, 100)) . '...'; ?></td>
                <td class="actions">
                    <a href="editar_objetivo.php?id=<?php echo $objetivo['id']; ?>" class="btn-warning">Editar</a>
                    <a href="../controlador/ObjetivoEstrategicoController.php?action=eliminar&id=<?php echo $objetivo['id']; ?>" 
                       class="btn-danger" onclick="return confirm('¿Está seguro?')">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>