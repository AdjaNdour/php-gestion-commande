<?php
function listerClients(array $clients): void {
    foreach ($clients as $client) {
        echo "Nom & Prénom: " . $client['nomPrenom'] . " | Tél: " . $client['tel'] . " | Adresse: " . $client['address'] . "\n";
    }
}
