<?php
function saveProduct(): void {
    global $products;
    do {
        $errors = [];
        $libelle = saisie("Entrez le libellé : ");
        required($libelle, $errors, "Le libellé est obligatoire", "libelle");
        unique($products, $libelle, $errors, "Ce libellé existe déjà", "libelle");
        
        $prixStr = saisie("Entrez le prix : ");
        required($prixStr, $errors, "Le prix est obligatoire", "prix");
        if (!isset($errors['prix'])) {
            positive($prixStr, $errors, "Le prix doit être positif", "prix");
        }
        
        $quantiteStr = saisie("Entrez la quantité : ");
        required($quantiteStr, $errors, "La quantité est obligatoire", "quantite");
        if (!isset($errors['quantite'])) {
            positive($quantiteStr, $errors, "La quantité doit être positive", "quantite");
        }
        
        if (count($errors) > 0) {
            showError($errors);
        }
    } while (count($errors) !== 0);
    
    $newProduct = [
        "ref" => genererReference($products),
        "libelle" => $libelle,
        "prix" => floatval($prixStr),
        "quantite" => intval($quantiteStr),
    ];
    ajouterProduit($newProduct, $products);
}

function archiverProduit(): void {
    global $productsArchived, $products;
    $value = saisie("Entrez le libellé du produit à archiver : ");
    $indexArchived = getProductByLibelle($products, $value);
    if ($indexArchived !== -1) {
        $productArchived = supprimerProduit($indexArchived, $products);
        $productsArchived[] = $productArchived;
        echo "Produit archivé avec succès.\n";
    } else {
        echo "Produit non trouvé.\n";
    }
}

