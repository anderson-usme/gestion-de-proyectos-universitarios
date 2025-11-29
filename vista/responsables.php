<?php
require_once '../controlador/ResponsableController.php';

$controller = new ResponsableController();

// Manejar acciones
$resultado = $controller->manejarAccion();
if ($resultado) {
    if (isset($resultado['success']) && $resultado['success']) {
        $mensaje = $resultado['message'];
    } elseif (isset($resultado['error'])) {
        $error = $resultado['error'];
    }
}

$responsables = $controller->listarConDetalles();

include 'header.php';
?>

<div class="page-header">
    <h2><i class="fas fa-user-tie"></i> Gestión de Responsables</h2>
    <p>Administra los responsables de proyectos y entregables</p>
</div>

<?php if (isset($mensaje)): ?>
    <div class="alert alert-success">✅ <?php echo $mensaje; ?></div>
<?php endif; ?>

<?php if (isset($error)): ?>
    <div class="alert alert-error">❌ <?php echo $error; ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h3>Lista de Responsables</h3>
        <button onclick="mostrarFormulario('form-crear-responsable')" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nuevo Responsable
        </button>
    </div>
    
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Tipo</th>
                        <th>Email</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($responsables) > 0): ?>
                        <?php foreach ($responsables as $responsable): ?>
                        <tr>
                            <td><?php echo $responsable['id']; ?></td>
                            <td><?php echo htmlspecialchars($responsable['nombre']); ?></td>
                            <td>
                                <span class="badge badge-info"><?php echo htmlspecialchars($responsable['tipo_responsable']); ?></span>
                            </td>
                            <td><?php echo htmlspecialchars($responsable['email']); ?></td>
                            <td class="actions">
                                <a href="editar_responsable.php?id=<?php echo $responsable['id']; ?>" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> Editar
                                </a>
                                <a href="responsables.php?action=eliminar&id=<?php echo $responsable['id']; ?>" 
                                   class="btn btn-danger btn-sm" 
                                   onclick="return confirm('¿Está seguro de eliminar este responsable?')">
                                    <i class="fas fa-trash"></i> Eliminar
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                <i class="fas fa-info-circle"></i> No hay responsables registrados
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Formulario Crear Responsable -->
<div id="form-crear-responsable" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-user-tie"></i> Crear Responsable</h3>
            <span class="close" onclick="ocultarFormulario('form-crear-responsable')">&times;</span>
        </div>
        <form method="POST" class="modal-body">
            <input type="hidden" name="action" value="crear">
            
            <div class="form-group">
                <label for="nombre"><i class="fas fa-user"></i> Nombre:</label>
                <input type="text" id="nombre" name="nombre" required class="form-control" placeholder="Nombre completo del responsable">
            </div>
            
            <div class="form-group">
                <label for="id_tipo_responsable"><i class="fas fa-tag"></i> Tipo de Responsable:</label>
                <select id="id_tipo_responsable" name="id_tipo_responsable" required class="form-control">
                    <option value="">Seleccionar tipo...</option>
                    <option value="1">👔 Gerente de Proyecto</option>
                    <option value="2">👨‍💼 Líder de Microproyecto</option>
                    <option value="3">👥 Miembro del Equipo</option>
                    <option value="4">🎓 Asesor</option>
                    <option value="5">📊 Coordinador</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="id_usuario"><i class="fas fa-envelope"></i> Usuario Asociado:</label>
                <select id="id_usuario" name="id_usuario" required class="form-control">
                    <option value="">Seleccionar usuario...</option>
                    <option value="1">laura.gomez@uni.edu</option>
                    <option value="2">carlos.ramirez@uni.edu</option>
                    <option value="3">ana.torres@uni.edu</option>
                    <option value="4">mario.lopez@uni.edu</option>
                    <option value="5">sofia.mendez@uni.edu</option>
                </select>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Guardar Responsable
                </button>
                <button type="button" onclick="ocultarFormulario('form-crear-responsable')" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancelar
                </button>
            </div>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>