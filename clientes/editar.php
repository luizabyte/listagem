<?php
// Pega id eniado na URL
$id = $_GET['id'];
//incluir a conexão com database
include("../includes/conexao.php");
// montar string sql 
$sql = "select * from clientes where id = $id"; //* significa todos 
// Executar string sql no banco de dados
$item = mysqli_fetch_object ($conexao->query($sql));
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

                    <div class="col-12">
                        <form action="edit.php" method="post">
                            <input type="hidden" name="campo-id" value="<?php echo $item->id ?>">
                            <div class="row">

                                <div class="mb-3">
                                    <label for="id-nome" class="form-label">Nome:</label>
                                    <input type="text" class="form-control" id="id-nome" name="campo-nome" placeholder="" value="<?php echo $item->nome ?>">
                                </div>

                                <div class="mb-3">
                                    <label for="id=email" class="form-label">E-mail:</label>
                                    <input type="email" class="form-control" id="id-email" name="campo-email" placeholder="" value="<?php echo $item->email ?>">
                                </div>

                                <div class="mb-3">
                                    <label for="id=cpf" class="form-label">Cpf:</label>
                                    <input type="text" class="form-control" id="id-cpf" name="campo-cpf" placeholder="" value="<?php echo $item->cpf ?>">
                                </div>

                                
                                <div class="mb-3 col-md-6 col-sm-6 col-lg-2">
                                    <label for="id-salario" class="form-label">Salário</label>
                                    <input type="text" class="form-control" id="id-salario" name="campo-salario" placeholder="" value="<?php echo $item->salario ?>">
                                </div>
                                
                                <div class="mb-3 col-lg-5 col-md-3 col-sm-6">
                                    <label for="id=sexo" class="form-label">Sexo:</label>
                                    <select type="text" class="form-control" id="id-sexo" name="campo-sexo" placeholder="">
                                        <option value="F" <?php if($item->sexo == "F") echo "selected"; ?> >Feminino</option>
                                        <option value="M" <?php if($item->sexo == "M") echo "selected"; ?> >Masculino</option>
                                    </select>
                                </div>

                                <div class="mb-3 col-lg-4 col-md-4 col-sm-12">
                                    <label for="id-data" class="form-label">Data:</label>
                                    <input type="date" class="form-control" id="id-data" name="campo-data" placeholder="" value="<?php echo $item->data ?>">
                                </div>


                                <div class="mb-3">
                                    <label for="id-observação" class="form-label">OBS:</label>
                                    <textarea class="form-control" id="id-obs" name="campo-obs" rows="3"><?php echo $item->obs; ?></textarea>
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