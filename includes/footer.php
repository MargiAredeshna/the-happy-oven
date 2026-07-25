<?php
/**
 * The Happy Oven - Site Footer
 */
?>
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <h5><i class="bi bi-cup-hot-fill me-2"></i><?= SITE_NAME ?></h5>
                    <p class="brand-desc"><?= SITE_TAGLINE ?>. We bake fresh cakes, breads, pastries, and more every day with love and the finest ingredients.</p>
                    <div class="social-links">
                        <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                        <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                        <a href="#" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
                        <a href="#" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h5>Quick Links</h5>
                    <a href="<?= SITE_URL ?>/index.php">Home</a>
                    <a href="<?= SITE_URL ?>/shop.php">Shop</a>
                    <a href="<?= SITE_URL ?>/about.php">About Us</a>
                    <a href="<?= SITE_URL ?>/contact.php">Contact</a>
                    <a href="<?= SITE_URL ?>/faq.php">FAQ</a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5>Customer Care</h5>
                    <a href="<?= SITE_URL ?>/account.php">My Account</a>
                    <a href="<?= SITE_URL ?>/cart.php">Shopping Cart</a>
                    <a href="<?= SITE_URL ?>/privacy.php">Privacy Policy</a>
                    <a href="<?= SITE_URL ?>/terms.php">Terms &amp; Conditions</a>
                    <a href="<?= SITE_URL ?>/returns.php">Return &amp; Refund</a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5>Visit Us</h5>
                    <p class="mb-2"><i class="bi bi-geo-alt me-2"></i><?= SITE_ADDRESS ?></p>
                    <p class="mb-2"><i class="bi bi-telephone me-2"></i><?= SITE_PHONE ?></p>
                    <p class="mb-2"><i class="bi bi-envelope me-2"></i><?= SITE_EMAIL ?></p>
                    <p class="mb-0"><i class="bi bi-clock me-2"></i>Mon–Sat: 8am – 8pm</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p class="mb-0">&copy; <?= date('Y') ?> <?= SITE_NAME ?>. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Custom JS -->
    <script src="<?= SITE_URL ?>/js/main.js"></script>
</body>
</html>
