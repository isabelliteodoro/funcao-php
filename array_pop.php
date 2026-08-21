<?php
$carrinho = ["Camiseta <br></br>", "Calça <br></br>", "Tênis <br></br>", "Boné"];

// Remove o último item ("Boné")
$itemRemovido = array_pop($carrinho);

echo "Item removido: " . $itemRemovido . "<br></br>";

print_r($carrinho);
?>