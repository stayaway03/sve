<?php
require_once 'db.php';

class DAO {
	private $db;

	// za 2. nacin resenja
	private $INSERTRACUNAR = "INSERT INTO racunari (model, proizvodjac, cena) VALUES (?, ?, ?)";
	private $GETRACUNARI = "SELECT * FROM racunari";	
	public function __construct()
	{
		$this->db = DB::createInstance();
	}

	public function getRacunari()
	{
		
		$statement = $this->db->prepare($this->GETRACUNARI);
		
		$statement->execute();
		
		$result = $statement->fetchAll();
		return $result;
	}

	public function insertRacunar($Racunar)
	{
		
		$statement = $this->db->prepare($this->INSERTRACUNAR);
		$statement->bindValue(1, $Racunar->model);
		$statement->bindValue(2, $Racunar->proizvodjac);
		$statement->bindValue(3, $Racunar->cena);
		
		$statement->execute();
	}

}
?>
