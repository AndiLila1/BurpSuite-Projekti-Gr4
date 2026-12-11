<?php
require_once "Vetura.php";

class VetureLuxury extends Vetura
{
    private $modeli_viti;

    public function __construct($marka, $modeli, $fuqia, $karburanti, $cmimi, $modeli_viti)
    {
        parent::__construct($marka, $modeli, $fuqia, $karburanti, $cmimi, "LUXURY");
        $this->modeli_viti = $modeli_viti;
    }

    public function getModeliViti()
    {
        return $this->modeli_viti;
    }
    public function setModeliViti($v)
    {
        $this->modeli_viti = $v;
    }
}
