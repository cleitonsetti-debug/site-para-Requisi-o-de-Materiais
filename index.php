<?php
include "conexao.php";

if ($_POST) {
    $numero_requisicao =$_POST["numero_da_requisicao"];
    $data_solicitacao =$_POST["data_da_solicitacao"];
    $setor_departamento_solicitante =$_POST["setor_ou_departamento_solicitante"];
    $nome_solicitante =$_POST["nome_do_solicitante"];
    $codigo_produto =$_POST["codigo_do_produto"];
    $descricao =$_POST["descricao"];
    $quantidade =$_POST["quantidade"];
    $unidade_de_medida =$_POST["unidade_de_medida"];
    $prazo_entrega =$_POST["prazo_da_entrega"];
    $local_entrega =$_POST["local_da_entrega"]; 
    $grau_propriedade =$_POST["grau_da_propriedade"]; 
    $justificativa_pedido =$_POST["justificativa_do_pedido"];
    $centro_custo =$_POST["centro_de_custo"];

    $sql = "INSERT INTO `Requisicao_de_Materiais` 
    (numero_requisicao, data_solicitacao, setor_departamento_solicitante, nome_solicitante, codigo_produto, descricao, quantidade, unidade_de_medida, prazo_entrega, local_entrega, grau_prioridade, justificativa_pedido, centro_custo)
    VALUES 
    ('$numero_requisicao', '$data_solicitacao', '$setor_departamento_solicitante', '$nome_solicitante', '$codigo_produto', '$descricao', '$quantidade', '$unidade_de_medida', '$prazo_entrega', '$local_entrega', '$grau_propriedade', '$justificativa_pedido', '$centro_custo')";

    mysqli_query($conexao,$sql);

    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>requisição de materiais</title>
    <link rel="icon" type="image/png" href="https://webmaissistemas.com.br/requisicao-de-materiais-para-producao/images/agilize-a-gestao-de-seus-materiais.svg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container my-4">
        
        <div class="card shadow-sm mb-5">
            <div class="card-header bg-primary text-white">
                <h2 class="h4 mb-0">Requisição de Materiais</h2>
            </div>
            <div class="card-body">
                <form id="formmateriais" action="index.php" method="POST" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label font-weight-bold">Número da requisição:</label>
                        <input type="number" class="form-control" name="numero_da_requisicao" id="numero_requisicao" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Data da solicitação:</label>
                        <input type="date" class="form-control" name="data_da_solicitacao" id="data_solicitacao" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Setor ou departamento solicitante:</label>
                        <input type="text" class="form-control" name="setor_ou_departamento_solicitante" id="setor_departamento_solicitante" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Nome do solicitante:</label>
                        <input type="text" class="form-control" name="nome_do_solicitante" id="nome_solicitante" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Código do produto:</label>
                        <input type="number" class="form-control" name="codigo_do_produto" id="codigo_produto" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Quantidade:</label>
                        <input type="number" class="form-control" name="quantidade" id="quantidade" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Descrição:</label>
                        <input type="text" class="form-control" name="descricao" id="descricao" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Unidade de medida:</label>
                        <input type="text" class="form-control" name="unidade_de_medida" id="unidade_de_medida" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Prazo da entrega:</label>
                        <input type="date" class="form-control" name="prazo_da_entrega" id="prazo_entrega" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Local da entrega:</label>
                        <input type="text" class="form-control" name="local_da_entrega" id="local_entrega" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Grau da propriedade:</label>
                        <input type="text" class="form-control" name="grau_da_propriedade" id="grau_propriedade" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Centro de custo:</label>
                        <input type="text" class="form-control" name="centro_de_custo" id="centro_custo" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Justificativa do pedido:</label>
                        <input type="text" class="form-control" name="justificativa_do_pedido" id="justificativa_pedido" required>
                    </div>

                    <div class="col-12 text-end mt-3">
                        <button type="submit" class="btn btn-success px-4">Enviar</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-secondary text-white">
                <h2 class="h4 mb-0">Materiais Cadastrados</h2>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Nº Req.</th>
                                <th>Data</th>
                                <th>Setor</th>
                                <th>Solicitante</th>
                                <th>Cód. Prod.</th>
                                <th>Descrição</th>
                                <th>Qtd.</th>
                                <th>Unid.</th>
                                <th>Prazo</th>
                                <th>Local</th>
                                <th>Grau</th>
                                <th>Justificativa</th>
                                <th>Centro Custo</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                            $resultado = mysqli_query($conexao, "SELECT * FROM `Requisicao_de_Materiais` ORDER BY id");

                            if ($resultado && mysqli_num_rows($resultado) > 0) {
                                while ($materiais = mysqli_fetch_assoc($resultado)) {
                                    echo "<tr>";
                                    echo "<td>" . $materiais['id'] . "</td>";
                                    echo "<td>" . $materiais['numero_requisicao'] . "</td>";
                                    echo "<td>" . $materiais['data_solicitacao'] . "</td>";
                                    echo "<td>" . $materiais['setor_departamento_solicitante'] . "</td>";
                                    echo "<td>" . $materiais['nome_solicitante'] . "</td>";
                                    echo "<td>" . $materiais['codigo_produto'] . "</td>";
                                    echo "<td>" . $materiais['descricao'] . "</td>";
                                    echo "<td>" . $materiais['quantidade'] . "</td>";
                                    echo "<td>" . $materiais['unidade_de_medida'] . "</td>";
                                    echo "<td>" . $materiais['prazo_entrega'] . "</td>";
                                    echo "<td>" . $materiais['local_entrega'] . "</td>";
                                    echo "<td>" . $materiais['grau_prioridade'] . "</td>";
                                    echo "<td>" . $materiais['justificativa_pedido'] . "</td>";
                                    echo "<td>" . $materiais['centro_custo'] . "</td>";
                                    echo "<td>";
                                    echo "<a href='editar.php?id=" . $materiais['id'] . "' class='btn btn-sm btn-warning me-1'>Editar</a>";
                                    echo "<a href='excluir.php?id=" . $materiais['id'] . "' class='btn btn-sm btn-danger' onclick=\"return confirmarExclusao()\">Excluir</a>";
                                    echo "</td>";
                                    echo "</tr>";
                                }
                            }
                        ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/script/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>