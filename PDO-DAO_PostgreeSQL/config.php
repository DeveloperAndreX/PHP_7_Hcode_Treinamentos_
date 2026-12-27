<?php
// USANDO FUNÇÕES spl_auto_load_register()  realizando uma forma mais moderna de realizar a conexão;
// Vamos utilizar um arquivo de conexão maus moderno com PSR4



/** @param string composer.json  */
/** @example Alterando aqui abaixo   */

// Carrega automaticamente todas as classes mapeadas via PSR-4 no composer.json
require_once __DIR__ . '/vendor/autoload.php';

// Configurações globais do sistema (opcional);
date_default_timezone_set('America/Sao_Paulo');


/*
{
    "name": "seu-usuario/projeto-php7-dao",
    "description": "Projeto pratico de POO e PDO com PHP 8.2 e PSR-4",
    "type": "project",
    "autoload": {
        "psr-4": {
            "App\\": "src/"
        }
    },
    "require": {
        "php": ">=8.2"
    }
}

*/


?>