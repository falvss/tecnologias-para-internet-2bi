<?php
require_once __DIR__.'/../comum/web.php';
inicio('Simulador de Pedido');
$tipos=['comum'=>'Comum','premium'=>'Premium'];
?>
<form method="post" novalidate>
<?php entrada('cliente','Nome do cliente'); entrada('produto','Produto'); entrada('preco','Preço unitário (R$)'); entrada('quantidade','Quantidade','number'); selecao('tipo','Tipo de cliente',$tipos); ?>
<button>Simular pedido</button></form>
<?php
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $preco=numero(campo('preco'));
    $q=filter_var(campo('quantidade'),FILTER_VALIDATE_INT);
    $tipo=campo('tipo');
    if (campo('cliente')==='' || campo('produto')==='' || $preco===null || $preco<=0 || !preg_match('/^\d+(?:[.,]\d{1,2})?$/D',campo('preco')) || $q===false || $q<1 || !isset($tipos[$tipo])) {
        mensagem('Pedido inválido. Confira os campos, o preço em reais e a quantidade inteira positiva.');
    } else {
        $subtotal=round($preco*$q,2);
        $percentual=$subtotal>=500?10:($subtotal>=200?5:0);
        if ($tipo==='premium') $percentual+=2;
        $desconto=round($subtotal*$percentual/100,2);
        $resumo=['Cliente'=>campo('cliente'),'Produto'=>campo('produto'),'Preço unitário'=>moeda($preco),'Quantidade'=>(string)$q,'Subtotal'=>moeda($subtotal),'Desconto'=>$percentual.'%','Valor do desconto'=>moeda($desconto),'Total a pagar'=>moeda($subtotal-$desconto)];
        echo '<section><h2>Resumo do pedido</h2><dl>';
        foreach ($resumo as $rotulo=>$valor) echo '<dt>'.h($rotulo).'</dt><dd>'.h($valor).'</dd>';
        echo '</dl></section>';
    }
}
?></main></html>
