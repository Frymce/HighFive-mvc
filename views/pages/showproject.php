<?php ob_start(); ?>

<section class="projects-grid">
    <?php if (isset($project) && $project): ?>
        <h1><?= htmlspecialchars($project['title']) ?></h1>
        <img src="<?= htmlspecialchars($project['image']) ?>" alt="Image du projet <?= htmlspecialchars($project['title']) ?>" class="project-image">
        <div class="project-content">
            <p><?= nl2br(htmlspecialchars($project['description'])) ?></p>
        </div>
        <a href="/projects" class="btn">Retour aux projets</a>
    <?php else: ?>
        <h1>Projet non trouvé</h1>
        <p>Le projet que vous cherchez n'existe pas ou a été déplacé.</p>
        <a href="/projects" class="btn">Voir tous les projets</a>
    <?php endif; ?>
</section>

<?php $content = ob_get_clean(); ?>
<?php include __DIR__ . '/../layouts/defaultLayout.php' ?>