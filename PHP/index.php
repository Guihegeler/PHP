<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Ordem de Serviços</title>

<style>
    body {
        font-family: Arial, sans-serif;
        margin: 40px;
    }

    h2 {
        text-align: center;
        margin-bottom: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 25px;
        font-size: 14px;
    }

    th {
        background-color: #1b8f4c;
        color: #fff;
        padding: 6px;
        border: 1px solid #000;
        text-align: center;
    }

    td {
        border: 1px solid #000;
        padding: 6px;
        vertical-align: top;
    }

    input[type="text"],
    input[type="date"],
    textarea {
        width: 100%;
        padding: 5px;
        box-sizing: border-box;
        border: none;
        font-size: 14px;
        outline: none;
    }

    textarea {
        resize: none;
        height: 60px;
    }

    .textarea-grande {
        height: 120px !important;
    }

    .assinatura {
        width: 45%;
        text-align: center;
        margin-top: 30px;
        display: inline-block;
    }
</style>

</head>
<body>

<h2>Ordem de Serviços</h2>

<table>
    <tr><th colspan="6">Ordem de serviço</th></tr>

    <tr>
        <td style="width: 10%"><b>OS:</b></td>
        <td style="width: 20%"></td>
        <td style="width: 10%"><b>Data:</b></td>
        <td style="width: 20%"><input type="date"></td>
        <td style="width: 10%"><b>Situação:</b></td>
        <td style="width: 30%">(Uso exclusivo dos técnicos)</td>
    </tr>

    <tr>
        <td><b>Solicitante:</b></td>
        <td colspan="2"></td>
        <td><b>Área:</b></td>
        <td colspan="2"></td>
    </tr>
</table>

<table>
    <tr><th colspan="6">Dados do cliente</th></tr>

    <tr>
        <td style="width: 15%"><b>Nome</b></td>
        <td colspan="5"><input type="text"></td>
    </tr>

    <tr>
        <td><b>Telefone</b></td>
        <td style="width: 25%"><input type="text"></td>
        <td style="width: 10%"></td>
        <td style="width: 20%"></td>
        <td style="width: 10%"></td>
        <td></td>
    </tr>

    <tr>
        <td><b>Endereço</b></td>
        <td colspan="5"><input type="text"></td>
    </tr>

    <tr>
        <td><b>Bairro</b></td>
        <td><input type="text"></td>
        <td><b>Cidade</b></td>
        <td><input type="text"></td>
        <td><b>UF</b></td>
        <td><input type="text" maxlength="2"></td>
    </tr>

    <tr>
        <td><b>CEP</b></td>
        <td colspan="5"><input type="text"></td>
    </tr>
</table>

<table>
    <tr><th colspan="6">Equipamento</th></tr>

    <tr>
        <td style="width: 20%"><b>Local/Equipamentos:</b></td>
        <td colspan="5">
            <textarea></textarea>
        </td>
    </tr>

    <tr>
        <td><b>Justificativa:</b></td>
        <td colspan="5">
            <textarea></textarea>
        </td>
    </tr>

    <tr>
        <td><b>Defeito/ Problema/ Manutenção:</b></td>
        <td colspan="5">
            <textarea class="textarea-grande"></textarea>
        </td>
    </tr>

    <tr>
        <td><b>Observações:</b></td>
        <td colspan="5"><textarea></textarea></td>
    </tr>
</table>

<table>
    <tr><th colspan="5">Serviços</th></tr>

    <tr>
        <td><b>Hora Início</b></td>
        <td><b>Hora Término</b></td>
        <td><b>Atividade</b></td>
        <td><b>Técnico</b></td>
        <td><b>Tempo Total</b></td>
    </tr>

    <tr>
        <td><input type="text"></td>
        <td><input type="text"></td>
        <td><input type="text"></td>
        <td><input type="text"></td>
        <td><input type="text"></td>
    </tr>

    <tr>
        <td><input type="text"></td>
        <td><input type="text"></td>
        <td><input type="text"></td>
        <td><input type="text"></td>
        <td><input type="text"></td>
    </tr>
</table>

<div class="assinatura">
    ____________________________________ <br>
    Técnicos Executores
</div>

<div class="assinatura" style="float: right;">
    ____________________________________ 
</div>

<p style="text-align:center; margin-top: 50px;">
    <b>Email para envio:</b> empresa@empresa.com.br
</p>

</body>
</html>
