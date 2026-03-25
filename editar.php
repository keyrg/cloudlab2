<?php
include("conexion.php");
$con = conexion();

// Procesar el formulario de actualización
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['actualizar'])) {
    $id = $_POST['id'];
    $doc = pg_escape_string($con, $_POST['doc']);
    $nom = pg_escape_string($con, $_POST['nom']);
    $ape = pg_escape_string($con, $_POST['ape']);
    $dir = pg_escape_string($con, $_POST['dir']);
    $cel = pg_escape_string($con, $_POST['cel']);
    
    $sql = "UPDATE persona SET 
            documento='$doc', 
            nombre='$nom', 
            apellidos='$ape', 
            direccion='$dir', 
            celular='$cel' 
            WHERE id=$id";
    
    if(pg_query($con, $sql)) {
        header("location: listar.php?mensaje=actualizado");
        exit();
    } else {
        $error = "Error al actualizar: " . pg_last_error($con);
    }
}

// Obtener los datos del registro a editar
if(isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM persona WHERE id = $id";
    $result = pg_query($con, $sql);
    
    if(pg_num_rows($result) > 0) {
        $row = pg_fetch_assoc($result);
    } else {
        header("location: listar.php?mensaje=no_encontrado");
        exit();
    }
} else {
    header("location: listar.php");
    exit();
}
?>

<!doctype html>
<html lang="es">
  <head>
    <title>Editar Registro</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  </head>

  <body>
    <div class="d-flex flex-column flex-md-row align-items-center p-3 px-md-4 mb-3 bg-white border-bottom box-shadow">
      <h5 class="my-0 mr-md-auto font-weight-normal">
        <i class="fas fa-edit" style="color: #ffc107;"></i>
        <span>Editar Registro</span>
      </h5>
      <nav>
        <a class="p-2 text-dark" href="listar.php"><i class="fas fa-arrow-left"></i> Volver</a>
      </nav>
    </div>

    <div class="container mt-5">
      <div class="card">
        <div class="card-header bg-warning text-white">
          <h4><i class="fas fa-user-edit"></i> Editar Persona</h4>
        </div>
        <div class="card-body">
          <?php if(isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
          <?php endif; ?>
          
          <form autocomplete="off" method="post">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            
            <div class="row">
              <div class="col-sm-4">
                <div class="form-group">
                  <label><i class="fas fa-address-card"></i> Nro Documento</label>
                  <input type="text" name="doc" maxlength="8" class="form-control" 
                         value="<?php echo htmlspecialchars($row['documento']); ?>" required>
                </div>
              </div>
              <div class="col-sm-4">
                <div class="form-group">
                  <label><i class="fas fa-user"></i> Nombre</label>
                  <input type="text" name="nom" class="form-control" 
                         value="<?php echo htmlspecialchars($row['nombre']); ?>" required>
                </div>
              </div>
              <div class="col-sm-4">
                <div class="form-group">
                  <label><i class="fas fa-user-tag"></i> Apellidos</label>
                  <input type="text" name="ape" class="form-control" 
                         value="<?php echo htmlspecialchars($row['apellidos']); ?>" required>
                </div>
              </div>
            </div>
            
            <div class="row">
              <div class="col-sm-6">
                <div class="form-group">
                  <label><i class="fas fa-home"></i> Dirección</label>
                  <input type="text" name="dir" class="form-control" 
                         value="<?php echo htmlspecialchars($row['direccion']); ?>" required>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="form-group">
                  <label><i class="fas fa-phone"></i> Celular</label>
                  <input type="text" name="cel" class="form-control" 
                         value="<?php echo htmlspecialchars($row['celular']); ?>" required>
                </div>
              </div>
            </div>
            
            <div class="form-group text-right">
              <a href="listar.php" class="btn btn-secondary">
                <i class="fas fa-times"></i> Cancelar
              </a>
              <button type="submit" name="actualizar" class="btn btn-warning">
                <i class="fas fa-save"></i> Actualizar
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
  </body>
</html>

<?php pg_close($con); ?>