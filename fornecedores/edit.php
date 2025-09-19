<?php

// Recebe dados vindos do arquivo editar.php

$id = $_POST['campo-id'];
$nome = $_POST['campo-nome'];
$cnpj = $_POST['campo-cnpj'];
$email = $_POST['campo-email'];
$telefone = $_POST['campo-telefone'];
$whats = $_POST['campo-whatsapp'];
$insta = $_POST['campo-instagram'];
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


$sql="update fornecedores set nome= '$nome', cnpj='$cnpj' , email '$email' , telefone= '$telefone' , whatsapp= '$whats' , instagram= '$insta' , rua= '$rua' ,  numero= '$numero' , complemento= '$complemento' ,  cidade= '$cidade' , estado= '$estado' , data_fundacao= '$data' , descricao= '$descricao' , cep= '$cep' where id = $id ";


echo $sql;

//executa codigo gerado e armazenado na variavel $SQL no banco de dados
//$conexao->query($sql);
//Fecha conexão com Banco de dados
//mysqli_close($conexao);
//Redireciona usuario para listagem
//header("location: index.php");