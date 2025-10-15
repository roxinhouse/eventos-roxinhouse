<?php

$nome = addcslashes($_POST['nome']);
$email = addcslashes($post['e-mail']);
$telefone = addcslashes($post['telefone']);

$para = "houseroxin@gmail.com";
$assunto = "Coleta de dados - roxin house";

$corpo = "Nome: ".$nome."\n"."Email: ".$email."\n"."Telefone: ".$telefone;

$cabeca = "from: roxohouse08 @gmail.com"."\n"."reply-to: ".$email."\n"."X=Mailer:PHP/".phpbersion();

if(mail($para,$assunto,$corpo,$cabeca)){
    echo("E-mail enviado comsucesso!");
}
else{
    echo("Houve um erro ao enviar o E-mail!...");
}

?>