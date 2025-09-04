<?php

class Article{
	private int $id;
	private	string $title;
	private DateTime $published_at;
	private string $picture;
	private string $content;
	private User $user;


	# constructeur (unique en PHP)
	public function __construct(int $id = 0, string $title = "", string $published_at = "", string $picture = "", 
		string $content = "") {
		$this->id = $id;
		$this->name = $name;
		$this->mail = $mail;
		$this->password = $password;
	}

}