<?php
// Pega id eniado na URL
$id = $_GET['id'];
//incluir a conexão com database
include("../includes/conexao.php");
// montar string sql 
$sql = "select * from fornecedores where id = $id"; //* significa todos 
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
                    <form action="edit.php" method="post"> 
                    <input type="hidden" name="campo-id" value="<?php echo $item->id ?>">

                    <div class="col-12">
                        
                        <div class="row">

                                <div class="col-6">
                                    <label for="id-" class="form-label">Nome:</label>
                                    <input type="text" class="form-control" id="id-" name="campo-nome" placeholder="" value="<?php echo $item-> nome ?>" >
                                </div>

                                <div class="col-6">
                                    <label for="id=" class="form-label">Email:</label>
                                    <input type="email" class="form-control" id="id-" name="campo-email" placeholder="" value="<?php echo $item->email ?>">
                                </div>

                                <div class="col-3">
                                    <label for="id=" class="form-label">Cnpj:</label>
                                    <input type="text" class="form-control" id="id-" name="campo-cnpj" placeholder="" value="<?php echo $item->cnpj ?>">
                                </div>

                                <div class="col-3">
                                    <label for="id=" class="form-label">Telefone:</label>
                                    <input type="text" class="form-control" id="id-" name="campo-telefone" placeholder="" value="<?php echo $item->telefone ?>">
                                </div>

                                <div class="col-3">
                                    <label for="id=" class="form-label">Whatsapp:</label>
                                    <input type="text" class="form-control" id="id-" name="campo-whatsapp" placeholder="" value="<?php echo $item->whatsapp ?>">
                                </div>

                                <div class="col-3">
                                    <label for="id-" class="form-label">Instagram:</label>
                                    <input type="text" class="form-control" id="id-" name="campo-instagram" placeholder="" value="<?php echo $item->instagram ?>">
                                </div>

                                <div class="col-5">
                                    <label for="id-" class="form-label">Rua:</label>
                                    <input type="text" class="form-control" id="id-" name="campo-rua" placeholder="" value="<?php echo $item->rua ?>">
                                </div>

                                <div class="col-2">
                                    <label for="id=" class="form-label">Número:</label>
                                    <input type="number" class="form-control" id="id-" name="campo-numero" placeholder="" value="<?php echo $item->numero ?>">
                                </div>

                                <div class="col-5">
                                    <label for="id-" class="form-label">Complemento:</label>
                                    <input type="text" class="form-control" id="id-" name="campo-complemento" placeholder="" value="<?php echo $item->complemento ?>">
                                </div>

                                <div class="col-6">
                                    <label for="id-" class="form-label">Bairro:</label>
                                    <input type="text" class="form-control" id="id-" name="campo-bairro" placeholder="" value="<?php echo $item->bairro ?>">
                                </div>

                                <div class="col-6">
                                    <label for="id-" class="form-label">Cidade:</label>
                                    <input type="text" class="form-control" id="id-" name="campo-cidade" placeholder="" value="<?php echo $item->cidade ?>">
                                </div>

                                <div class="col-4">
                                    <label for="id=" class="form-label">Cep:</label>
                                    <input type="text" class="form-control" id="id-" name="campo-cep" placeholder="" value="<?php echo $item->cep?>">
                                </div>

                                <div class="col-4">
                                    <label for="id=estado" class="form-label">Estado:</label>
                                    <select type="text" class="form-control" id="id-estado" name="campo-estado">
                                        <option value="AC" <?php if($item->estado == "AC") echo "selected"; ?> >Acre</option>
                                        <option value="AL" <?php if($item->sexo == "AL") echo "selected"; ?>>Alagoas</option>
                                        <option value="AP" <?php if($item->sexo == "AP") echo "selected"; ?>>Amapá</option>
                                        <option value="AM" <?php if($item->sexo == "AM") echo "selected"; ?>>Amazonas</option>
                                        <option value="BA" <?php if($item->sexo == "BA") echo "selected"; ?>>Bahia</option>
                                        <option value="CE" <?php if($item->sexo == "CE") echo "selected"; ?>>Ceará</option>
                                        <option value="DF" <?php if($item->sexo == "DF") echo "selected"; ?>>Distrito Federal</option>
                                        <option value="ES" <?php if($item->sexo == "ES") echo "selected"; ?>>Espirito Santo</option>
                                        <option value="GO" <?php if($item->sexo == "GO") echo "selected"; ?>>Goiás</option>
                                        <option value="MA" <?php if($item->sexo == "MA") echo "selected"; ?>>Maranhão</option>
                                        <option value="MS" <?php if($item->sexo == "MS") echo "selected"; ?>>Mato Grosso do Sul</option>
                                        <option value="MT" <?php if($item->sexo == "MT") echo "selected"; ?>>Mato Grosso</option>
                                        <option value="MG" <?php if($item->sexo == "MG") echo "selected"; ?>>Minas Gerais</option>
                                        <option value="PA" <?php if($item->sexo == "PA") echo "selected"; ?>>Pará</option>
                                        <option value="PB" <?php if($item->sexo == "PB") echo "selected"; ?>>Paraíba</option>
                                        <option value="PR" <?php if($item->sexo == "PR") echo "selected"; ?>>Paraná</option>
                                        <option value="PE" <?php if($item->sexo == "PE") echo "selected"; ?>>Pernambuco</option>
                                        <option value="PI" <?php if($item->sexo == "PI") echo "selected"; ?>>Piauí</option>
                                        <option value="RJ" <?php if($item->sexo == "RJ") echo "selected"; ?>>Rio de Janeiro</option>
                                        <option value="RN" <?php if($item->sexo == "RN") echo "selected"; ?>>Rio Grande do Norte</option>
                                        <option value="RS" <?php if($item->sexo == "RS") echo "selected"; ?>>Rio Grande do Sul</option>
                                        <option value="RO" <?php if($item->sexo == "RO") echo "selected"; ?>>Rondônia</option>
                                        <option value="RR" <?php if($item->sexo == "RR") echo "selected"; ?>>Roraima</option>
                                        <option value="SC" <?php if($item->sexo == "SC") echo "selected"; ?>>Santa Catarina</option>
                                        <option value="SP" <?php if($item->sexo == "SP") echo "selected"; ?>>São Paulo</option>
                                        <option value="SE" <?php if($item->sexo == "SE") echo "selected"; ?>>Sergipe</option>
                                        <option value="TO" <?php if($item->sexo == "TO") echo "selected"; ?>>Tocantins</option>
                                    </select>
                                </div>

                                <div class="col-4">
                                    <label for="id-data" class="form-label">Data de fundação:</label>
                                    <input type="date" class="form-control" id="id-" name="campo-data" placeholder="" value="<?php echo $item->data_fundacao?>" >
                                </div>

                                <div class="mb-3">
                                    <label for="id-" class="form-label">Descrição:</label>
                                    <textarea class="form-control" id="id-" name="campo-descricao" rows="3" <?php echo $item->descricao?> ></textarea>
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