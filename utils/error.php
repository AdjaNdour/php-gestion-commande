<?php
function showError(array $errors): void {
    foreach ($errors as $error) {
        echo $error . "\n";
    }
}
