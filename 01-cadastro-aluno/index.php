<?php
require_once __DIR__.'/../comum/web.php';
inicio('Cadastro de Aluno');
?>
<form method="post" novalidate>
<?php entrada('nome','Nome do aluno'); entrada('curso','Curso'); entrada('idade','Idade','number'); ?>
<button>Registrar</button></form>
<?php
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $idade = filter_var(campo('idade'), FILTER_VALIDATE_INT);
    if (campo('nome')==='' || $idade===false || $idade<=0) {
        mensagem('Dados inválidos. Preencha o nome e informe uma idade inteira maior que zero.');
    } else {
        echo '<section><h2>Resumo do aluno</h2><dl><dt>Nome</dt><dd>'.h(campo('nome')).'</dd><dt>Curso</dt><dd>'.h(campo('curso')).'</dd><dt>Idade</dt><dd>'.$idade.'</dd></dl></section>';
    }
}
?></main></html>
