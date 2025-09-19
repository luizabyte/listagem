<?php
include("../includes/conexao.php");
//código de consulta - busca todos os clientes da tabela
$sql =  "select * from atividades";
//executa o código sql no banco de dados e retorna os registros para a variável $resultado
$resultado = $conexao->query($sql);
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
                        <h4>Listagem de Atividades</h4>
                    </div>

                    <div class="col-12">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Nome</th>
                                    <th scope="col">Responsável</th>
                                    <th scope="col">Data</th>
                                    <th scope="col">Hora</th>
                                    <th class="text-center">Ações</th>
                                </tr>
                            </thead>
                            <tbody>

                                <?php while ($item = mysqli_fetch_object($resultado)) {
                                ?> <tr>
                                        <th scope="row"><?php echo $item->id; ?></th>
                                        <td><?php echo $item->nome; ?></td>
                                        <td><?php echo $item->responsavel; ?></td>
                                        <td><?php echo $item->data; ?></td>
                                        <td><?php echo $item->hora; ?></td>
            
                                        <td class="text-center">
                                            <a href="editar.php?id=<?php echo $item->id; ?>" class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil-square"></i>
                                                Editar
                                            </a>
                                            <a href="#" onclick="excluir(<?php echo $item-> id; ?>)" class="btn btn-sm btn-danger">
                                                <i class="bi bi-trash3"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php }
                                ?>
                            </tbody>
                        </table>
                        <div class="col-12">
                            <a href="adicionar.php" class="btn btn-primary">
                                <i class="bi bi-plus-lg"></i>
                                Adicionar
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>

    <script>
        function excluir(id) {
            if (confirm("Tem certeza que quer excluir este item?")) {
                window.location = "del.php?id=" + id;
            }
        }
    </script>
</body>

</html>