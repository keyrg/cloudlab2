<?php
include("conexion.php");
$con = conexion();

// Validar que todos los campos estén presentes
if(isset($_POST["doc"]) && isset($_POST["nom"]) && isset($_POST["ape"]) && isset($_POST["dir"]) && isset($_POST["cel"])) {
    
    // Escapar caracteres especiales para seguridad
    $doc = pg_escape_string($con, trim($_POST["doc"]));
    $nom = pg_escape_string($con, trim($_POST["nom"]));
    $ape = pg_escape_string($con, trim($_POST["ape"]));
    $dir = pg_escape_string($con, trim($_POST["dir"]));
    $cel = pg_escape_string($con, trim($_POST["cel"]));
    
    // Validar que los campos no estén vacíos
    if(empty($doc) || empty($nom) || empty($ape) || empty($dir) || empty($cel)) {
        header("location:index.php?error=campos_vacios");
        exit();
    }
    
    // Validar que el documento sea numérico y tenga 8 dígitos
    if(!is_numeric($doc) || strlen($doc) != 8) {
        header("location:index.php?error=doc_invalido");
        exit();
    }
    
    // Validar que el celular sea numérico y tenga 9 dígitos
    if(!is_numeric($cel) || strlen($cel) < 9) {
        header("location:index.php?error=cel_invalido");
        exit();
    }
    
    // Verificar si el documento ya existe
    $check_sql = "SELECT id FROM persona WHERE documento = '$doc'";
    $check_result = pg_query($con, $check_sql);
    
    if(pg_num_rows($check_result) > 0) {
        header("location:index.php?error=doc_existe");
        exit();
    }
    
    // Insertar nuevo registro
    $sql = "INSERT INTO persona (documento, nombre, apellidos, direccion, celular) 
            VALUES ('$doc', '$nom', '$ape', '$dir', '$cel')";
    
    if(pg_query($con, $sql)) {
        header("location:index.php?success=registrado");
        exit();
    } else {
        header("location:index.php?error=db_error");
        exit();
    }
} else {
    header("location:index.php?error=campos_faltantes");
    exit();
}

pg_close($con);
?>