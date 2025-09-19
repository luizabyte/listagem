<?php

// Recebe dados vindos do arquivo editar.php


$id = $_POST['campo-id'];
$titulo = $_POST['campo-titulo'];
$autor = $_POST['campo-autor'];
$numero_paginas = $_POST['campo-paginas'];
$data_lancamento = $_POST['campo-data'];
$sintese = $_POST['campo-sintese'];


include("../includes/conexao.php");


$sql="update livros set titulo= '$titulo', autor='$autor' , numero_paginas= '$numero_paginas' , data_lancamento= '$data_lancamento' , sintese= '$sintese' where id = $id ";


echo $sql;

//executa codigo gerado e armazenado na variavel $SQL no banco de dados
$conexao->query($sql);
//Fecha conexão com Banco de dados
mysqli_close($conexao);
//Redireciona usuario para listagem
header("location: index.php");