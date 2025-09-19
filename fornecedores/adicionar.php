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

                                <div class="col-6">
                                    <label for="id-" class="form-label">Nome:</label>
                                    <input type="text" class="form-control" id="id-" name="campo-nome" placeholder="">
                                </div>

                                <div class="col-6">
                                    <label for="id=" class="form-label">Email:</label>
                                    <input type="email" class="form-control" id="id-" name="campo-email" placeholder="">
                                </div>

                                <div class="col-3">
                                    <label for="id=" class="form-label">Cnpj:</label>
                                    <input type="text" class="form-control" id="id-" name="campo-cnpj" placeholder="">
                                </div>

                                <div class="col-3">
                                    <label for="id=" class="form-label">Telefone:</label>
                                    <input type="text" class="form-control" id="id-" name="campo-telefone" placeholder="">
                                </div>

                                <div class="col-3">
                                    <label for="id=" class="form-label">Whatsapp:</label>
                                    <input type="text" class="form-control" id="id-" name="campo-whats" placeholder="">
                                </div>

                                <div class="col 3">
                                    <label for="id-" class="form-label">Instagram:</label>
                                    <input type="text" class="form-control" id="id-" name="campo-insta" placeholder="">
                                </div>

                                <div class="col-5">
                                    <label for="id-" class="form-label">Rua:</label>
                                    <input type="text" class="form-control" id="id-" name="campo-rua" placeholder="">
                                </div>

                                <div class="col-2">
                                    <label for="id=" class="form-label">Número:</label>
                                    <input type="number" class="form-control" id="id-" name="campo-numero" placeholder="">
                                </div>

                                <div class="col-5">
                                    <label for="id-" class="form-label">Complemento:</label>
                                    <input type="text" class="form-control" id="id-" name="campo-complemento" placeholder="">
                                </div>

                                <div class="col-4">
                                    <label for="id-" class="form-label">Bairro:</label>
                                    <input type="text" class="form-control" id="id-" name="campo-bairro" placeholder="">
                                </div>

                                <div class="col-4">
                                    <label for="id-" class="form-label">Cidade:</label>
                                    <input type="text" class="form-control" id="id-" name="campo-cidade" placeholder="">
                                </div>

                                <div class="col-4">
                                    <label for="id=" class="form-label">Cep:</label>
                                    <input type="text" class="form-control" id="id-" name="campo-cep" placeholder="">
                                </div>

                                <div class="col">
                                    <label for="id=estado" class="form-label">Estado:</label>
                                    <select type="text" class="form-control" id="id-estado" name="campo-estado">
                                        <option value="">Selecione</option>
                                        <option value="">Selecione</option>
                                        <option value="AC">Acre</option>
                                        <option value="AL">Alagoas</option>
                                        <option value="AP">Amapá</option>
                                        <option value="AM">Amazonas</option>
                                        <option value="BA">Bahia</option>
                                        <option value="CE">Ceará</option>
                                        <option value="DF">Distrito Federal</option>
                                        <option value="ES">Espirito Santo</option>
                                        <option value="GO">Goiás</option>
                                        <option value="MA">Maranhão</option>
                                        <option value="MS">Mato Grosso do Sul</option>
                                        <option value="MT">Mato Grosso</option>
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

                                <div class="col">
                                    <label for="id-data" class="form-label">Data de fundação:</label>
                                    <input type="date" class="form-control" id="id-" name="campo-data" placeholder="">
                                </div>

                                <div class="mb-3">
                                    <label for="id-" class="form-label">Descrição:</label>
                                    <textarea class="form-control" id="id-" name="campo-descricao" rows="3"></textarea>
                                </div>

                                <div>
                                    <div class="mb-3 text-center">
                                        <button type="submit" class="btn btn-success">Gravar</button>
                                        <a href="../fornecedores/" class="btn btn-primary">Voltar</a>
                                    </div>

                                </div>
                            </div>
                        </form>
                    </div>