<?php
require_once('User.php');

class Article{
	private int $id;
	private	string $title;
	private DateTime $published_at;
	private string $picture;
	private string $content;
	private User $author;


	# constructeur (unique en PHP)
	public function __construct(int $id = 0, string $title = "", string $published_at = "", string $picture = "", 
		string $content = "", User $author) {
		$this->id = $id;
		$this->title = $title;
		$this->published_at = $published_at;
		$this->picture = $picture;		
		$this->content = $content;
		$this->author = $author;
	}

	# accesseurs
	public function getId() : int { return $this->id; }
	public function setId(int $id) : void { $this->id = $id; }
	public function getTitle() : string { return $this->title; }
	public function setTitle(string $t): void { $this->title = $t; }
	public function getPuplished_at(): string {	return $this->p;	}
	public function setPuplished_at(string $p): void { $this->puplished_at = $p; }
	public function getPicture(): string {	return $this->picture;	}
	public function setPicture(string $pic): void { $this->picture = $pic; }
	public function getContent(): string {	return $this->content;	}
	public function setContent(string $c): void { $this->content= $c; }
	public function getUser(): string {	return $this->user;	}
	public function setUser(string $user): void { $this->user = $user; }

	public function setPublishedAt(DateTime $pa){
		$this->published_at = $pa;
	}

	public function setTitle(string $t){
		$this->title = $t;
	}

	public function setContent(string $c){
		$this->content = $c;
	}

	public function setPicture(string $p) {
		$this->picture = $p;
	}

	public function setAuthor(User $u){
		$this->author = $u;
	}

	# toString
	public function string __toString() : string {
		return "Article{ id=" .$this->id.
				"title=" .$this->title.
				"published_at=" .$this->puplished_at. 
				"picture=" .$this->picture.  
				"content=" .$this->content.
				"author=" .$this->author. '}';
	}

}