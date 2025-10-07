<?php
require_once 'funcoes.php';
$resultado = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $distancia = floatval($_POST['distancia']);
    $precoCombustivel = floatval($_POST['precoCombustivel']);
    $consumoMedio = floatval($_POST['consumoMedio']);
    $numPedagios = intval($_POST['numPedagios']);
    $custoPedagio = floatval($_POST['custoPedagio']);
    if ($distancia > 0 && $precoCombustivel > 0 && $consumoMedio > 0 && $numPedagios >= 0 && $custoPedagio >= 0) {
        $resultado = calcularCustoViagem($distancia, $precoCombustivel, $consumoMedio, $numPedagios, $custoPedagio);
    } else {
        echo "Por favor, insira valores .<br>";
    }
}
?>
<h2>Calculadora de Custo de Viagem</h2>
<form method="post">
    Distância da viagem (km): <input type="number" step="0.1" name="distancia" required><br>
    Preço do combustível por litro: <input type="number" step="0.01" name="precoCombustivel" required><br>
    Consumo médio do veículo (km/l): <input type="number" step="0.1" name="consumoMedio" required><br>
    Número de pedágios: <input type="number" name="numPedagios" min="0" required><br>
    Custo médio por pedágio: <input type="number" step="0.01" name="custoPedagio" required><br>
    <button type="submit">Calcular</button>
</form>
<?php
if ($resultado !== null) {
    echo "<h3>Resultado:</h3>";
    echo "Litros de combustível necessários: " . number_format($resultado['litros'], 2) . " L<br>";
    echo "Custo total do combustível: R$ " . number_format($resultado['custoCombustivel'], 2) . "<br>";
    echo "Custo total dos pedágios: R$ " . number_format($resultado['custoPedagios'], 2) . "<br>";
    echo "<strong>Custo total da viagem: R$ " . number_format($resultado['custoTotal'], 2) . "</strong><br>";
}
?>