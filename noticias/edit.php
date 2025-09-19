<?php

// Recebe dados vindos do arquivo editar.php


$id = $_POST['campo-id'];
$titulo = $_POST['campo-titulo'];
$autor = $_POST['campo-autor'];
$sintese = $_POST['campo-sintese'];
$data = $_POST['campo-data'];
$categoria = $_POST['campo-categoria'];
$texto = $_POST['campo-texto'];


include("../includes/conexao.php");


$sql="update noticias set titulo= '$titulo', autor='$autor' , sintese= '$sintese', data= '$data' , categoria= '$categoria' , texto= '$texto'  where id = $id ";


echo $sql;

//executa codigo gerado e armazenado na variavel $SQL no banco de dados
$conexao->query($sql);
//Fecha conexão com Banco de dados
mysqli_close($conexao);
//Redireciona usuario para listagem
header("location: index.php");