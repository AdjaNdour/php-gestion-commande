<?php
function getProductByLibelle(array $products, string $value): int {
    foreach ($products as $index => $product) {
        if (strtolower(trim($product["libelle"])) === strtolower(trim($value))) {
            return $index;
        }
    }
    return -1;
}
