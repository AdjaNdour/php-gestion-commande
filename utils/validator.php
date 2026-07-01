<?php
function required(string $value, array &$errors, string $errorRequired, string $fieldName = "libelle"): void {
    if (trim($value) === "") {
        $errors[$fieldName] = $errorRequired;
    }
}

function unique(array $datas, string $value, array &$errors, string $errorUnique, string $key = "libelle"): void {
    foreach ($datas as $item) {
        if (isset($item[$key]) && strtolower(trim($item[$key])) === strtolower(trim($value))) {
            $errors[$key] = $errorUnique;
            break;
        }
    }
}

function positive(mixed $value, array &$errors, string $errorPositive, string $fieldName): void {
    if (!is_numeric($value) || floatval($value) <= 0) {
        $errors[$fieldName] = $errorPositive;
    }
}
