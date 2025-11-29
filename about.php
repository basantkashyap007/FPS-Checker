<?php
/**
 * About Page
 * Information about FPS Checker project
 */

$page_seo = array(
    'title' => 'About FPS Checker - Free Frame Rate Testing Tool',
    'description' => 'Learn about FPS Checker, a free online tool for testing and monitoring frame rate performance without downloads or installations.',
    'keywords' => 'about fps checker, about us, frame rate tool, fps testing',
    'image' => '/assets/images/og-about.png'
);

$canonical_url = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . '/about.php';

include 'common-header.php';
?>

<main class="main-content">
    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">About FPS Checker</h1>
            <p class="page-subtitle">Free, reliable frame rate monitoring and testing</p>
        </div>
        
        <!-- Main Content -->
        <article class="content-area">
            <section class="content-section">
                <h2>Our Mission</h2>
                <p>FPS Checker was created to provide gamers, developers, and performance enthusiasts with a free, 
                easy-to-use tool for monitoring and testing frame rate performance. We believe everyone should have 
                access to reliable performance testing tools without downloads, installations, or subscriptions.</p>
            </section>
            
            <section class="content-section">
                <h2>What We Offer</h2>
                <p>Our comprehensive suite of tools includes:</p>
                <ul class="feature-list">
                    <li><strong>FPS Checker:</strong> Real-time frame rate monitoring with multiple FPS options</li>
                    <li><strong>TestUFO:</strong> Advanced motion and frame rate testing with multiple patterns</li>
                    <li><strong>Frame Rate Display:</strong> Visualization tools for understanding your display performance</li>
                    <li><strong>Screen Resolution:</strong> Instant detection of your display specifications</li>
                    <li><strong>Pixel Density Calculator:</strong> PPI and display metrics analysis</li>
                    <li><strong>Monitor Specs:</strong> Detailed monitor capabilities and information</li>
                </ul>
            </section>
            
            <section class="content-section">
                <h2>Why Choose FPS Checker?</h2>
                <div class="benefits-grid">
                    <div class="benefit-item">
                        <h3>No Installation</h3>
                        <p>Run directly in your browser. No downloads or installations required.</p>
                    </div>
                    <div class="benefit-item">
                        <h3>Completely Free</h3>
                        <p>All tools are free to use. No subscriptions, no hidden fees.</p>
                    </div>
                    <div class="benefit-item">
                        <h3>Accurate Results</h3>
                        <p>Professional-grade testing with real-time performance analysis.</p>
                    </div>
                    <div class="benefit-item">
                        <h3>Cross-Platform</h3>
                        <p>Works on desktop, tablet, and mobile devices.</p>
                    </div>
                    <div class="benefit-item">
                        <h3>Privacy First</h3>
                        <p>All testing happens locally. We don't store or transmit your data.</p>
                    </div>
                    <div class="benefit-item">
                        <h3>Always Improving</h3>
                        <p>New tools and features added regularly based on user feedback.</p>
                    </div>
                </div>
            </section>
            
            <section class="content-section">
                <h2>How It Works</h2>
                <p>FPS Checker uses your browser's rendering capabilities to accurately measure frame rates. 
                The tools monitor actual frame delivery and provide statistics on:</p>
                <ul>
                    <li>Current frames per second</li>
                    <li>Average FPS over time</li>
                    <li>Minimum and maximum FPS recorded</li>
                    <li>Frame consistency and stability</li>
                    <li>Display specifications and capabilities</li>
                </ul>
            </section>
            
            <section class="content-section">
                <h2>Who Can Benefit?</h2>
                <ul class="benefit-list">
                    <li><strong>Gamers:</strong> Verify your frame rate and optimize gaming performance</li>
                    <li><strong>Developers:</strong> Test rendering performance and browser capabilities</li>
                    <li><strong>Content Creators:</strong> Monitor display performance for streaming and recording</li>
                    <li><strong>System Administrators:</strong> Verify hardware performance capabilities</li>
                    <li><strong>Performance Enthusiasts:</strong> Analyze and optimize system performance</li>
                </ul>
            </section>
            
            <section class="content-section">
                <h2>Technical Details</h2>
                <p>FPS Checker is built with modern web technologies:</p>
                <ul>
                    <li>HTML5 Canvas for rendering</li>
                    <li>requestAnimationFrame for accurate frame timing</li>
                    <li>JavaScript performance monitoring APIs</li>
                    <li>Responsive design for all devices</li>
                    <li>No external dependencies or tracking</li>
                </ul>
            </section>
            
            <section class="content-section">
                <h2>Contact & Support</h2>
                <p>We're constantly working to improve FPS Checker. If you have questions, suggestions, or encounter 
                any issues, please <a href="/contact.php">get in touch with us</a>. Your feedback helps us make better tools.</p>
            </section>
        </article>
    </div>
</main>

<?php include 'footer.php'; ?>
