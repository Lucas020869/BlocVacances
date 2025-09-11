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

}