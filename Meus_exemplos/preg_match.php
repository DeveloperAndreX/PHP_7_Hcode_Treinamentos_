<?php
// exemplo basico para estudar a function preg_match:
//exemplo de validação de CPF obtido da internet:

echo PHP_VERSION;
$cpf = "123.456.789-00";
// Padrão: 3 dígitos, ponto, 3 dígitos, ponto, 3 dígitos, hífen, 2 dígitos
$default = "/^\d{3}\.\d{3}\.\d{3}-\d{2}$/";

if (preg_match($default, $cpf)) {
    echo "O formato do CPF é válido!";
} else {
    echo "Formato de CPF inválido. Use 000.000.000-00.";
}
echo PHP_EOL;


?>