<?php
class Vetura
{
    private $marka;
    private $modeli;
    private $fuqia;
    private $karburanti;
    private $cmimi;
    private $kategoria;

    public function __construct($marka, $modeli, $fuqia, $karburanti, $cmimi, $kategoria)
    {
        $this->marka = $marka;
        $this->modeli = $modeli;
        $this->fuqia = $fuqia;
        $this->karburanti = $karburanti;
        $this->cmimi = $cmimi;
        $this->kategoria = $kategoria;
    }

    public function getMarka()
    {
        return $this->marka;
    }
    public function getModeli()
    {
        return $this->modeli;
    }
    public function getFuqia()
    {
        return $this->fuqia;
    }
    public function getKarburanti()
    {
        return $this->karburanti;
    }
    public function getCmimi()
    {
        return $this->cmimi;
    }
    public function getKategoria()
    {
        return $this->kategoria;
    }

    public function setMarka($marka)
    {
        $this->marka = $marka;
    }
    public function setModeli($modeli)
    {
        $this->modeli = $modeli;
    }
    public function setFuqia($fuqia)
    {
        $this->fuqia = $fuqia;
    }
    public function setKarburanti($karburanti)
    {
        $this->karburanti = $karburanti;
    }
    public function setCmimi($cmimi)
    {
        $this->cmimi = $cmimi;
    }
    public function setKategoria($kategoria)
    {
        $this->kategoria = $kategoria;
    }
}
