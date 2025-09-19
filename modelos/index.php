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
                        <h4>Listagem de Clientes</h4>
                    </div>

                    <div class="col-12">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">First</th>
                                    <th scope="col">Last</th>
                                    <th scope="col">Handle</th>
                                    <th class="text-center">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <th scope="row">1</th>
                                    <td>Mark</td>
                                    <td>Otto</td>
                                    <td>@mdo</td>
                                    <td class="text-center">
                                        <a href="#" class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil-square"></i>
                                            Editar
                                        </a>
                                        <a href="#" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash3"></i>

                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">2</th>
                                    <td>Jacob</td>
                                    <td>Thornton</td>
                                    <td>@fat</td>
                                    <td class="text-center">
                                        <a href="#" class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil-square"></i>
                                            Editar
                                        </a>
                                        <a href="#" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash3"></i>

                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">3</th>
                                    <td>John</td>
                                    <td>Doe</td>
                                    <td>@social</td>
                                    <td class="text-center">
                                        <a href="#" class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil-square"></i>
                                            Editar
                                        </a>
                                        <a href="#" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash3"></i>


                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <div class="col-12">
                            <a href="#" class="btn btn-primary">
                                <i class="bi bi-plus-lg"></i>
                                Adicionar
                            </a>

                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</body>

</html>