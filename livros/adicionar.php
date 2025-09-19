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

                    <div class="col-12">
                        <form action="add.php" method="post">
                            <div class="row">

                                <div class="col">
                                    <label for="id-" class="form-label">Título:</label>
                                    <input type="text" class="form-control" id="id-" name="campo-titulo" placeholder="">
                                </div>

                                <div class="col">
                                    <label for="id=" class="form-label">Autor:</label>
                                    <input type="text" class="form-control" id="id-" name="campo-autor" placeholder="">
                                </div>

                                <div class="mb-3">
                                    <label for="id=" class="form-label">Número de Páginas:</label>
                                    <input type="number" class="form-control" id="id-" name="campo-paginas" placeholder="">
                                </div>


                                <div class="mb-3 col-md-6 col-sm-6 col-lg-2">
                                    <label for="id-data" class="form-label">Data de Lançamento:</label>
                                    <input type="date" class="form-control" id="id-" name="campo-data" placeholder="">
                                </div>
                                
                                <div class="mb-3">
                                    <label for="id-" class="form-label">Síntese:</label>
                                    <textarea class="form-control" id="id-" name="campo-sintese" rows="3"></textarea>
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