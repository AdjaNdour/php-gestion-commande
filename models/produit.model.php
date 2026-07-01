<?php
$products = [
    0 => ['ref' => 'REF001', 'libelle' => 'lib1', 'prix' => 2000, 'quantite' => 12],
    1 => ['ref' => 'REF002', 'libelle' => 'lib2', 'prix' => 500, 'quantite' => 2],
];
$productsArchived = [];

function ajouterProduit(array $newProduct, array &$products): void {
    $products[] = $newProduct;
}

function genererReference(array $products): string {
    $max = 0;
    foreach ($products as $p) {
        if (preg_match('/REF(\d+)/', $p['ref'], $matches)) {
            $num = (int)$matches[1];
            if ($num > $max) {
                $max = $num;
            }
        }
    }
    if (isset($GLOBALS['productsArchived'])) {
        foreach ($GLOBALS['productsArchived'] as $p) {
            if (preg_match('/REF(\d+)/', $p['ref'], $matches)) {
                $num = (int)$matches[1];
                if ($num > $max) {
                    $max = $num;
                }
            }
        }
    }
    $taille = $max + 1;
    if ($taille <= 9) {
        $ref = "REF00";
    } elseif ($taille <= 99) {
        $ref = "REF0";
    } else {
        $ref = "REF";
    }
    return $ref . $taille;
}

function supprimerProduit(int $index, array &$products): array {
    return array_splice($products, $index, 1)[0];
}

