<?php
require_once '../controlador/UsuarioController.php';

$controller = new UsuarioController();

// Manejar acciones
$resultado = $controller->manejarAccion();
if ($resultado) {
    if (isset($resultado['success']) && $resultado['success']) {
        $mensaje = $resultado['message'];
    } elseif (isset($resultado['error'])) {
        $error = $resultado['error'];
    }
}

$usuarios = $controller->listarActivos();

include 'header.php';
?>

<div class="page-header">
    <h2><i class="fas fa-users"></i> Gestión de Usuarios</h2>
    <p>Administra los usuarios del sistema</p>
</div>

<?php if (isset($mensaje)): ?>
    <div class="alert alert-success">✅ <?php echo $mensaje; ?></div>
<?php endif; ?>

<?php if (isset($error)): ?>
    <div class="alert alert-error">❌ <?php echo $error; ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h3>Lista de Usuarios</h3>
        <button onclick="mostrarFormulario('form-crear-usuario')" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nuevo Usuario
        </button>
    </div>
    
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Email</th>
                        <th>Avatar</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($usuarios) > 0): ?>
                        <?php foreach ($usuarios as $usuario): ?>
                        <tr>
                            <td><?php echo $usuario['id']; ?></td>
                            <td><?php echo htmlspecialchars($usuario['email']); ?></td>
                            <td><?php echo $usuario['ruta_avatar'] ? '✅ Sí' : '❌ No'; ?></td>
                            <td>
                                <span class="badge <?php echo $usuario['activo'] ? 'badge-success' : 'badge-secondary'; ?>">
                                    <?php echo $usuario['activo'] ? 'Activo' : 'Inactivo'; ?>
                                </span>
                            </td>
                            <td class="actions">
                                <a href="editar_usuario.php?id=<?php echo $usuario['id']; ?>" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> Editar
                                </a>
                                <a href="usuarios.php?action=eliminar&id=<?php echo $usuario['id']; ?>" 
                                   class="btn btn-danger btn-sm" 
                                   onclick="return confirm('¿Está seguro de eliminar este usuario?')">
                                    <i class="fas fa-trash"></i> Eliminar
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                <i class="fas fa-info-circle"></i> No hay usuarios registrados
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Formulario Crear Usuario -->
<div id="form-crear-usuario" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-user-plus"></i> Crear Usuario</h3>
            <span class="close" onclick="ocultarFormulario('form-crear-usuario')">&times;</span>
        </div>
        <form method="POST" class="modal-body">
            <input type="hidden" name="action" value="crear">
            
            <div class="form-group">
                <label for="email"><i class="fas fa-envelope"></i> Email:</label>
                <input type="email" id="email" name="email" required class="form-control" placeholder="usuario@universidad.edu">
            </div>
            
            <div class="form-group">
                <label for="contrasena"><i class="fas fa-lock"></i> Contraseña:</label>
                <input type="password" id="contrasena" name="contrasena" required class="form-control" placeholder="Contraseña segura">
            </div>
            
            <div class="form-group">
                <label for="ruta_avatar"><i class="fas fa-image"></i> Avatar (URL):</label>
                <input type="text" id="ruta_avatar" name="ruta_avatar" class="form-control" placeholder="https://ejemplo.com/avatar.jpg">
            </div>
            
            <div class="form-group">
                <label for="activo"><i class="fas fa-toggle-on"></i> Estado:</label>
                <select id="activo" name="activo" required class="form-control">
                    <option value="1">✅ Activo</option>
                    <option value="0">❌ Inactivo</option>
                </select>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Guardar Usuario
                </button>
                <button type="button" onclick="ocultarFormulario('form-crear-usuario')" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancelar
                </button>
            </div>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>