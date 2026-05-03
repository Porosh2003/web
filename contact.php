<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

$contactName = 'Porosh Ullah';
$phoneDisplay = '+8801861213123';
$phoneTel = '+8801861213123';
$whatsappDisplay = '+8801861213123';
$whatsappWaMe = '8801861213123';
$email = 'poroshullah2003@gmail.com';

$pageTitle = 'Contact';
$bodyClass = 'page-contact';
require __DIR__ . '/header.php';
?>

<nav class="breadcrumb" aria-label="Breadcrumb">
    <ol class="breadcrumb__list">
        <li><a href="index.php">Home</a></li>
        <li aria-current="page">Contact</li>
    </ol>
</nav>

<header class="contact-hero">
    <h1 class="contact-hero__title">Contact</h1>
    <p class="contact-hero__lead">Get in touch using any of the details below.</p>
</header>

<section class="contact-card card-surface" aria-labelledby="contact-details-heading">
    <h2 id="contact-details-heading" class="visually-hidden">Contact details</h2>
    <dl class="contact-dl">
        <div>
            <dt>Name</dt>
            <dd><?= htmlspecialchars($contactName, ENT_QUOTES, 'UTF-8') ?></dd>
        </div>
        <div>
            <dt>Phone</dt>
            <dd><a href="tel:<?= htmlspecialchars($phoneTel, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($phoneDisplay, ENT_QUOTES, 'UTF-8') ?></a></dd>
        </div>
        <div>
            <dt>WhatsApp</dt>
            <dd>
                <a href="https://wa.me/<?= htmlspecialchars($whatsappWaMe, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer"><?= htmlspecialchars($whatsappDisplay, ENT_QUOTES, 'UTF-8') ?></a>
            </dd>
        </div>
        <div>
            <dt>Email</dt>
            <dd><a href="mailto:<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?></a></dd>
        </div>
    </dl>
</section>

<p class="back-row">
    <a class="text-link" href="index.php">← Back to home</a>
</p>

<?php
require __DIR__ . '/footer.php';
