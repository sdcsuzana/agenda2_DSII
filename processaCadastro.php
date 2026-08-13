<?php

$nome = $_POST['nome'];
$idade = $_POST['idade'];
$profi = $_POST['profi'];
$sal = $_POST['sal'];
$exp = $_POST['exp'];

echo "Nome: " . $nome . "<br>";
echo "Idade: " . $idade . "<br>";
echo "Profissão: " . $profi . "<br>";
echo "Salário: R$ " . $sal . "<br>";
echo "Experiência Anterior: " . $exp . "<br>";

echo "Olá $nome! Recebemos seu cadastro para a função de $profi. Sua experiência informada foi: $exp. Boa sorte!";

?>

<br>

<?php
echo '<a href="cadastro.html">Voltar ao formulário</a>';
?>
