<?php

// Recebe dados vindos do arquivo Adicionar.php

$nome = $_POST['campo-nome'];
$responsavel = $_POST['campo-responsavel'];
$descricao = $_POST['campo-descricao'];
$data = $_POST['campo-data'];
$hora = $_POST['campo-hora'];


include("../includes/conexao.php");


$sql="insert into atividades (nome, responsavel, descricao, data , hora) values('$nome','$responsavel','$descricao','$data','$hora')";

//echo $sql;

//executa codigo gerado e armazenado na variavel $SQL no banco de dados
$conexao->query($sql);
//Fecha conexão com Banco de dados
mysqli_close($conexao);
//Redireciona usuario para listagem
header("location: index.php");