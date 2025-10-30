<?php

class CalculadoraDePreco
{
    private $servicoCotacao;

    public function __construct($servicoCotacao)
    {
        $this->servicoCotacao = $servicoCotacao;
    }

    public function calcularPrecoEmReais(float $precoEmDolar): float
    {
        $cotacao = $this->servicoCotacao->getCotacaoDolar();
        return $precoEmDolar * $cotacao;
    }
}

class ServicoDeCotacao
{

    //valor definido para simular uma api de cotação;
    public function getCotacaoDolar(): float
    {   
        // valor dolar atual;
        return 5.38;
    }
}

echo "--- Testando ---\n";

// Criando o mocker
$mocker = new ServicoDeCotacao();

// Criando calculadora
$calculadora = new CalculadoraDePreco($mocker);

// Defina o preço do produto em dólar
$precoDolar = 10.00;

$precoFinal = $calculadora->calcularPrecoEmReais($precoDolar);

echo "Preço em Dólar: $10.00\n";
echo "Preço Final em Reais: R$ $precoFinal\n";

if ($precoFinal == 53.8) {
    echo "Teste passou!\n";
} else {
    echo "Teste falhou!\n";
}
