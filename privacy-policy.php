<?php
/**
 * Privacy Policy Page
 */

$page_seo = array(
    'title' => 'Privacy Policy - FPS Checker',
    'description' => 'Read our privacy policy to understand how we protect your data and privacy.',
    'keywords' => 'privacy policy, data protection, privacy',
    'image' => '/assets/images/og-privacy.png'
);

$canonical_url = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . '/privacy-policy.php';

include 'common-header.php';
?>

<main class="main-content">
    <div class="container">
        <div class="page-header">
            <h1 class="page-title">Privacy Policy</h1>
            <p class="page-subtitle">Last Updated: November 2024</p>
        </div>
        
        <article class="legal-content">
            <section class="legal-section">
                <h2>Introduction</h2>
                <p>FPS Checker ("we," "our," or "us") is committed to protecting your privacy. This Privacy Policy 
                explains how we collect, use, and protect your information when you use our website and tools.</p>
            </section>
            
            <section class="legal-section">
                <h2>Information We Collect</h2>
                <h3>Information You Provide</h3>
                <ul>
                    <li>Contact form submissions (name, email, message)</li>
                    <li>Support requests and inquiries</li>
                    <li>Feedback and suggestions</li>
                </ul>
                
                <h3>Information Collected Automatically</h3>
                <ul>
                    <li>Browser type and version</li>
                    <li>Operating system</li>
                    <li>IP address (for security purposes only)</li>
                    <li>Pages visited and time spent</li>
                    <li>Referring website</li>
                </ul>
                
                <h3>Information NOT Collected</h3>
                <ul>
                    <li>FPS test results are NOT stored or transmitted</li>
                    <li>Display specifications are NOT sent to our servers</li>
                    <li>Personal identification data is NOT extracted from your device</li>
                    <li>All testing happens locally in your browser</li>
                </ul>
            </section>
            
            <section class="legal-section">
                <h2>How We Use Your Information</h2>
                <ul>
                    <li>To respond to your inquiries and support requests</li>
                    <li>To improve our tools and services</li>
                    <li>To analyze usage patterns and troubleshoot issues</li>
                    <li>To comply with legal obligations</li>
                    <li>To detect and prevent abuse</li>
                </ul>
            </section>
            
            <section class="legal-section">
                <h2>Data Security</h2>
                <p>We implement industry-standard security measures to protect your information:</p>
                <ul>
                    <li>HTTPS encryption for all connections</li>
                    <li>Secure data transmission protocols</li>
                    <li>Regular security audits</li>
                    <li>Limited access to personal data</li>
                </ul>
            </section>
            
            <section class="legal-section">
                <h2>Cookies and Tracking</h2>
                <p>FPS Checker uses minimal cookies:</p>
                <ul>
                    <li>Session cookies for website functionality</li>
                    <li>Analytics cookies (if enabled)</li>
                    <li>Preference cookies for your settings</li>
                </ul>
                <p>You can disable cookies in your browser settings. This may affect functionality of some features.</p>
            </section>
            
            <section class="legal-section">
                <h2>Third-Party Services</h2>
                <p>We may use third-party services for:</p>
                <ul>
                    <li>Analytics (Google Analytics)</li>
                    <li>Hosting and CDN services</li>
                    <li>Email delivery</li>
                    <li>Payment processing (if applicable)</li>
                </ul>
                <p>These services have their own privacy policies. We encourage you to review them.</p>
            </section>
            
            <section class="legal-section">
                <h2>Your Rights</h2>
                <p>You have the right to:</p>
                <ul>
                    <li>Access the personal data we hold about you</li>
                    <li>Request correction of inaccurate data</li>
                    <li>Request deletion of your data</li>
                    <li>Opt-out of marketing communications</li>
                    <li>Data portability</li>
                </ul>
            </section>
            
            <section class="legal-section">
                <h2>Contact Us</h2>
                <p>If you have questions about this Privacy Policy or our privacy practices, please <a href="/contact.php">contact us</a>.</p>
            </section>
            
            <section class="legal-section">
                <h2>Changes to This Policy</h2>
                <p>We may update this Privacy Policy periodically. We will notify you of significant changes 
                by posting the updated policy on our website with an updated "Last Updated" date.</p>
            </section>
        </article>
    </div>
</main>

<?php include 'footer.php'; ?>
