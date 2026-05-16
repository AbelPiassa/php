<?php 

require_once('Cliente.php'); // sempre importa arquivos das classes utilizadas
$cliente = new Cliente("Abel", "abel@email.com");
//$cliente ->nome ="Abel";
//$cliente ->email = "abel@email.com";


echo $cliente->nome;

require_once('Produto.php'); // importando a class

$prod = new Produto();
$prod->nome = "Seda - pacote";
$prod->preco = 3.5;


echo "<p>{$prod->exibirResumo()} </p>";
echo "<p>Desconto: {$prod->calcularDesconto(10)}";


?>