<?php
function campo(string $nome): string {
    $valor = $_POST[$nome] ?? '';
    return is_string($valor) ? trim($valor) : '';
}
function h(string $valor): string {
    return htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function numero(string $valor): ?float {
    if (!preg_match('/^[+-]?\d+(?:[.,]\d+)?$/D', $valor)) return null;
    $n = (float) str_replace(',', '.', $valor);
    return is_finite($n) ? $n : null;
}
function moeda(float $valor): string {
    return 'R$ ' . number_format($valor, 2, ',', '.');
}
function inicio(string $titulo): void { ?>
<!doctype html><html lang="pt-BR"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= h($titulo) ?></title><link rel="stylesheet" href="../comum/estilo.css"><main>
<a href="../index.php">← Atividades</a><h1><?= h($titulo) ?></h1>
<?php }
function entrada(string $nome, string $rotulo, string $tipo='text'): void { ?>
<label><?= h($rotulo) ?><input type="<?= h($tipo) ?>" name="<?= h($nome) ?>" value="<?= h(campo($nome)) ?>"></label>
<?php }
function selecao(string $nome, string $rotulo, array $opcoes): void { ?>
<label><?= h($rotulo) ?><select name="<?= h($nome) ?>">
<?php foreach ($opcoes as $valor => $texto): ?>
<option value="<?= h($valor) ?>" <?= campo($nome)===$valor?'selected':'' ?>><?= h($texto) ?></option>
<?php endforeach; ?></select></label>
<?php }
function mensagem(string $texto): void {
    echo '<p role="status">'.h($texto).'</p>';
}
