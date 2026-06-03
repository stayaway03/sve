<?php 

class Racunar{

    public $id;
    public $model;
    public $proizvodjac;
    public $cena;

    function __construct($model,$proizvodjac,$cena,$id=null,){
        $this->model=$model;
        $this->proizvodjac=$proizvodjac;
        $this->cena=$cena;
        $this->id=$id;
    }
}

?>