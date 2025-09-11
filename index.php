<?php
require_once('model/articleDAO.php');

$daoArticle = new ArticleDAO();
$artilces = $ daoArticle->findAll();


<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Titre de la page</title>
</head>
<body>

		<h1>Tous les artilces</h1>

		<?php foreach ($articles as $article) { ?>

			
		}
</body>
</html>