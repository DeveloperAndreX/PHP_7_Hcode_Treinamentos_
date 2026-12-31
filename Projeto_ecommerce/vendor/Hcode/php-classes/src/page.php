<?php
// gerenciando as nossas telas em PHP

namespace Hcode;

//usar o namespace do RainTPL
use Rain\Tpl;


// Vamos criar agora nossa classe page:

Class page {

    private  $tpl;
    private $options = array[];
    private $defaults = array[
        "data"=>[];
    ];
    // Criaremos o metodo magico construtor:
    public function __construct($opts = array())
    {
        
    $this->options = array_merge($this->defaults, $opts);

	
    $config = array(
             "tpl_dir"   => dirname(__DIR__) . "/views/",
             "cache_dir" => dirname(__DIR__) . "/views-cache/",
             "debug"     => false
             );

	        Tpl::configure( $config );

            
            $this->$tpl = new tpl();

            // vamos passar as variaveis;
            $this->setData($this->options["data"]);
            
            $this->tpl->draw("header") // ele espera o nome do arquivo que queremos chamar(); no caso o formulario HTML
        
    }
    private function setData($data = array()){
      
    foreach($data as $key => $value){
             $this->tpl->assign($key => $value);

    }
    // vamos criar um metodo, somente para o conteudo que vamos trabalhar:
    public function setTpl($name, $data = array(), $returnHTML = false){

        $this->setData($data);
    }

    public function __destruct()
    {
        // vamos criar o Footer:  Onde queremos o Rodapé com JS, e todas as paginas que se repetem;

        $this->tpl->draw("footer");

        
    }

}







?>