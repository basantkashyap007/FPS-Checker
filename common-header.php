<?php
/**
 * Common Header File
 * Included in all pages to provide consistent <head> section
 * Contains meta tags, SEO optimization, and shared resources
 */

// Get current page for SEO customization
$current_page = basename($_SERVER['PHP_SELF'], '.php');

// Define SEO metadata per page (can be customized in each file)
$seo_data = array(
    'index' => array(
        'title' => 'FPS Checker - Monitor Your Frame Rate Performance',
        'description' => 'Free online FPS checker tool. Monitor your frame rate performance in real-time with multiple frame rate options and TestUFO support.',
        'keywords' => 'fps checker, frame rate, performance test, fps monitor, screen test',
        'image' => '/assets/images/og-image.png'
    ),
    'about' => array(
        'title' => 'About FPS Checker - Free Frame Rate Testing Tool',
        'description' => 'Learn about FPS Checker, your reliable online tool for testing frame rate performance.',
        'keywords' => 'about fps checker, frame rate tools',
        'image' => '/assets/images/og-image.png'
    ),
    'contact' => array(
        'title' => 'Contact Us - FPS Checker',
        'description' => 'Get in touch with the FPS Checker team. Send us your feedback and questions.',
        'keywords' => 'contact fps checker, feedback',
        'image' => '/assets/images/og-image.png'
    ),
    'privacy-policy' => array(
        'title' => 'Privacy Policy - FPS Checker',
        'description' => 'Read our privacy policy to understand how we protect your data.',
        'keywords' => 'privacy policy, data protection',
        'image' => '/assets/images/og-image.png'
    ),
    'disclaimer' => array(
        'title' => 'Disclaimer - FPS Checker',
        'description' => 'Important disclaimer information for FPS Checker usage.',
        'keywords' => 'disclaimer, terms',
        'image' => '/assets/images/og-image.png'
    )
);

// Allow individual pages to override SEO data
if (!isset($page_seo)) {
    $page_seo = isset($seo_data[$current_page]) ? $seo_data[$current_page] : $seo_data['index'];
}

// Fallback canonical URL
if (!isset($canonical_url)) {
    $canonical_url = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo htmlspecialchars($page_seo['description']); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($page_seo['keywords']); ?>">
    <meta name="author" content="FPS Checker">
    
    <!-- Open Graph for Social Media -->
    <meta property="og:title" content="<?php echo htmlspecialchars($page_seo['title']); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($page_seo['description']); ?>">
    <meta property="og:image" content="<?php echo htmlspecialchars($page_seo['image']); ?>">
    <meta property="og:type" content="website">
    
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($page_seo['title']); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($page_seo['description']); ?>">
    
    <!-- Canonical URL -->
    <link rel="canonical" href="<?php echo htmlspecialchars($canonical_url); ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="/assets/images/favicon.svg">
    
    <!-- CSS Resources -->
    <link rel="stylesheet" href="/assets/css/reset.css">
    <link rel="stylesheet" href="/assets/css/variables.css">
    <link rel="stylesheet" href="/assets/css/typography.css">
    <link rel="stylesheet" href="/assets/css/layout.css">
    <link rel="stylesheet" href="/assets/css/components.css">
    <link rel="stylesheet" href="/assets/css/responsive.css">
    
    <title><?php echo htmlspecialchars($page_seo['title']); ?></title>
    
    <!-- Google Analytics Placeholder -->
    <!-- Replace with your actual GA code -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=GA_MEASUREMENT_ID"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'GA_MEASUREMENT_ID');
    </script>
</head>
<body>
    <!-- Navigation Header -->
    <header class="site-header">
        <div class="container">
            <div class="header-content">
                <a href="/" class="logo">
                    <span class="logo-icon">📊</span>
                    <span class="logo-text">FPS Checker</span>
                </a>
                
                <nav class="main-nav" role="navigation" aria-label="Main Navigation">
                    <ul class="nav-list">
                        <li><a href="/" class="nav-link <?php echo ($current_page === 'index') ? 'active' : ''; ?>">FPS Checker</a></li>
                        <li><a href="/tools/" class="nav-link">Tools</a></li>
                        <li><a href="/about.php" class="nav-link <?php echo ($current_page === 'about') ? 'active' : ''; ?>">About</a></li>
                        <li><a href="/contact.php" class="nav-link <?php echo ($current_page === 'contact') ? 'active' : ''; ?>">Contact</a></li>
                    </ul>
                </nav>
                
                <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Toggle Mobile Menu" aria-expanded="false">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </header>
    
    <!-- Ads Container -->
    <?php include 'ads.php'; ?>
    
    <!-- Main Content Wrapper -->
    <div class="page-wrapper">
