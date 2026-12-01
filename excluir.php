<?php
include "conexao.php";

if (isset($_GET['id'])) {
    $id =$_GET['id'];
    mysqli_query($conexao, "DELETE FROM `Requisicao_de_Materiais` WHERE id = $id");
}

header("Location: index.php");
exit();
?>