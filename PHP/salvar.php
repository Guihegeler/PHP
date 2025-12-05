<?php
include "conexao.php";

$sql = "INSERT INTO os (
    os_numero, data, situacao, solicitante, area,
    nome_cliente, telefone, endereco, bairro, cidade, uf, cep,
    local_equip, justificativa, defeito, observacoes,
    hora_inicio, hora_termino, atividade, tecnico, tempo_total
) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "sssssssssssssssssssss",
    $_POST['os_numero'],
    $_POST['data'],
    $_POST['situacao'],
    $_POST['solicitante'],
    $_POST['area'],

    $_POST['nome_cliente'],
    $_POST['telefone'],
    $_POST['endereco'],
    $_POST['bairro'],
    $_POST['cidade'],
    $_POST['uf'],
    $_POST['cep'],

    $_POST['local_equip'],
    $_POST['justificativa'],
    $_POST['defeito'],
    $_POST['observacoes'],

    $_POST['hora_inicio'],
    $_POST['hora_termino'],
    $_POST['atividade'],
    $_POST['tecnico'],
    $_POST['tempo_total']
);

if($stmt->execute()){
    echo "<h2>Dados salvos com sucesso!</h2>";
    echo "<a href='index.php'>Voltar</a>";
} else {
    echo "Erro: " . $stmt->error;
}
?>
