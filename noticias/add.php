<?php

// Recebe dados vindos do arquivo Adicionar.php

$titulo = $_POST['campo-titulo'];
$autor = $_POST['campo-autor'];
$sintese = $_POST['campo-sintese'];
$data = $_POST['campo-data'];
$categoria = $_POST['campo-categoria'];
$texto = $_POST['campo-texto'];


include("../includes/conexao.php");


$sql="insert into noticias (titulo, autor, sintese, data, categoria, texto ) values('$titulo','$autor','$sintese','$data','$categoria','$texto')";


//echo $sql;

//executa codigo gerado e armazenado na variavel $SQL no banco de dados
$conexao->query($sql);
//Fecha conexão com Banco de dados
mysqli_close($conexao);
//Redireciona usuario para listagem
header("location: index.php");