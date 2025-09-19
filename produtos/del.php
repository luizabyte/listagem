<?php

$id = $_GET['id'];

include("../includes/conexao.php");

$sql = "delete from produtos where id = $id";

$conexao->query($sql);

header("location: index.php");


?>