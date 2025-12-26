<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Coletar dados do formulário
    $nome = htmlspecialchars($_POST['nome']);
    $telefone = htmlspecialchars($_POST['telefone']);
    $endereco = htmlspecialchars($_POST['endereco']);
    $tipo_pedido = htmlspecialchars($_POST['tipo_pedido']);
    $pagamento = htmlspecialchars($_POST['pagamento']);
    $observacoes = htmlspecialchars($_POST['observacoes']);
    $detalhesPedido = json_decode($_POST['detalhesPedido'], true);
    $totalPedido = floatval($_POST['totalPedido']);
    
    // Configurar dados para email
    $to = "contato@betospizzaria.com"; // Altere para o email da pizzaria
    $subject = "Novo Pedido - Beto's Pizzaria";
    
    // Construir mensagem do email
    $message = "========================================\n";
    $message .= "NOVO PEDIDO - BETO'S PIZZARIA\n";
    $message .= "========================================\n\n";
    
    $message .= "INFORMAÇÕES DO CLIENTE:\n";
    $message .= "Nome: $nome\n";
    $message .= "Telefone: $telefone\n";
    $message .= "Endereço: $endereco\n";
    $message .= "Tipo de pedido: " . ($tipo_pedido == 'entrega' ? 'Entrega' : 'Retirada') . "\n";
    $message .= "Forma de pagamento: " . ucfirst($pagamento) . "\n";
    $message .= "Observações: " . ($observacoes ? $observacoes : 'Nenhuma') . "\n\n";
    
    $message .= "ITENS DO PEDIDO:\n";
    $message .= "========================================\n";
    
    $subtotal = 0;
    foreach ($detalhesPedido as $item) {
        $itemTotal = $item['preco'] * $item['quantidade'];
        $subtotal += $itemTotal;
        
        $message .= "{$item['quantidade']}x {$item['nome']}\n";
        if (isset($item['tamanho']) && $item['tamanho']) {
            $message .= "  Tamanho: {$item['tamanho']}\n";
        }
        if (isset($item['observacao']) && $item['observacao']) {
            $message .= "  Obs: {$item['observacao']}\n";
        }
        $message .= "  R$ " . number_format($itemTotal, 2, ',', '.') . "\n\n";
    }
    
    $taxaEntrega = $tipo_pedido == 'entrega' ? 5 : 0;
    
    $message .= "========================================\n";
    $message .= "SUBTOTAL: R$ " . number_format($subtotal, 2, ',', '.') . "\n";
    $message .= "TAXA DE ENTREGA: R$ " . number_format($taxaEntrega, 2, ',', '.') . "\n";
    $message .= "TOTAL: R$ " . number_format($totalPedido, 2, ',', '.') . "\n";
    $message .= "========================================\n\n";
    
    $message .= "Data/Hora: " . date('d/m/Y H:i:s') . "\n";
    
    // Cabeçalhos do email
    $headers = "From: pedidos@betospizzaria.com\r\n";
    $headers .= "Reply-To: $telefone\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    
    // Tentar enviar o email
    $emailSent = mail($to, $subject, $message, $headers);
    
    // Preparar resposta para o cliente
    if ($emailSent) {
        // Email enviado com sucesso
        
        // Também preparar mensagem para WhatsApp
        $whatsappMessage = urlencode("*NOVO PEDIDO RECEBIDO VIA SITE*\n\nCliente: $nome\nTelefone: $telefone\nEndereço: $endereco\nTotal: R$ " . number_format($totalPedido, 2, ',', '.') . "\n\nVerifique o email para detalhes completos.");
        $whatsappURL = "https://wa.me/5511999999999?text=$whatsappMessage";
        
        // Retornar sucesso
        echo json_encode([
            'success' => true,
            'message' => 'Pedido enviado com sucesso! Em breve entraremos em contato para confirmar.',
            'whatsapp_url' => $whatsappURL
        ]);
    } else {
        // Falha no envio do email
        echo json_encode([
            'success' => false,
            'message' => 'Ocorreu um erro ao enviar seu pedido. Por favor, tente novamente ou entre em contato diretamente pelo WhatsApp.'
        ]);
    }
} else {
    // Método de requisição inválido
    echo json_encode([
        'success' => false,
        'message' => 'Método de requisição inválido.'
    ]);
}
?>