
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $valor_compra = (float)$_POST['valor_compra'];
    $peso = (float)$_POST['peso'];
    $distancia = (float)$_POST['distancia'];
    $tipo_produto = $_POST['tipo_produto'];
    $tipo_entrega = $_POST['tipo_entrega'];

    // Variáveis de cálculo
    $base = 0;
    $taxa_distancia = 0;
    $extra_km = 0;
    $taxa_fragil = 0;
    $prazo = "";

    // 1. Regra de Distância Extra (> 200km) [cite: 29]
    if ($distancia > 200) {
        $extra_km = ($distancia - 200) * 1;
    }

    // 2. Regra de Produto Frágil [cite: 30]
    if ($tipo_produto == "fragil") {
        $taxa_fragil = 15;
    }

    // 3. Switch Case para Tipo de Entrega [cite: 3, 11-27]
    switch ($tipo_entrega) {
        case "economica":
            $base = ($peso <= 5) ? 10 : 20; // [cite: 13, 14]
            if ($distancia > 100) $taxa_distancia = 10; // [cite: 15]
            
            // Prazos Econômica [cite: 16]
            if ($distancia <= 50) $prazo = "3 dias";
            elseif ($distancia <= 200) $prazo = "5 dias";
            else $prazo = "8 dias";
            break;

        case "normal":
            if ($peso <= 5) $base = 20; // [cite: 18]
            elseif ($peso <= 10) $base = 35; // [cite: 19]
            else $base = 50; // [cite: 20]
            
            if ($distancia > 100) $taxa_distancia = 15; // [cite: 21]
            $prazo = ($distancia <= 50) ? "2 dias" : (($distancia <= 200) ? "4 dias" : "6 dias"); // [cite: 22]
            break;

        case "expressa":
            $base = 50; // [cite: 24]
            if ($peso > 10) $base += 20; // [cite: 25]
            if ($distancia > 100) $taxa_distancia = 20; // [cite: 26]
            $prazo = ($distancia <= 100) ? "1 dia" : "2 dias"; // [cite: 27]
            break;

        case "retirada":
            $base = 0;
            $prazo = "Imediato";
            break;
    }

    $soma_total = $base + $taxa_distancia + $taxa_fragil + $extra_km;
    
    // 4. Regra de Frete Grátis (> R$500) [cite: 31]
    $valor_final = ($valor_compra > 500) ? 0 : $soma_total;
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Nota Fiscal de Frete</title>
    
<link rel="stylesheet" href="processa.css">

</head>
<body>
    <div class="nota">
        <h3>NOTA FISCAL DE FRETE</h3>
        <p><strong>Cliente:</strong> <?= htmlspecialchars($nome) ?></p>
        <p><strong>Valor Compra:</strong> R$ <?= number_format($valor_compra, 2, ',', '.') ?></p>
        <hr>
        <p class="etapa">Base: R$ <?= number_format($base, 2, ',', '.') ?></p>
        <p class="etapa">Taxa Distância (>100km): R$ <?= number_format($taxa_distancia, 2, ',', '.') ?></p>
        <p class="etapa">Taxa Frágil: R$ <?= number_format($taxa_fragil, 2, ',', '.') ?></p>
        <p class="etapa">Extra KM (>200km): R$ <?= number_format($extra_km, 2, ',', '.') ?></p>
        
        <p><strong>Soma Total:</strong> R$ <?= number_format($soma_total, 2, ',', '.') ?></p>
        
        <?php if ($valor_compra > 500): ?>
            <p style="color: green; font-weight: bold;">FRETE GRÁTIS APLICADO!</p>
        <?php endif; ?>

        <p class="total">VALOR FINAL: R$ <?= number_format($valor_final, 2, ',', '.') ?></p>
        <p><strong>Prazo estimado:</strong> <?= $prazo ?></p>
        <br>
        <button onclick="window.history.back()">Voltar</button>
    </div>
</body>
</html>
<?php } ?>