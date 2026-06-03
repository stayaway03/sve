<?php 
$action=$_REQUEST['action'];
$dozvoljeniaction=["unos", "izmena", "ispis", "brisanje"];
if(!in_array($action,$dozvoljeniaction)){
    header("Location: index.php");
    die();
}
$unesen=$_SESSION['unesen'] ?? null;
$izmenjen=$_SESSION['izmenjen'] ?? null;
$ispisan=$_SESSION['ispisan'] ?? null;
?>
<html>
    <head>
        <title>Prikaz stranica</title>
    </head>
    <body>
        <?php if($unesen):?>
        <h2>Unesen racunar</h2>
        <p><?= $unesen->model ?></p>
        <p><?= $unesen->proizvodjac ?></p>
        <p><?= $unesen->cena ?></p>
        <?php endif;
        if($izmenjen): ?>
        <h2>Izmenjen racunar</h2>
        <p><?= $izmenjen->id ?></p>
        <p><?= $izmenjen->model ?></p>
        <p><?= $izmenjen->proizvodjac ?></p>
        <p><?= $izmenjen->cena ?></p>
        <?php endif;
         if($ispisan):?>
        <h2>Trazeni racunar po id-ju</h2>
        <p><?= $ispisan['id'] ?></p>
        <p><?= $ispisan['model'] ?></p>
        <p><?= $ispisan['proizvodjac'] ?></p>
        <p><?= $ispisan['cena'] ?></p>
        <?php endif;?>
    
        <table>
            <tr>
                <th>Id</th>
                <th>Model</th>
                <th>Proizvodjac</th>
                <th>Cena</th>
            </tr>
            <?php foreach($sviracunari as $r): ?>
            <tr>
                <td><?= $r['id'] ?></td>
                <td><?= $r['model'] ?></td>
                <td><?= $r['proizvodjac'] ?></td>
                <td><?= $r['cena'] ?></td>
            </tr>
            <?php endforeach ?>
        </table>
        <a href="controller.php?action=logout">Logout</a>
    </body>
</html>