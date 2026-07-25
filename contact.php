<?php
/**
 * Contact Us
 */
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Contact Us';
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request.';
    }

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '') $errors[] = 'Name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
    if ($message === '') $errors[] = 'Message is required.';

    if (empty($errors)) {
        $pdo->prepare('INSERT INTO contact_messages (name, email, phone, subject, message) VALUES (?,?,?,?,?)')
            ->execute([$name, $email, $phone, $subject, $message]);
        $success = 'Thank you! Your message has been sent. We will get back to you soon.';
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-banner">
    <div class="container">
        <h1>Contact Us</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/index.php">Home</a></li>
                <li class="breadcrumb-item active">Contact</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <h3 class="mb-4">Get in Touch</h3>
                <div class="contact-info-card">
                    <div class="icon"><i class="bi bi-geo-alt-fill"></i></div>
                    <div>
                        <strong>Address</strong>
                        <p class="mb-0 text-muted"><?= SITE_ADDRESS ?></p>
                    </div>
                </div>
                <div class="contact-info-card">
                    <div class="icon"><i class="bi bi-telephone-fill"></i></div>
                    <div>
                        <strong>Phone</strong>
                        <p class="mb-0 text-muted"><?= SITE_PHONE ?></p>
                    </div>
                </div>
                <div class="contact-info-card">
                    <div class="icon"><i class="bi bi-envelope-fill"></i></div>
                    <div>
                        <strong>Email</strong>
                        <p class="mb-0 text-muted"><?= SITE_EMAIL ?></p>
                    </div>
                </div>
                <div class="contact-info-card">
                    <div class="icon"><i class="bi bi-clock-fill"></i></div>
                    <div>
                        <strong>Hours</strong>
                        <p class="mb-0 text-muted">Mon–Sat: 8:00 AM – 8:00 PM<br>Sunday: 9:00 AM – 6:00 PM</p>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="#" class="btn btn-outline-bakery btn-sm me-1"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="btn btn-outline-bakery btn-sm me-1"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="btn btn-outline-bakery btn-sm"><i class="bi bi-twitter-x"></i></a>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="account-content form-bakery">
                    <h4 class="mb-4">Send a Message</h4>
                    <?php if ($success): ?>
                    <div class="alert alert-success alert-bakery"><?= clean($success) ?></div>
                    <?php endif; ?>
                    <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger alert-bakery">
                        <?php foreach ($errors as $e): ?><div><?= clean($e) ?></div><?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                    <?php if (!$success): ?>
                    <form method="POST" class="needs-validation" novalidate>
                        <?= csrfField() ?>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Name *</label>
                                <input type="text" name="name" class="form-control" required value="<?= clean($_POST['name'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email *</label>
                                <input type="email" name="email" class="form-control" required value="<?= clean($_POST['email'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone</label>
                                <input type="text" name="phone" class="form-control" value="<?= clean($_POST['phone'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Subject</label>
                                <input type="text" name="subject" class="form-control" value="<?= clean($_POST['subject'] ?? '') ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Message *</label>
                                <textarea name="message" class="form-control" rows="5" required><?= clean($_POST['message'] ?? '') ?></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-bakery">Send Message</button>
                            </div>
                        </div>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="map-container mt-5">
            <iframe src="https://maps.google.com/maps?q=Mumbai&t=&z=13&ie=UTF8&iwloc=&output=embed" allowfullscreen loading="lazy" title="Bakery location map"></iframe>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
