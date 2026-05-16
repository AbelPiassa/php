<?php 
class Produto{
    public string $nome;
    public float $preco;

    public function exibirResumo(): string{
        return "Produto: Nome: {$this->nome}, Preço: {$this->preco}";
    }
    
    //metodos com parâmetros
    public function calcularDesconto(float $percentual): float{
        return ($this->preco * $percentual)/100;

    }
}




?>