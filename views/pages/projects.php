<?php ob_start();
require_once __DIR__ . "/../../controllers/controller.php";
$projectController = new \controllers\ProjectController();
// $lastprojects = $projectController->all();

?>
<section class="hero">
    <p>Nous œuvrons pour l’inclusion numérique à travers la formation, l’accès aux outils et l’innovation.</p>
</section>

<section class="projects-preview">
    <h2>Nos projets</h2>
    <?php if (isset($projects)): ?>
    <div class="projects-grid">
        <?php foreach ($projects as $project): ?>
            <div class="project-card"  style="background-image: url('<?= $project['image'] ?>'); background-size: cover; background-position: center; background-repeat: no-repeat;">
                <!-- <img src="<?= $project['image'] ?>" alt="<?= $project['title'] ?>"> -->
                <h3><?= $project['title'] ?></h3>
                <p><?= substr($project['description'], 0, 80) ?>...</p>
                <a href="/projects/show/<?= $project['id'] ?>">En savoir plus</a>
            </div>
        <?php endforeach; ?>
    </div>
    <?php else : ?>
        <span> Aucun projet ... </span>
    <?php endif; ?>
</section>
<?php $content = ob_get_clean(); ?>
<?php include __DIR__ . '/../layouts/defaultLayout.php'; ?>
