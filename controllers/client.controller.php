<?php
function saveClient(): void {
    global $clients;
    do {
        $errors = [];
        $nomPrenom = saisie("Entrez le nom complet (nom et prénom) : ");
        required($nomPrenom, $errors, "Le nom et prénom est obligatoire", "nomPrenom");
        
        $tel = saisie("Entrez le téléphone : ");
        required($tel, $errors, "Le téléphone est obligatoire", "tel");
        if (!isset($errors['tel'])) {
            unique($clients, $tel, $errors, "Ce numéro de téléphone existe déjà", "tel");
        }
        
        if (count($errors) > 0) {
            showError($errors);
        }
    } while (count($errors) !== 0);
    
    $address = saisie("Entrez l'adresse (optionnel) : ");
    
    $newClient = [
        "nomPrenom" => $nomPrenom,
        "tel" => $tel,
        "address" => $address,
    ];
    ajouterClient($newClient, $clients);
}
