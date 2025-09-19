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
                        <form action="#" method="get">
                            <div class="row">

                                <div class="mb-3 col-md-6 col-sm-12 col-lg-8">
                                    <label for="id-nome" class="form-label">Nome:</label>
                                    <input type="text" class="form-control" id="id-nome" name="campo-nome" placeholder="Nome">
                                </div>

                                <div class="mb-3 col-md-6 col-sm-6 col-lg-2">
                                    <label for="id-datanascimento" class="form-label">Data Nasc.</label>
                                    <input type="date" class="form-control" id="id-datanascimento" name="campo-datanascimento" placeholder="1587">
                                </div>

                                <div class="mb-3 col-md-6 col-sm-6 col-lg-2">
                                    <label for="id-telefone" class="form-label">Telefone:</label>
                                    <input type="text" class="form-control" id="id-telefone" name="campo-telefone" placeholder="(DDD) 9...">
                                </div>

                                <div class="mb-3">
                                    <label for="id=email" class="form-label">E-mail:</label>
                                    <input type="email" class="form-control" id="id-email" name="campo-email" placeholder="name@example.com">
                                </div>

                                <div class="mb-3 col-md-6 col-sm-12 col-lg-10">
                                    <label for="id-rua" class="form-label">Rua:</label>
                                    <input type="text" class="form-control" id="id-rua" name="campo-rua" placeholder="Rua">
                                </div>

                                <div class="mb-3 col-md-6 col-sm-6 col-lg-2">
                                    <label for="id-numero" class="form-label">Número:</label>
                                    <input type="number" class="form-control" id="id-numero" name="campo-numero" placeholder="">
                                </div>

                                <div class="mb-3 col-md-6 col-sm-12 col-lg-6">
                                    <label for="id-bairro" class="form-label">Bairro:</label>
                                    <input type="text" class="form-control" id="id-bairro" name="campo-bairro" placeholder="Bairro">
                                </div>

                                <div class="mb-3 col-md-6 col-sm-12 col-lg-6">
                                    <label for="id-complemento" class="form-label">Complemento:</label>
                                    <input type="text" class="form-control" id="id-complemento" name="campo-complemento" placeholder="Ex: Casa, apartamento, sobrado">
                                </div>

                                <div class="mb-3 col-md-6 col-sm-12 col-lg-6">
                                    <label for="id-cidade" class="form-label">Cidade:</label>
                                    <input type="text" class="form-control" id="id-cidade" placeholder="Cidade">
                                </div>

                                <div class="mb-3 col-md-6 col-sm-6 col-lg-3">
                                    <label for="id-estado" class="form-label">Estado:</label>
                                    <select name="estados-brasil" class="form-control" id="estado">

                                        <option value="AC">Acre</option>
                                        <option value="AL">Alagoas</option>
                                        <option value="AP">Amapá</option>
                                        <option value="AM">Amazonas</option>
                                        <option value="BA">Bahia</option>
                                        <option value="CE">Ceará</option>
                                        <option value="DF">Distrito Federal</option>
                                        <option value="ES">Espírito Santo</option>
                                        <option value="GO">Goiás</option>
                                        <option value="MA">Maranhão</option>
                                        <option value="MT">Mato Grosso</option>
                                        <option value="MS">Mato Grosso do Sul</option>
                                        <option value="MG">Minas Gerais</option>
                                        <option value="PA">Pará</option>
                                        <option value="PB">Paraíba</option>
                                        <option value="PR">Paraná</option>
                                        <option value="PE">Pernambuco</option>
                                        <option value="PI">Piauí</option>
                                        <option value="RJ">Rio de Janeiro</option>
                                        <option value="RN">Rio Grande do Norte</option>
                                        <option value="RS">Rio Grande do Sul</option>
                                        <option value="RO">Rondônia</option>
                                        <option value="RR">Roraima</option>
                                        <option value="SC">Santa Catarina</option>
                                        <option value="SP">São Paulo</option>
                                        <option value="SE">Sergipe</option>
                                        <option value="TO">Tocantins</option>
                                    </select>
                                </div>

                                <div class="mb-3 col-md-6 col-sm-6 col-lg-3">
                                    <label for="id-cep" class="form-label">Cep:</label>
                                    <input type="text" class="form-control" id="id-cep" name="campo-cep" placeholder="">
                                </div>

                                <div class="mb-3">
                                    <label for="id-observação" class="form-label">OBS:</label>
                                    <textarea class="form-control" id="id-observação" name="campo-observação" rows="3"></textarea>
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