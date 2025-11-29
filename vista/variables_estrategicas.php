<?php
require_once '../controlador/VariableEstrategicaController.php';

$controller = new VariableEstrategicaController();
$variables = $controller->listar();

include 'header.php';
?>

<h2>Variables Estratégicas</h2>

<div class="actions">
    <button onclick="mostrarFormulario('form-crear-variable')" class="btn-primary">Nueva Variable</button>
</div>

<!-- Formulario Crear Variable -->
<div id="form-crear-variable" class="form-modal" style="display: none;">
    <div class="modal-content">
        <h3>Crear Variable Estratégica</h3>
        <form method="POST" action="../controlador/VariableEstrategicaController.php">
            <input type="hidden" name="action" value="crear">
            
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
                <button type="button" onclick="ocultarFormulario('form-crear-variable')" class="btn-secondary">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<!-- Tabla de Variables -->
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Descripción</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($variables as $variable): ?>
            <tr>
                <td><?php echo $variable['id']; ?></td>
                <td><?php echo htmlspecialchars($variable['titulo']); ?></td>
                <td><?php echo htmlspecialchars($variable['descripcion']); ?></td>
                <td class="actions">
                    <a href="editar_variable.php?id=<?php echo $variable['id']; ?>" class="btn-warning">Editar</a>
                    <a href="../controlador/VariableEstrategicaController.php?action=eliminar&id=<?php echo $variable['id']; ?>" 
                       class="btn-danger" onclick="return confirm('¿Está seguro?')">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>