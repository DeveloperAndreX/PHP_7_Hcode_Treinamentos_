<?php
// gerenciando as nossas telas em PHP

namespace Hcode;

// usar o namespace do RainTPL
use Rain\Tpl;

class Page {

    private $tpl;
    private $options = array();
    private $defaults = array(
        "data" => []
    );

    public function __construct($opts = array())
    {
        $this->options = array_merge($this->defaults, $opts);

        $config = array(
            "tpl_dir"   => dirname(__DIR__, 4) . "/views/",
            "cache_dir" => dirname(__DIR__, 4) . "/views-cache/",
            "debug"     => true
        );

        Tpl::configure($config);

        $this->tpl = new Tpl();

        $this->setData($this->options["data"]);

        $this->tpl->draw("header"); 
    }

    private function setData($data = array())
    {
        foreach ($data as $key => $value) {
            $this->tpl->assign($key, $value);
        }
    }

    public function setTpl($name, $data = array(), $returnHTML = false)
    {
        $this->setData($data);

        return $this->tpl->draw($name, $returnHTML);
    }

    public function __destruct()
    {
        $this->tpl->draw("footer");
    }
}
