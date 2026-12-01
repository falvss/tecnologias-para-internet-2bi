<?php
session_start();
require_once __DIR__.'/includes/funcoes.php';
if ($_SERVER['REQUEST_METHOD']!=='POST') voltar('cadastro.php');
$nome=texto($_POST['nome'] ?? '');
$email=texto($_POST['email'] ?? '');
$idade=texto($_POST['idade'] ?? '');
$inteiro=filter_var($idade,FILTER_VALIDATE_INT);
$erro='';
if ($nome==='') $erro='O nome é obrigatório.';
elseif (!emailValido($email)) $erro='Informe um e-mail válido.';
elseif ($inteiro===false || $inteiro<=0) $erro='Informe uma idade inteira maior que zero.';
if ($erro!=='') {
    $_SESSION['campos']=compact('nome','email','idade');
    $_SESSION['erro']=$erro;
    voltar('cadastro.php');
}
session_regenerate_id(true);
unset($_SESSION['erro'], $_SESSION['campos']);
$_SESSION['aluno']=compact('nome','email','idade');
$_SESSION['sucesso']='Cadastro realizado com sucesso!';
voltar('resultado.php');
