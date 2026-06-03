<?php
require 'flight/Flight.php';
require_once '../DAO.php';
require_once "../Racunar.php";

Flight::route('/', function(){
    echo 'hello world!';
});

Flight::route('GET /racunari/@id', function($id){
    $dao=new DAO();
    $result=$dao->getRacunarById($id);
    echo json_encode($result);
});
Flight::route('GET /racunari', function(){
    $dao=new DAO();
    $result=$dao->getRacunare();
    echo json_encode($result);
});
Flight::route('DELETE /racunari/@id', function($id){
    $dao=new DAO();
    $dao->deleteracunarById($id);
    echo json_encode(["status" => "obrisano"]);
});
Flight::route('PUT /racunari', function(){
    $dao=new DAO();
    $id=Flight::request()->data->id;
    $model=Flight::request()->data->model;
    $proizvodjac=Flight::request()->data->proizvodjac;
    $cena=Flight::request()->data->cena;
    $r = new Racunar($model,$proizvodjac,$cena,$id);
    $result=$dao->updateRacunarById($r);
    echo json_encode($result);
});
Flight::route('POST /racunari', function(){
    $dao=new DAO();
    $model=Flight::request()->data->model;
    $proizvodjac=Flight::request()->data->proizvodjac;
    $cena=Flight::request()->data->cena;
    $r = new Racunar($model,$proizvodjac,$cena);
    $result=$dao->insertRacunar($r);
    echo json_encode($result);
});

Flight::start();
