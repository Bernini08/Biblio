<?php
session_start();
require_once "config/conexao.php";


$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// logica para BUSCAR o produto a ser editado
if($id>0){
    $conexao = conectar();
    $sql = "DELETE FROM tb_leitores WHERE id_leitor = ?";
    $stmt = mysqli_prepare($conexao,$sql);
    mysqli_stmt_bind_param($stmt,'i', $id);
    mysqli_stmt_execute($stmt);
    mysqli_close($conexao);
}

header("Location:leitor.php");
exit;
?>