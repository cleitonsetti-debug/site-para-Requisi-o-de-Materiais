<?php
include "conexao.php";

if ($_POST) {
    $id =$_POST['id'];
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

    mysqli_query($conexao, "UPDATE `Requisicao_de_Materiais` SET 
        numero_requisicao = '$numero_requisicao',
        data_solicitacao = '$data_solicitacao',
        setor_departamento_solicitante = '$setor_departamento_solicitante',
        nome_solicitante = '$nome_solicitante',
        codigo_produto = '$codigo_produto',
        descricao = '$descricao',
        quantidade = '$quantidade',
        unidade_de_medida = '$unidade_de_medida',
        prazo_entrega = '$prazo_entrega',
        local_entrega = '$local_entrega',
        grau_prioridade = '$grau_propriedade',
        justificativa_pedido = '$justificativa_pedido',
        centro_custo = '$centro_custo'
        WHERE id = $id");

    header("Location: index.php");
    exit();
}

$id =$_GET['id'];
$resultado = mysqli_query($conexao, "SELECT * FROM `Requisicao_de_Materiais` WHERE id = $id");
$materiais = mysqli_fetch_assoc($resultado);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Requisição de Materiais</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container my-5">
        <div class="card shadow-sm">
            <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                <h2 class="h4 mb-0">Editar Requisição de Materiais</h2>
                <a href="index.php" class="btn btn-outline-dark btn-sm">Voltar</a>
            </div>
            <div class="card-body">
                <form method="POST" class="row g-3">
                    <input type="hidden" name="id" value="<?php echo $materiais['id']; ?>">

                    <div class="col-md-4">
                        <label class="form-label font-weight-bold">Número da requisição:</label>
                        <input type="number" class="form-control" name="numero_da_requisicao" value="<?php echo $materiais['numero_requisicao']; ?>" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Data da solicitação:</label>
                        <input type="date" class="form-control" name="data_da_solicitacao" value="<?php echo $materiais['data_solicitacao']; ?>" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Setor ou departamento solicitante:</label>
                        <input type="text" class="form-control" name="setor_ou_departamento_solicitante" value="<?php echo $materiais['setor_departamento_solicitante']; ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Nome do solicitante:</label>
                        <input type="text" class="form-control" name="nome_do_solicitante" value="<?php echo $materiais['nome_solicitante']; ?>" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Código do produto:</label>
                        <input type="number" class="form-control" name="codigo_do_produto" value="<?php echo $materiais['codigo_produto']; ?>" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Quantidade:</label>
                        <input type="number" class="form-control" name="quantidade" value="<?php echo $materiais['quantidade']; ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Descrição:</label>
                        <input type="text" class="form-control" name="descricao" value="<?php echo $materiais['descricao']; ?>" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Unidade de medida:</label>
                        <input type="text" class="form-control" name="unidade_de_medida" value="<?php echo $materiais['unidade_de_medida']; ?>" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Prazo da entrega:</label>
                        <input type="date" class="form-control" name="prazo_da_entrega" value="<?php echo $materiais['prazo_entrega']; ?>" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Local da entrega:</label>
                        <input type="text" class="form-control" name="local_da_entrega" value="<?php echo $materiais['local_entrega']; ?>" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Grau da propriedade:</label>
                        <input type="text" class="form-control" name="grau_da_propriedade" value="<?php echo $materiais['grau_prioridade']; ?>" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Centro de custo:</label>
                        <input type="text" class="form-control" name="centro_de_custo" value="<?php echo $materiais['centro_custo']; ?>" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Justificativa do pedido:</label>
                        <input type="text" class="form-control" name="justificativa_do_pedido" value="<?php echo $materiais['justificativa_pedido']; ?>" required>
                    </div>

                    <div class="col-12 text-end mt-4">
                        <a href="index.php" class="btn btn-secondary me-2">Cancelar</a>
                        <button type="submit" class="btn btn-primary px-4">Salvar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/script/bootstrap.bundle.min.js"></script>
</body>
</html>