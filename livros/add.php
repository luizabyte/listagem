<?php

// Recebe dados vindos do arquivo Adicionar.php

$titulo = $_POST['campo-titulo'];
$autor = $_POST['campo-autor'];
$numero_paginas = $_POST['campo-paginas'];
$data_lancamento = $_POST['campo-data'];
$sintese = $_POST['campo-sintese'];


include("../includes/conexao.php");


$sql="insert into livros (titulo, autor, numero_paginas, data_lancamento, sintese) values('$titulo','$autor','$numero_paginas','$data_lancamento','$sintese')";


//echo $sql;

//executa codigo gerado e armazenado na variavel $SQL no banco de dados
$conexao->query($sql);
//Fecha conexão com Banco de dados
mysqli_close($conexao);
//Redireciona usuario para listagem
header("location: index.php");