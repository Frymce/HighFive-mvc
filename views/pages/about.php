<?php ob_start(); ?>
<section class="about">
    <h1>À propos de <span>Tech For All</span></h1>
    <p>
        Tech For All est une organisation à but non lucratif engagée dans la promotion
        de l’inclusion numérique en Afrique. Nous croyons que chaque individu, peu importe
        son origine, doit avoir accès aux outils numériques pour apprendre, travailler et innover.
    </p>

    <h2>Nos objectifs</h2>
    <ul>
        <li>Former les jeunes et les femmes aux compétences numériques essentielles</li>
        <li>Faciliter l’accès à Internet et aux équipements informatiques</li>
        <li>Soutenir les entrepreneurs du digital en zone rurale</li>
    </ul>

    <h2>Notre vision</h2>
    <p>Un monde où personne n’est laissé de côté dans la révolution numérique.</p>
</section>
<?php $content = ob_get_clean(); ?>
<?php include __DIR__ . '/../layouts/defaultLayout.php'; ?>
