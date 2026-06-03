<?php
include "DAO.php";
include "Racunar.php";

$action = isset($_REQUEST["action"])? $_REQUEST["action"] : ""; //provera da li je setovana akcija


if ($_SERVER['REQUEST_METHOD']=="POST"){
    //akcije za unos i izmenu
    if ($action == 'unos'){
        $model=isset($_POST["model"])?$_POST["model"]:"";
        $proizvodjac=isset($_POST["proizvodjac"])?$_POST["proizvodjac"]:"";
        $cena=isset($_POST["cena"])?$_POST["cena"]:"";
        if(!empty(test_input($model))&&!empty(test_input($proizvodjac))&&!empty(test_input($cena)))
            {
                try{
                    $r=new Racunar($model,$proizvodjac,$cena);
                    $dao=new DAO();
                    $dao->insertRacunar($r);
                    session_start();
                    $_SESSION["unos"]=$r;
                    $sviRacunari=$dao->getRacunari();
                    include "prikaz.php";

                }
                catch(Exception $e)
                {
                    $err="Greska pri insertu";
                    include "index.php";
                }
                
            }
            else
                {
                    $err="Popuni sva polja";
                    include "index.php";
                }
    }
    
} elseif ($_SERVER['REQUEST_METHOD']=="GET"){
    //akcije za prikaz i brisanje
    if ($action == 'logout') {
        session_start();
        session_unset();
        session_destroy();
        include "index.php";
    } 
} else {
    //...
    header("Location: index.php"); //opciono
    die();
}

//funkcija za preradu unetih podataka
function test_input($data){
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>