<?php
function listerProduits(array $products): void {
    foreach ($products as $product) {
        echo "Réf: " . $product['ref'] . " | Libellé: " . $product['libelle'] . " | Prix: " . $product['prix'] . " | Quantité: " . $product['quantite'] . "\n";
    }
}
