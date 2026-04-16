<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cálculo de Frete</title>
    
<link rel="stylesheet" href="style.css">

</head>
<body>
    <h2>Sistema de Cálculo de Frete</h2>
    <form action="processa.php" method="POST">
        <label>Nome do Cliente:</label>
        <input type="text" name="nome" required>

        <label>Valor da Compra (R$):</label>
        <input type="number" step="0.01" name="valor_compra" required>

        <label>Peso do Produto (kg):</label>
        <input type="number" step="0.01" name="peso" required>

        <label>Distância (km):</label>
        <input type="number" step="0.1" name="distancia" required>

        <label>Tipo de Produto:</label>
        <select name="tipo_produto">
            <option value="normal">Normal</option>
            <option value="fragil">Frágil</option>
        </select>

        <label>Tipo de Entrega:</label>
        <select name="tipo_entrega">
            <option value="economica">Econômica</option>
            <option value="normal">Normal</option>
            <option value="expressa">Expressa</option>
            <option value="retirada">Retirada</option>
        </select>

        <button type="submit">Calcular Frete</button>
    </form>
</body>
</html>