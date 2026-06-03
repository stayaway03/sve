<?php
require 'flight/Flight.php';
require_once '../DAO.php';
require_once '../Racunar.php';

Flight::route('/', function(){
    echo 'hello world!';
});

Flight::route('GET /pokupi ', function(){
    $dao=new DAO();
    $result=$dao->getRacunari();
    echo json_encode($result);
});
Flight::route('POST /unesi', function(){
    $dao=new DAO();
    //var_dump(Flight::request()->data->ime);
    $model=Flight::request()->data->model;
    $proizvodjac=Flight::request()->data->proizvodjac;
    $cena=Flight::request()->data->cena;
    $r=new Racunar($model,$proizvodjac,$cena);
    $result=$dao->insertRacunar($r);
    echo json_encode($result);
});


Flight::start();
