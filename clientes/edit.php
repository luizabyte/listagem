<?php

// Recebe dados vindos do arquivo editar.php

$id = $_POST['campo-id'];
$nome = $_POST['campo-nome'];
$data = $_POST['campo-data'];
$email = $_POST['campo-email'];
$cpf = $_POST['campo-cpf'];
$salario = $_POST['campo-salario'];
$sexo = $_POST['campo-sexo'];
$obs = $_POST['campo-obs'];


include("../includes/conexao.php");


$sql="update clientes set nome= '$nome', data= '$data' , email= '$email' , salario= '$salario' , sexo= '$sexo' , cpf= '$cpf', obs='$obs' where id = $id ";


echo $sql;

//executa codigo gerado e armazenado na variavel $SQL no banco de dados
$conexao->query($sql);
//Fecha conexão com Banco de dados
mysqli_close($conexao);
//Redireciona usuario para listagem
header("location: index.php");