<?php
include("conexion.php");

if(isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];
    $con = conexion();
    
    $sql = "SELECT * FROM persona WHERE id = $id";
    $result = pg_query($con, $sql);
    
    if(pg_num_rows($result) > 0) {
        $row = pg_fetch_assoc($result);
        ?>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="detail-item">
                        <div class="row">
                            <div class="col-md-4 detail-label">
                                <i class="fas fa-id-card"></i> ID:
                            </div>
                            <div class="col-md-8">
                                <strong><?php echo $row['id']; ?></strong>
                            </div>
                        </div>
                    </div>
                    
                    <div class="detail-item">
                        <div class="row">
                            <div class="col-md-4 detail-label">
                                <i class="fas fa-address-card"></i> Nro Documento:
                            </div>
                            <div class="col-md-8">
                                <?php echo htmlspecialchars($row['documento']); ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="detail-item">
                        <div class="row">
                            <div class="col-md-4 detail-label">
                                <i class="fas fa-user"></i> Nombre:
                            </div>
                            <div class="col-md-8">
                                <?php echo htmlspecialchars($row['nombre']); ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="detail-item">
                        <div class="row">
                            <div class="col-md-4 detail-label">
                                <i class="fas fa-user-tag"></i> Apellidos:
                            </div>
                            <div class="col-md-8">
                                <?php echo htmlspecialchars($row['apellidos']); ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="detail-item">
                        <div class="row">
                            <div class="col-md-4 detail-label">
                                <i class="fas fa-home"></i> Dirección:
                            </div>
                            <div class="col-md-8">
                                <?php echo htmlspecialchars($row['direccion']); ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="detail-item">
                        <div class="row">
                            <div class="col-md-4 detail-label">
                                <i class="fas fa-phone"></i> Celular:
                            </div>
                            <div class="col-md-8">
                                <?php echo htmlspecialchars($row['celular']); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    } else {
        echo '<div class="alert alert-warning">No se encontró el registro solicitado.</div>';
    }
    
    pg_close($con);
} else {
    echo '<div class="alert alert-danger">ID de registro no válido.</div>';
}
?>