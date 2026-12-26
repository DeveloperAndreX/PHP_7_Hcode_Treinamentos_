<?php
// DADOS BOLETO PARA SEU CLIENTE
$dias_de_prazo_pagamento = 5;
$taxa_boleto = 2.95;
$data_vencimento = date("d/m/Y", time() + ($dias_de_prazo_pagamento * 86400)); // Prazo de X Dias ou Informe data: 13/04/2026"
$valor_cobrado = "2950,00"; // valor - REGRA: Sem pontos na milhar e tanto faz com "." ou "," ou com 1 ou 2 ou sem casa decimal
$valor_cobrado = str_replace(",",".", $valor_cobrado);
$valor_boleto=number_format($valor_cobrado+$taxa_boleto, 2, ','. '');
 
$dadosBoleto["nosso_numero"] = "123456789"; //Nosso numero - REGRA: Maximo de 8 Caracteres;
$dadosBoleto["numero_documento"] = "0123";  // Numero do pedido ou nosso numero;
$dadosBoleto["data_vencimento"] = $data_vencimento;  // Data de Vencimento do Boleto - REGRA: DD/MM/AAAA;
$dadosBoleto["data_documento"] = date("d/m/Y"); //Data de Emissão do Boleto;
$dadosBoleto["data_processamento"] = date("d/m/Y"); // Data de Processamento do boleto (OPCIONAL);
$dadosBoleto["valor_boleto"] = $valor_boleto; // Valor Boleto  - REGRA: Com virgula sempre com duas casa decimais depois da virgula;

// DADOS DO CLIENTE
$dadosBoleto["Sacado"] = "Nome do seu Cliente";
$dadosBoleto["endereco1"] = "Endereço do seu Cliente";
$dadosBoleto["endereco2"] = "Cidade - Estado - CEP: 00000-000";

//INFORMAÇÕES PARA CLIENTE:
$dadosBoleto["demostrativo1"] = "Pagamento de Compra na Loja NOnononono";
$dadosBoleto["demostrativo2"] = "Mensalidade referente a nonoo nononoo nononono <br>Taxa  Bancaria - R$ " . number_format($taxa_boleto, 2, ',', '');
$dadosBoleto["demostrativo3"] = "BoletoPhp - https://www.boletophp.com.br";
$dadosBoleto["instrucoes1"] = "Sr. Caixa, Cobrar multa de 2% após o Vencimento";
$dadosBoleto["instrucoes2"] = "Receber após 10 dias do Vencimento";
$dadosBoleto["instrucoes3"] = "Em caso de Duvidas entre em contato conosco: xxxx@xxxx.com.br";
$dadosBoleto["instrucoes4"] = "&nbsp; Emitido pelo sistema Projeto BoletoPhp - www.boletophp.com.br";

//DADOS OPCIONAIS DE ACORDO COM O BANCO DO CLIENTE
$dadosBoleto["quantidade"] = "";
$dadosBoleto["valor_unitario"] = "";
$dadosBoleto["aceite"] = "";
$dadosBoleto["especie"] = "";
$dadosBoleto["especie_doc"] = "";

//-------------------------------------------- DADOS FIXOS DE CONFIGURAÇÃO DO SEU BOLETO -------------------------------------------//

// DADOS DA SUA CONTA - ITAU
$dadosBoleto["agencia"] = "1565"; // Numero da agencia, sem o digito;
$dadosBoleto["conta"] = "13877";  // Numero da conta, sem digito;
$dadosBoleto["conta_dv"] = "4";  // Digito Verificador/Digito da conta
 
//DADOS PERSONALIZADOS ITAU
$dadosBoleto["carteira"] = "175"; // Codigo da Carteira: Pode ser 175, 174, 104, 109, 178, ou 157

// SEUS DADOS
$dadosBoleto["identificacao"] = " BoletoPHp - Codigo Aberto Sistema de Boletos";
$dadosBoleto["cpf_cnpj"] = ""; 
$dadosBoleto["endereco"] = "Coloque o Endereço da sua Empresa Aqui";
$dadosBoleto["cidade_uf"] = "Cidade / Estado";
$dadosBoleto["cedente"] = "Coloque a razão Social da sua Empresa Aqui";

// NÃO AUTERAR
include("include/funcoes_itau.php");
include("nclude/layout_itau.php");

// Boleto baseado na Aula que criei na mão pra realizar a alteração;


?>