<?php
require_once __DIR__ . "/lib/config.php";
require_once __DIR__ . "/lib/pdo.php";
require_once __DIR__ . "/lib/session.php";
require_once __DIR__ . "/lib/article.php";
require_once __DIR__ . "/templates/header.php";


//@todo On doit récupérer l'id en paramètre d'url et appeler la fonction getArticleById récupérer l'article
$article = isset($_GET['id']) ? getArticleById($pdo, (int)$_GET['id']) : false;
// Bonus : commentaires
if ($article && isset($_SESSION['user']) && !empty($_POST['comment'])) {
    $query = $pdo->prepare("INSERT INTO comments (article_id, user_id, content) VALUES (?, ?, ?)");
    $query->execute([$article['id'], $_SESSION['user']['id'], $_POST['comment']]);
}

?>


<?php if (!$article) { ?>
    <h1>Article introuvable</h1>
<?php } else {
    $imagePath = empty($article['image']) ? _ASSETS_IMAGES_FOLDER_ . "default-article.jpg" : _ARTICLES_IMAGES_FOLDER_ . $article['image'];
?>
<div class="row flex-lg-row-reverse align-items-center g-5 py-5">
    <div class="col-10 col-sm-8 col-lg-6">
        <img src="<?= htmlspecialchars($imagePath) ?>" class="d-block mx-lg-auto img-fluid" alt="<?= htmlspecialchars($article['title']) ?>" width="700" height="500" loading="lazy">
    </div>
    <div class="col-lg-6">
        <h1 class="display-5 fw-bold text-body-emphasis lh-1 mb-3"><?= htmlspecialchars($article['title']) ?></h1>
        <p class="lead"><?= nl2br(htmlspecialchars($article['content'])) ?></p>
    </div>
</div>
<?php } ?>
<?php if ($article) {
    $query = $pdo->prepare("SELECT comments.content, users.first_name FROM comments JOIN users ON users.id = comments.user_id WHERE article_id = ? ORDER BY comments.id");
    $query->execute([$article['id']]);
?>
    <h2>Commentaires</h2>
    <?php foreach ($query->fetchAll() as $comment) { ?>
        <p><strong><?= htmlspecialchars($comment['first_name']) ?> :</strong> <?= htmlspecialchars($comment['content']) ?></p>
    <?php } ?>
    <?php if (isset($_SESSION['user'])) { ?>
        <form method="POST">
            <textarea name="comment" class="form-control mb-2" required></textarea>
            <button type="submit" class="btn btn-primary">Commenter</button>
        </form>
    <?php } else { ?>
        <p><a href="login.php">Connectez-vous</a> pour commenter.</p>
    <?php } ?>
<?php } ?>
<?php if (false) { // ancien contenu statique, conservé mais non affiché ?>
<div class="row flex-lg-row-reverse align-items-center g-5 py-5">
    <div class="col-10 col-sm-8 col-lg-6">
        <img src="/uploads/articles/3-devops.png" class="d-block mx-lg-auto img-fluid" alt="Bootstrap Themes" width="700" height="500" loading="lazy">
    </div>
    <div class="col-lg-6">
        <h1 class="display-5 fw-bold text-body-emphasis lh-1 mb-3">Les meilleurs outils DevOps</h1>
        <p class="lead">Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolores, amet. Cum labore possimus ad vitae minima nesciunt commodi eos.
            Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolores, amet. Cum labore possimus ad vitae minima nesciunt commodi eos.
sudo mariadb TP < commentaires.sql            Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolores, amet. Cum labore possimus ad vitae minima nesciunt commodi eos.
            Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolores, amet. Cum labore possimus ad vitae minima nesciunt commodi eos.
            Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolores, amet. Cum labore possimus ad vitae minima nesciunt commodi eos.</p>
    </div>
</div>


<?php } ?>
<?php require_once __DIR__ . "/templates/footer.php"; ?>