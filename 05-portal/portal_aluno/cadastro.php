<?php
session_start();
require_once __DIR__.'/includes/funcoes.php';
$erro=$_SESSION['erro'] ?? '';
$campos=$_SESSION['campos'] ?? [];
unset($_SESSION['erro'], $_SESSION['campos']);
require __DIR__.'/includes/cabecalho.php';
?>
<h1>Cadastro de estudante</h1>
<?php if ($erro!==''): ?><p role="status"><?= seguro($erro) ?></p><?php endif; ?>
<form action="processar_cadastro.php" method="post" novalidate>
<label>Nome<input name="nome" value="<?= seguro($campos['nome'] ?? '') ?>"></label>
<label>E-mail<input type="email" name="email" value="<?= seguro($campos['email'] ?? '') ?>"></label>
<label>Idade<input type="number" name="idade" value="<?= seguro($campos['idade'] ?? '') ?>"></label>
<button>Cadastrar</button></form>
<?php require __DIR__.'/includes/rodape.php'; ?>
