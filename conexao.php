<?php
$conexao = mysqli_connect("localhost","root","senhaforte","requisicao_de_materiais");

if(!$conexao){
    die("erro de conexao: " .mysqli_connect_error());
}

?>