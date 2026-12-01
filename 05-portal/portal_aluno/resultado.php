<?php
session_start();
require_once __DIR__.'/includes/funcoes.php';
$aluno=$_SESSION['aluno'] ?? null;
$sucesso=$_SESSION['sucesso'] ?? '';
unset($_SESSION['sucesso']);
require __DIR__.'/includes/cabecalho.php';
?>
<h1>Resultado do cadastro</h1>
<?php if ($sucesso!==''): ?><p role="status"><?= seguro($sucesso) ?></p><?php endif; ?>
<?php if ($aluno===null): ?><p>Nenhum aluno cadastrado nesta sessão.</p>
<?php else: ?><dl>
<dt>Nome</dt><dd><?= seguro($aluno['nome']) ?></dd>
<dt>E-mail</dt><dd><?= seguro($aluno['email']) ?></dd>
<dt>Idade</dt><dd><?= seguro($aluno['idade']) ?></dd>
</dl><?php endif; require __DIR__.'/includes/rodape.php'; ?>
