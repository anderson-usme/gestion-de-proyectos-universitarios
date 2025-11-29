<?php
require_once '../controlador/TipoResponsableController.php';

$controller = new TipoResponsableController();
$tipos = $controller->listar();

include 'header.php';
?>

<div class="page-header">
    <h2><i class="fas fa-tags"></i> Tipos de Responsable</h2>
    <p>Administra los tipos de responsables del sistema</p>
</div>

<div class="card">
    <div class="card-header">
        <h3>Lista de Tipos de Responsable</h3>
        <button onclick="mostrarFormulario('form-crear-tipo')" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nuevo Tipo
        </button>
    </div>
    
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Descripción</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($tipos) > 0): ?>
                        <?php foreach ($tipos as $tipo): ?>
                        <tr>
                            <td><?php echo $tipo['id']; ?></td>
                            <td><?php echo htmlspecialchars($tipo['titulo']); ?></td>
                            <td><?php echo htmlspecialchars($tipo['descripcion']); ?></td>
                            <td class="actions">
                                <a href="editar_tipo_responsable.php?id=<?php echo $tipo['id']; ?>" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> Editar
                                </a>
                                <a href="../controlador/TipoResponsableController.php?action=eliminar&id=<?php echo $tipo['id']; ?>" 
                                   class="btn btn-danger btn-sm" 
                                   onclick="return confirm('¿Está seguro de eliminar este tipo?')">
                                    <i class="fas fa-trash"></i> Eliminar
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted">
                                <i class="fas fa-info-circle"></i> No hay tipos de responsable registrados
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Formulario Crear Tipo -->
<div id="form-crear-tipo" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-tag"></i> Crear Tipo de Responsable</h3>
            <span class="close" onclick="ocultarFormulario('form-crear-tipo')">&times;</span>
        </div>
        <form method="POST" action="../controlador/TipoResponsableController.php" class="modal-body">
            <input type="hidden" name="action" value="crear">
            
            <div class="form-group">
                <label for="titulo"><i class="fas fa-heading"></i> Título:</label>
                <input type="text" id="titulo" name="titulo" required class="form-control" placeholder="Ej: Gerente de Proyecto">
            </div>
            
            <div class="form-group">
                <label for="descripcion"><i class="fas fa-align-left"></i> Descripción:</label>
                <textarea id="descripcion" name="descripcion" required class="form-control" placeholder="Descripción del tipo de responsable"></textarea>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Guardar Tipo
                </button>
                <button type="button" onclick="ocultarFormulario('form-crear-tipo')" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancelar
                </button>
            </div>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>