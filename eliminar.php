<?php
include("conexion.php");
$con = conexion();

if(isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];
    
    // Primero verificamos si el registro existe
    $sql_check = "SELECT id FROM persona WHERE id = $id";
    $result = pg_query($con, $sql_check);
    
    if(pg_num_rows($result) > 0) {
        $sql = "DELETE FROM persona WHERE id = $id";
        
        if(pg_query($con, $sql)) {
            header("location: listar.php?mensaje=eliminado");
            exit();
        } else {
            header("location: listar.php?mensaje=error_eliminar");
            exit();
        }
    } else {
        header("location: listar.php?mensaje=no_encontrado");
        exit();
    }
} else {
    header("location: listar.php");
    exit();
}

pg_close($con);
?>