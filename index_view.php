<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Caderneta - Controle de Fiado</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <h1>💰 Caderneta - Vendas à Prazo</h1>

    <?php if ($mensagem): ?>
        <div class="mensagem <?php echo $mensagem_tipo; ?>"><?php echo $mensagem; ?></div>
    <?php endif; ?>

    <hr>

    <h2>➕ Registrar Nova Dívida</h2>
    <form action="index.php" method="POST">
        <input type="hidden" name="acao" value="registrar_venda">
        
        <div class="form-group-inline">
            <div>
                <label for="cliente_id">Cliente:</label>
                <select id="cliente_id" name="cliente_id" required>
                    <?php if (empty($clientes)): ?>
                        <option value="">Nenhum cliente cadastrado</option>
                    <?php else: ?>
                        <?php foreach ($clientes as $cliente): ?>
                            <option value="<?php echo $cliente['id']; ?>"><?php echo htmlspecialchars($cliente['nome']); ?></option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
            <div>
                <label for="data_venda">Data da Venda:</label>
                <input type="date" id="data_venda" name="data_venda" value="<?php echo date('Y-m-d'); ?>" required>
            </div>
            <div>
                <label for="valor">Valor Total:</label>
                <input type="number" id="valor" name="valor" step="0.01" required>
            </div>
        </div>
        
        <div>
            <label for="descricao_item">Descrição do Item/Venda:</label>
            <input type="text" id="descricao_item" name="descricao_item" required>
        </div>
        
        <input type="submit" value="Registrar Fiado" class="btn-primary">
    </form>

    <hr>

    <h2>📉 Dívidas Pendentes</h2>

    <form action="index.php" method="GET" class="action-form" style="margin-bottom: 20px;">
        <label for="cliente_id_filtro">Filtrar por Cliente:</label>
        <select id="cliente_id_filtro" name="cliente_id" onchange="this.form.submit()">
            <option value="0">--- Todos os Clientes ---</option>
            <?php foreach ($clientes as $cliente): ?>
                <option value="<?php echo $cliente['id']; ?>" <?php echo ($cliente_filtro == $cliente['id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($cliente['nome']); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if ($cliente_filtro > 0): ?>
            <a href="index.php" class="link-btn" style="background-color: #f39c12;">Limpar Filtro</a>
        <?php endif; ?>
    </form>
    
    <?php if (empty($dividas)): ?>
        <p>Não há dívidas pendentes <?php echo ($cliente_filtro > 0) ? 'para o cliente selecionado' : 'no momento'; ?>.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Data</th>
                    <th>Descrição</th>
                    <th>Valor Original</th>
                    <th>Valor Pendente</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($dividas as $divida): ?>
                    <tr>
                        <td><?php echo $divida['id']; ?></td>
                        <td><?php echo htmlspecialchars($divida['nome_cliente']); ?></td>
                        <td><?php echo date('d/m/Y', strtotime($divida['data_venda'])); ?></td>
                        <td><?php echo htmlspecialchars($divida['descricao_item']); ?></td>
                        <td>R$ <?php echo number_format($divida['valor_original'], 2, ',', '.'); ?></td>
                        
                        <td>
                            <form action="index.php" method="POST" class="action-form">
                                <input type="hidden" name="acao" value="editar_valor">
                                <input type="hidden" name="id" value="<?php echo $divida['id']; ?>">
                                <input type="number" name="valor_pendente" value="<?php echo $divida['valor_pendente']; ?>" step="0.01" style="width: 80px;" required>
                                <input type="submit" value="✏️ Salvar" class="btn-action">
                            </form>
                        </td>

                        <td>
                            <a href="index.php?acao=marcar_paga&id=<?php echo $divida['id']; ?>&cliente_id=<?php echo $cliente_filtro; ?>" 
                               class="link-btn btn-delete" 
                               onclick="return confirm('Tem certeza que deseja marcar esta dívida como PAGA (Valor R$ <?php echo number_format($divida['valor_pendente'], 2, ',', '.'); ?>)?');">Pagar Total</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

</div>
</body>
</html>