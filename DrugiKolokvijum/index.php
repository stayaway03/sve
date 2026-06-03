<html>
    <head>
        <title>Drugi kolokvijum pocetna</title>
    </head>
    <body>
        <form action="controller.php" method="get">
            Id:<input type="text" name="id">
            <button type="submit" name="action" value="ispis">Ispisi</button>
        </form>
        <form action="controller.php" method="get">
            Id:<input type="text" name="id">
            <button type="submit" name="action" value="brisanje">Obrisi</button>
        </form>
        <form action="controller.php" method="post" >
            Model:<input type = "text" name= "model" >
            Proizvodjac:<input type = "text" name= "proizvodjac">
            Cena:<input type = "number" name= "cena" >
            <button type="submit" name="action" value="unos">Unesi</button>
        </form>
        <form action="controller.php" method="post" >
            Id:<input type = "number" name = "id">
            Model:<input type = "text" name= "model" >
            Proizvodjac:<input type = "text" name= "proizvodjac">
            Cena:<input type = "number" name= "cena" >
            <button type="submit" name="action" value="izmena">Izmeni</button>
        </form>
        <?= $err ?? "";?>
    </body>
</html>