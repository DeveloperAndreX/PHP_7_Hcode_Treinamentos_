<?php 

require_once("vendor/autoload.php");

use \Slim\Slim;
use Hcode\DB\Sql;
use Hcode\Page;

$app = new  Slim();

$app->config('debug', true);

$app->get('/', function() {
    
/**
 * Usado somente para testar e recuperar o select do banco de dados.
 *
 * @var \Hcode\DB\Sql $sql     Instancia a classe de conexão.
 * @var array         $results Recebe os registros retornados pelo select().
 */
		/*
		$sql = new Sql();

		$results = $sql->select("SELECT * FROM tb_users");

		echo json_encode($results);
		*/

		$page = new Page();

		$page->setTpl("index");

		

});

$app->run();

 ?>