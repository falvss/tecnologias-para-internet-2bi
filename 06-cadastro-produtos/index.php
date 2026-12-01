<?php
session_start();
require_once __DIR__.'/../comum/web.php';
$erros=[];
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $nome=campo('nome');
    $categoria=campo('categoria');
    $preco=str_replace(',','.',campo('preco'));
    $quantidade=filter_var(campo('quantidade'),FILTER_VALIDATE_INT);
    if ($nome==='' || !preg_match('/^.{1,150}$/usD',$nome)) $erros[]='Informe um nome de até 150 caracteres.';
    if ($categoria==='' || !preg_match('/^.{1,100}$/usD',$categoria)) $erros[]='Informe uma categoria de até 100 caracteres.';
    if (!preg_match('/^\d{1,8}(?:\.\d{1,2})?$/D',$preco) || (float)$preco<=0) $erros[]='Informe um preço positivo com até duas casas decimais (máximo 99.999.999,99).';
    if ($quantidade===false || $quantidade<0 || $quantidade>2147483647) $erros[]='Informe uma quantidade inteira entre 0 e 2147483647.';
    if (!$erros) {
        try {
            $pdo=new PDO(getenv('PRODUTOS_DSN') ?: 'mysql:host=127.0.0.1;dbname=internet_2bi;charset=utf8mb4',getenv('PRODUTOS_USUARIO') ?: 'root',getenv('PRODUTOS_SENHA') ?: '',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES=>false]);
            $stmt=$pdo->prepare('INSERT INTO produtos (nome,categoria,preco,quantidade) VALUES (:nome,:categoria,:preco,:quantidade)');
            $stmt->bindValue(':nome',$nome);
            $stmt->bindValue(':categoria',$categoria);
            $stmt->bindValue(':preco',$preco);
            $stmt->bindValue(':quantidade',$quantidade,PDO::PARAM_INT);
            $stmt->execute();
            $_SESSION['produto_salvo']=true;
            header('Location: index.php',true,303);
            exit;
        } catch (PDOException $e) {
            $erros[]='Falha ao gravar. Confira a conexão e a instalação da tabela produtos.';
        }
    }
}
inicio('Cadastro de Produtos');
if (!empty($_SESSION['produto_salvo'])) {
    mensagem('Produto cadastrado com sucesso!');
    unset($_SESSION['produto_salvo']);
}
foreach ($erros as $erro) mensagem($erro);
?>
<form method="post" novalidate>
<?php entrada('nome','Nome do produto'); entrada('categoria','Categoria'); entrada('preco','Preço (R$)'); entrada('quantidade','Quantidade em estoque','number'); ?>
<button>Cadastrar produto</button></form></main></html>
