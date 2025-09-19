<?php
// Pega id eniado na URL
$id = $_GET['id'];
//incluir a conexão com database
include("../includes/conexao.php");
// montar string sql 
$sql = "select * from noticias where id = $id"; //* significa todos 
// Executar string sql no banco de dados
$item = mysqli_fetch_object($conexao->query($sql));
//Fecha conexão com Banco de dados
mysqli_close($conexao);

?>



<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aula 8</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>

    <?php include("../includes/barra-superior.php"); ?>
    <div class="container">
        <div class="row mt-4">
            <div class="col-3">
                <?php include("../includes/menu-lateral.php"); ?>
            </div>

            <!-- Conteudo da página -->
            <div class="col-9">
                <div class="row">

                    <div class="col-12">
                        <h4>Formulários</h4>
                    </div>
                    <form action="edit.php" method="post">
                        <input type="hidden" name="campo-id" value="<?php echo $item->id ?>">

                        <div class="col-12">

                            <div class="row">

                                <div class="col">
                                    <label for="id-" class="form-label">Título:</label>
                                    <input type="text" class="form-control" id="id-" name="campo-titulo" placeholder="" value="<?php echo $item->titulo ?>">
                                </div>

                                <div class="col">
                                    <label for="id=" class="form-label">Autor:</label>
                                    <input type="text" class="form-control" id="id-" name="campo-autor" placeholder="" value="<?php echo $item->autor ?>">
                                </div>

                                <div class="mb-3">
                                    <label for="id=" class="form-label">Síntese:</label>
                                    <input type="text" class="form-control" id="id-" name="campo-sintese" placeholder="" value="<?php echo $item->sintese ?>">
                                </div>

                                <div class="col">
                                    <label for="id=" class="form-label">Categoria:</label>
                                    <input type="text" class="form-control" id="id-" name="campo-categoria" placeholder="" value="<?php echo $item->categoria ?>">
                                </div>

                                <div class="col">
                                    <label for="id-data" class="form-label">Data:</label>
                                    <input type="date" class="form-control" id="id-" name="campo-data" placeholder="" value="<?php echo $item->data ?>">
                                </div>

                                <div class="mb-3">
                                    <label for="id-" class="form-label">Texto:</label>
                                    <textarea class="form-control" id="id-" name="campo-texto" rows="3"><?php echo $item->texto ?></textarea>
                                </div>

                                <div>
                                    <div class="mb-3 text-center">
                                        <button type="submit" class="btn btn-success">Gravar</button>
                                        <a href="./" class="btn btn-primary">Voltar</a>
                                    </div>

                                </div>
                            </div>
                    </form>
                </div>