<?php
include 'conexao.php';

$mensagem = "";
$mensagem_tipo = "";

// Função para obter todos os clientes
function getClientes($conexao) {
    $sql = "
        -- Insira aqui a consulta SQL para selecionar todos os clientes (id e nome)
    ";
    $resultado = mysqli_query($conexao, $sql);
    return mysqli_fetch_all($resultado, MYSQLI_ASSOC);
}

// 1. REGISTRAR NOVA VENDA A PRAZO (CREATE)
if (isset($_POST['acao']) && $_POST['acao'] == 'registrar_venda') {
    $cliente_id = (int)$_POST['cliente_id'];
    $data_venda = mysqli_real_escape_string($conexao, $_POST['data_venda']);
    $valor = (float)$_POST['valor'];
    $descricao_item = mysqli_real_escape_string($conexao, $_POST['descricao_item']);

    // O valor pendente inicial é igual ao valor original
    $sql_insert = "
        -- Insira aqui a consulta SQL para adicionar uma nova dívida/venda a prazo
    ";

    if (mysqli_query($conexao, $sql_insert)) {
        $mensagem = "Venda a prazo registrada com sucesso!";
        $mensagem_tipo = "success";
    } else {
        $mensagem = "Erro ao registrar venda: " . mysqli_error($conexao);
        $mensagem_tipo = "error";
    }
}

// 2. MARCAR DÍVIDA COMO PAGA (UPDATE STATUS)
if (isset($_GET['acao']) && $_GET['acao'] == 'marcar_paga' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Deve atualizar o status para 'paga' e valor_pendente para 0.00
    $sql_update_paga = "
        -- Insira aqui a consulta SQL para marcar a dívida como paga e zerar o valor pendente
    ";

    if (mysqli_query($conexao, $sql_update_paga)) {
        $mensagem = "Dívida ID $id marcada como PAGA!";
        $mensagem_tipo = "success";
    } else {
        $mensagem = "Erro ao marcar como paga: " . mysqli_error($conexao);
        $mensagem_tipo = "error";
    }
}

// 3. EDITAR VALOR PENDENTE (UPDATE PARCIAL)
if (isset($_POST['acao']) && $_POST['acao'] == 'editar_valor') {
    $id = (int)$_POST['id'];
    $novo_valor_pendente = (float)$_POST['valor_pendente'];

    // Determina o novo status: 'paga' se o valor pendente for 0 ou menos, senão 'pendente'
    $novo_status = ($novo_valor_pendente <= 0.00) ? 'paga' : 'pendente';

    // Deve atualizar o valor_pendente e o status
    $sql_update_valor = "
        -- Insira aqui a consulta SQL para atualizar o valor pendente e o status
    ";

    if (mysqli_query($conexao, $sql_update_valor)) {
        $mensagem = "Valor pendente da dívida ID **$id** atualizado!";
        $mensagem_tipo = "success";
    } else {
        $mensagem = "Erro ao atualizar valor: " . mysqli_error($conexao);
        $mensagem_tipo = "error";
    }
}


// --- 5. VISUALIZAR LISTA DE DÍVIDAS (READ) ---
$cliente_filtro = isset($_GET['cliente_id']) ? (int)$_GET['cliente_id'] : 0;
$filtro_sql = ($cliente_filtro > 0) ? " AND d.cliente_id = $cliente_filtro" : "";

// Deve usar JOIN na tabela 'clientes' para mostrar o nome.
// Deve filtrar por status = 'pendente'
$sql_select_dividas = "
    -- Insira aqui a consulta SQL para selecionar as dívidas PENDENTES (status = 'pendente').
    -- Deve incluir o nome do cliente usando JOIN na tabela 'clientes'.
    -- Use a variável $filtro_sql para filtrar por cliente.
";

$resultado_dividas = mysqli_query($conexao, $sql_select_dividas);
$dividas = mysqli_fetch_all($resultado_dividas, MYSQLI_ASSOC);
$clientes = getClientes($conexao);

// Inclui a parte HTML/Visualização
require_once 'index_view.php';

mysqli_close($conexao);