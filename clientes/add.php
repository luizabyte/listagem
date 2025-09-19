<?php

// Recebe dados vindos do arquivo Adicionar.php

$nome = $_POST['campo-nome'];
$data = $_POST['campo-data'];
$email = $_POST['campo-email'];
$cpf = $_POST['campo-cpf'];
$salario = $_POST['campo-salario'];
$sexo = $_POST['campo-sexo'];
$obs = $_POST['campo-obs'];


include("../includes/conexao.php");


$sql="insert into clientes (nome, email, cpf, salario,sexo,data,obs) values('$nome','$email','$cpf','$salario','$sexo','$data','$obs')";


//echo $sql;

//executa codigo gerado e armazenado na variavel $SQL no banco de dados
$conexao->query($sql);
//Fecha conexão com Banco de dados
mysqli_close($conexao);
//Redireciona usuario para listagem
header("location: index.php");