<?php 
require_once "db.php";

class DAO{

    private $db;
    private $INSERTRACUNAR="INSERT INTO racunari(model,proizvodjac,cena) VALUES(?,?,?)";
    private $GETRACUNAR="SELECT * FROM racunari";
    private $GETRACUNARBYID="SELECT * FROM racunari WHERE id=?";
    private $DELETERACUNARBYID="DELETE FROM racunari WHERE id=?";
    private $UPDATERACUNARBYID="UPDATE racunari SET model=?,proizvodjac=?,cena=? WHERE id=?";

     function __construct(){
        $this->db=DB::createInstance();
     }


     function insertRacunar($racunar){
        $statement=$this->db->prepare($this->INSERTRACUNAR);
        $statement->bindValue(1,$racunar->model);
        $statement->bindValue(2,$racunar->proizvodjac);
        $statement->bindValue(3,$racunar->cena);
        $statement->execute();
        return $this->getRacunare(); // vrati sve nakon inserta
     }
     function getRacunare(){
        $statement=$this->db->prepare($this->GETRACUNAR);
        $statement->execute();
        $result=$statement->fetchAll();
        return $result;
     }
     function getRacunarById($id){
        $statement=$this->db->prepare($this->GETRACUNARBYID);
        $statement->bindValue(1,$id);
        $statement->execute();
        $result=$statement->fetch();
        return $result;
     }
     function deleteracunarById($id){
        $statement=$this->db->prepare($this->DELETERACUNARBYID);
        $statement->bindValue(1,$id);
        $statement->execute();
        return $this->getRacunare(); 
     }
     function updateRacunarById($racunar){
        $statement=$this->db->prepare($this->UPDATERACUNARBYID);
        $statement->bindValue(1,$racunar->model);
        $statement->bindValue(2,$racunar->proizvodjac);
        $statement->bindValue(3,$racunar->cena);
        $statement->bindValue(4,$racunar->id);
        $statement->execute();
        return $this->getRacunare(); 
     }
}
?>