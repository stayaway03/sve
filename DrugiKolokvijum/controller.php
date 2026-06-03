<?php 
require_once 'DAO.php';
require_once 'Racunar.php';
session_start();
$action = $_REQUEST['action'] ?? "";

if($_SERVER['REQUEST_METHOD']=="POST"){
    if($action=="unos"){
       $model = test_input($_POST['model'] ?? "");
       $proizvodjac=test_input($_POST['proizvodjac'] ?? "");
       $cena=test_input($_POST['cena'] ?? "");
       if(!empty($model) && !empty($proizvodjac) && !empty($cena)){
        try{
            $r = new Racunar($model,$proizvodjac,$cena);
            $dao = new DAO();
            $dao->insertRacunar($r);
            $_SESSION['unesen']=$r;
            $sviracunari=$dao->getRacunare();
            include "prikaz.php";
        }catch(Exception $e){
            $err="Greska pri unosu!";
            include "index.php";
        }
       }else{
        $err="Moaraju sav polja biti popunjena!";
        include "index.php";
       }
    }
    elseif($action=="izmena"){
        $id=test_input($_POST['id'] ?? "");
        $model=test_input($_POST['model'] ?? "");
        $proizvodjac=test_input($_POST['proizvodjac'] ?? "");
        $cena=test_input($_POST['cena'] ?? "");
        if(!empty($id) && !empty($model) && !empty($proizvodjac) && !empty($cena)){
            try{
                $r=new Racunar($model,$proizvodjac,$cena,$id);
                $dao = new DAO();
                $dao->updateRacunarById($r);
                $_SESSION['izmenjen']=$r;
                $sviracunari=$dao->getRacunare();
                include "prikaz.php";
            }catch(Exception $e){
                $err="Greska pri izmeni!";
                include "index.php";
            }
        }
        else{
            $err="Moraju sva polja biti popunjena!";
            include "index.php";
        }
    }
}
elseif($_SERVER['REQUEST_METHOD']=="GET"){
    if($action=="ispis"){
        $id=test_input($_GET['id'] ?? "");
        if(!empty($id)){
            try{
                $dao = new DAO();
                $_SESSION['ispisan']=$dao->getRacunarById($id);
                $sviracunari=$dao->getRacunare();
                include "prikaz.php";
            }catch(Exception $e){
                $err="Greska pri ispisu za dat id ili ga nema!";
                include "index.php";
            }
        }
        else{
            $err="Id za ispis je obavezan";
            include "index.php";
        }
    }
    elseif($action=="brisanje"){
        $id=test_input($_GET['id'] ?? "");
        if(!empty($id)){
            try{
                $dao = new DAO();
                $dao->deleteracunarById($id);
                $sviracunari=$dao->getRacunare();
                include "prikaz.php";
            }catch(Exception $e){
                $err="Greska pri brisanju!";
                include "index.php";
            }
        }
        else{
            $err="Id za brisanje je obavezan!";
            include "index.php";
        }
    }
    elseif($action=="logout"){
        session_unset();
        session_destroy();
        include "index.php";
    }
}
else{
    header("Location: index.php");
    die();
}

function test_input($data){
    $data=trim($data);
    $data=stripslashes($data);
    $data=htmlspecialchars($data);
    return $data;
}
?>