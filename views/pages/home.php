<?php ob_start(); 


?>
<section class="hero">
    <h1>Bienvenue chez <span>Tech For All</span></h1>
    <p>Nous œuvrons pour l’inclusion numérique à travers la formation, l’accès aux outils et l’innovation.</p>
    <a href="/projects" class="btn">Découvrir nos projets</a>
</section>

<section class="projects-preview">
    <h2>Nos projets récents</h2>
    <div class="projects-grid">
        <?php foreach ($lastprojects as $project): ?>
            <div class="project-card">
                <img style="width: 100%; height: 100%; object-fit: cover;" src="<?= $project['image'] ?>" alt="<?= $project['title'] ?>">
                <h3><?= $project['title'] ?></h3>
                <p><?= substr($project['description'], 0, 80) ?>...</p>
                <a href="/projects/show/<?= $project['id'] ?>">En savoir plus</a>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php $content = ob_get_clean(); ?>
<?php include __DIR__ . '/../layouts/defaultLayout.php'; ?>
