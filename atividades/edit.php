<?php

// Recebe dados vindos do arquivo editar.php


$id = $_POST['campo-id'];
$nome = $_POST['campo-nome'];
$responsavel = $_POST['campo-responsavel'];
$descricao = $_POST['campo-descricao'];
$data = $_POST['campo-data'];
$hora = $_POST['campo-hora'];


include("../includes/conexao.php");


$sql="update atividades set nome='$nome' , responsavel='$responsavel', descricao= '$descricao' , data= '$data' , hora= '$hora' where id = $id ";


echo $sql;

//executa codigo gerado e armazenado na variavel $SQL no banco de dados
$conexao->query($sql);
//Fecha conexão com Banco de dados
mysqli_close($conexao);
//Redireciona usuario para listagem
header("location: index.php");