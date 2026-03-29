<?php

$nome = $_POST["nome"];
$sabor = $_POST["sabor"];
$tamanho = $_POST["tamanho"];
$quantidade = $_POST["quantidade"];

// Verifica se adicionais foram marcados
if(isset($_POST["adicionais"])) {
    $adicionais = $_POST["adicionais"];
} else {
    $adicionais = [];
}
?>

<h4>Dados do Cliente</h4>
<p><strong>Nome:</strong> <?php echo $nome; ?></p>

<h4>Dados do Pedido</h4>
<p><strong>Sabor:</strong> <?php echo $sabor; ?></p>
<p><strong>Tamanho:</strong> <?php echo $tamanho; ?></p>
<p><strong>Quantidade:</strong> <?php echo $quantidade; ?></p>

<p><strong>Adicionais:</strong></p>
<ul>
<?php
if(isset($adicionais)){
    foreach($adicionais as $item){
        echo "<li>$item</li>";
    }
} else {
    echo "<li>Nenhum adicional selecionado</li>";
}
?>