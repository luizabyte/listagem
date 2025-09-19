<?php

// Recebe dados vindos do arquivo editar.php


$id = $_POST['campo-id'];
$nome = $_POST['campo-nome'];
$valor = $_POST['campo-valor'];
$codigo = $_POST['campo-codigo'];
$quantidade = $_POST['campo-quantidade'];
$descricao = $_POST['campo-descricao'];



include("../includes/conexao.php");


$sql="update produtos set nome= '$nome', valor='$valor' , codigo= '$codigo' , quantidade= '$quantidade' , descricao= '$descricao' where id = $id ";


echo $sql;

//executa codigo gerado e armazenado na variavel $SQL no banco de dados
$conexao->query($sql);
//Fecha conexão com Banco de dados
mysqli_close($conexao);
//Redireciona usuario para listagem
header("location: index.php");