<?php
function getClients(array $clients): array {
    return $clients;
}

function getClientsSansCommandes(array $clients, array $commandes): array {
    $orderedClientIndices = [];
    foreach ($commandes as $commande) {
        $orderedClientIndices[] = $commande['client'];
    }
    $clientsSansCommandes = [];
    foreach ($clients as $index => $client) {
        if (!in_array($index, $orderedClientIndices)) {
            $client['id'] = $index;
            $clientsSansCommandes[] = $client;
        }
    }
    return $clientsSansCommandes;
}
