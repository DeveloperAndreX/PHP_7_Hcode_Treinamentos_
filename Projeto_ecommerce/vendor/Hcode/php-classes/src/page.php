<?php
// gerenciando as nossas telas em PHP

namespace Hcode;

//usar o namespace do RainTPL
use Rain\Tpl;


// Vamos criar agora nossa classe page:

Class page {

    // Criaremos o metodo magico construtor:

    public function __construct()
    {
        // config
	
    $config = array(
             "tpl_dir"   => dirname(__DIR__) . "/views/",
             "cache_dir" => dirname(__DIR__) . "/views-cache/",
             "debug"     => false
             );
	        Tpl::configure( $config );
        
    }

    public function __destruct()
    {
        
    }

}







?>