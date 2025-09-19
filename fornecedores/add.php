<?php

// Recebe dados vindos do arquivo Adicionar.php

$nome = $_POST['campo-nome'];
$cnpj = $_POST['campo-cnpj'];
$email = $_POST['campo-email'];
$telefone = $_POST['campo-telefone'];
$whats = $_POST['campo-whats'];
$insta = $_POST['campo-insta'];
$rua = $_POST['campo-rua'];
$numero= $_POST['campo-numero'];
$complemento = $_POST['campo-complemento'];
$bairro = $_POST['campo-bairro'];
$cidade = $_POST['campo-cidade'];
$estado = $_POST['campo-estado'];
$data = $_POST['campo-data'];
$descricao = $_POST['campo-descricao'];
$cep = $_POST['campo-cep'];



include("../includes/conexao.php");


$sql="insert into fornecedores (nome, cnpj, email, telefone, whatsapp, instagram, rua, numero, complemento, bairro, cidade, estado, data_fundacao, descricao, cep) values('$nome','$cnpj','$email','$telefone','$whats','$insta','$rua','$numero','$complemento','$bairro','$cidade','$estado','$data','$descricao', '$cep' )";

//echo $sql;

//executa codigo gerado e armazenado na variavel $SQL no banco de dados
$conexao->query($sql);
//Fecha conexão com Banco de dados
mysqli_close($conexao);
//Redireciona usuario para listagem
header("location: index.php"); 