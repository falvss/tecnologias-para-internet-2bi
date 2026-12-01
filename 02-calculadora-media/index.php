<?php
require_once __DIR__.'/../comum/web.php';
inicio('Calculadora de Média');
?>
<form method="post" novalidate>
<?php entrada('nome','Nome do aluno'); entrada('nota1','Primeira nota'); entrada('nota2','Segunda nota'); ?>
<button>Calcular média</button></form>
<?php
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $a=numero(campo('nota1'));
    $b=numero(campo('nota2'));
    if ($a===null || $b===null || min($a,$b)<0 || max($a,$b)>10) {
        mensagem('Nota inválida. Informe duas notas entre 0 e 10.');
    } else {
        $media=($a+$b)/2;
        $situacao=$media>=7?'APROVADO':($media>=4?'RECUPERAÇÃO':'REPROVADO');
        mensagem(campo('nome').' — Média '.number_format($media,2,',','.').' — '.$situacao);
    }
}
?></main></html>
