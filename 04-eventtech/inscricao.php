<?php
require_once __DIR__.'/../comum/web.php';
inicio('Inscrição — Workshop EventTech');
$cursos=[''=>'Selecione um curso','Desenvolvimento Web'=>'Desenvolvimento Web','Banco de Dados'=>'Banco de Dados','Inteligência Artificial'=>'Inteligência Artificial'];
?>
<form method="post" novalidate>
<?php entrada('nome','Nome completo'); entrada('email','E-mail','email'); entrada('idade','Idade','number'); entrada('cidade','Cidade'); selecao('curso','Curso desejado',$cursos); ?>
<button>Realizar inscrição</button></form>
<?php
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $idade=filter_var(campo('idade'),FILTER_VALIDATE_INT);
    if (campo('nome')==='') mensagem('O nome é obrigatório.');
    elseif (!filter_var(campo('email'),FILTER_VALIDATE_EMAIL)) mensagem('Informe um e-mail válido.');
    elseif ($idade===false || $idade<16) mensagem('A idade mínima é 16 anos.');
    elseif (campo('cidade')==='') mensagem('Informe a cidade.');
    elseif (campo('curso')==='' || !isset($cursos[campo('curso')])) mensagem('Selecione um curso.');
    else {
        mensagem('Inscrição realizada com sucesso!');
        echo '<section><p>Participante: '.h(campo('nome')).'</p><p>Cidade: '.h(campo('cidade')).'</p><p>Curso: '.h(campo('curso')).'</p></section>';
    }
}
?></main></html>
