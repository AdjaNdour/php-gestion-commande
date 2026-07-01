<?php
require_once 'utils/error.php';
require_once 'utils/validator.php';
require_once 'utils/view.php';

require_once 'models/produit.model.php';
require_once 'services/produit.service.php';
require_once 'views/produit.view.php';
require_once 'controllers/produit.controller.php';

require_once 'models/client.model.php';
require_once 'services/client.service.php';
require_once 'views/client.view.php';
require_once 'controllers/client.controller.php';

do {
    echo "\n=== GESTION COMMERCIALE ===\n";
    echo "1. Enregistrer un produit\n";
    echo "2. Lister les produits (actifs)\n";
    echo "3. Lister les produits archivés\n";
    echo "4. Archiver un produit\n";
    echo "5. Enregistrer un client\n";
    echo "6. Lister tous les clients\n";
    echo "7. Lister les clients sans commandes\n";
    echo "8. Quitter\n";
    $choix = saisie("Faites votre choix (1-8) : ");
    switch ($choix) {
        case '1':
            saveProduct();
            break;
        case '2':
            listerProduits($products);
            break;
        case '3':
            listerProduits($productsArchived);
            break;
        case '4':
            archiverProduit();
            break;
        case '5':
            saveClient();
            break;
        case '6':
            listerClients(getClients($clients));
            break;
        case '7':
            listerClients(getClientsSansCommandes($clients, $commandes));
            break;
        case '8':
            echo "Au revoir !\n";
            break;
        default:
            echo "Choix invalide.\n";
            break;
    }
} while ($choix !== '8');
