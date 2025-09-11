<?php

require_once('model/User.php');
require_once('model/UserDAO.php');
require_once('model/ArticleDAO.php');


/*
$u = new User();
echo $u;
echo '<br>';

$u = new User(7, "bob", "bob@bib.bub", "123");
echo $u;
echo '<br>';

$u = new User(name: "bob", password: "123");
echo $u;
echo '<br>';

$u->setMail("bob@bib.bub");
echo $u;
echo '<br>';


// Passage par getter et setter "magiques"
$u->id = 42;
#$u->set('id', 42);
echo $u;
echo '<br>';

$u->pouet = "coucouloulou";
#$u->set('pouet', 42);
echo $u;
echo '<br>';
*/

//$dao = new UserDAO();
//$user = $dao->find(4);
//var_dump($user);
//echo $user;
//var_dump($user);

//$users = $dao->findALL();
//var_dump($users);

$daoArticle = new ArticleDAO();
$a = $daoArticle->find(2);

$articles = daoArticle->findAll();
var_dump($articles);