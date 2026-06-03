<?php

if(isset($_SESSION["unos"]))
    {
        var_dump($sviRacunari);
        echo "<br><br><br><br>";
        echo $_SESSION["unos"]->model."<br>".$_SESSION["unos"]->proizvodjac."<br>".$_SESSION["unos"]->cena;
    }
    else
    {
        header("Location: index.php");
    }

    echo "<a href='controller.php?action=logout'>logout</a>";


?>