<?php
function texto($valor): string {
    return is_string($valor) ? trim($valor) : '';
}
function emailValido(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}
function seguro(string $texto): string {
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function voltar(string $pagina): void {
    header('Location: '.$pagina, true, 303);
    exit;
}
