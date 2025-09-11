<?php

class UserDAO {
	private PDO $bdd;

	public function __construct() {
		try {
			$this->bdd = new PDO('mysql:host=localhost;dbname=blocvacances', 'root', '');
		} catch(Exception $e){
			die('ERROR : '.$e->getMessage());
		}
	}

	//find -> renvoie un user
	public function find(int $id) : ?User {
		$sql = "SELECT * FROM user Where id = ?";
		$stmt = $this->bdd->prepare($sql);
		$stmt->execute([$id]);

		$data = $stmt->fetch();

		if($data){
			$u = new User();
			$u->setId($data['id']);
			$u->setMail($data['mail']);
			$u->setName($data['name']);
			$u->setPassword($data['password']);

			return $u;
		}else {
			return NULL;
		}

	}

	//find all -> tableau
	public function findAll() : array {
		$sql = 'SELECT *  FROM user';
		$stmt = $this->bdd->query($sql);


		$tab = [];
		$data = $stmt->fetchAll();
		foreach($data as $tabUser){
			$u = new User();
			$u->setId($tabUser['id']);
			$u->setMail($tabUser['mail']);
			$u->setName($tabUser['name']);
			$u->setPassword($tabUser['password']);
			$tab[] = $u;

		}
		return $tab;
	}


	//create -> créé un utilisateur en bdd

	//update -> met a jour un utilisateur en bdd

	//deldete -> supprime un utilisateur en bdds
}