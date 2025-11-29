<?php
/**
 * 404 Not Found Page
 */

http_response_code(404);

$page_seo = array(
    'title' => 'Page Not Found - FPS Checker',
    'description' => 'The page you are looking for does not exist.',
    'keywords' => '404, not found',
    'image' => '/assets/images/og-404.png'
);

$canonical_url = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . '/404.php';

include 'common-header.php';
?>

<main class="main-content">
    <div class="container">
        <div class="error-container" style="text-align: center; padding: 4rem 2rem;">
            <h1 style="font-size: 4rem; color: var(--color-error); margin-bottom: 1rem;">404</h1>
            <h2 style="color: var(--color-primary); margin-bottom: 1rem;">Page Not Found</h2>
            <p style="color: var(--color-text-secondary); margin-bottom: 2rem; font-size: 1.1rem;">
                The page you are looking for might have been removed or the URL is incorrect.
            </p>
            
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <a href="/" class="btn btn-primary btn-large">
                    <span class="btn-icon">🏠</span> Back to Home
                </a>
                <a href="/tools/" class="btn btn-secondary btn-large">
                    <span class="btn-icon">🛠</span> View Tools
                </a>
                <a href="/contact.php" class="btn btn-secondary btn-large">
                    <span class="btn-icon">📧</span> Contact Us
                </a>
            </div>
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>
