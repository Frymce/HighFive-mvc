<?php ob_start(); ?>
<section class="contact">
    <h1>Contactez-nous</h1>
    <p>Une question, une idée ou une collaboration ? Envoyez-nous un message.</p>

    <form action="/contact" method="POST" class="contact-form">
        <label>Nom complet</label>
        <input type="text" name="name" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Message</label>
        <textarea name="message" rows="5" required></textarea>

        <button type="submit" class="btn">Envoyer</button>
    </form>
</section>
<?php $content = ob_get_clean(); ?>
<?php include __DIR__ . '/../layouts/defaultLayout.php'; ?>
