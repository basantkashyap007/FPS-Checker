<?php
/**
 * Disclaimer Page
 */

$page_seo = array(
    'title' => 'Disclaimer - FPS Checker',
    'description' => 'Important disclaimer and terms regarding FPS Checker usage.',
    'keywords' => 'disclaimer, terms, important notice',
    'image' => '/assets/images/og-disclaimer.png'
);

$canonical_url = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . '/disclaimer.php';

include 'common-header.php';
?>

<main class="main-content">
    <div class="container">
        <div class="page-header">
            <h1 class="page-title">Disclaimer</h1>
            <p class="page-subtitle">Important Information and Terms of Use</p>
        </div>
        
        <article class="legal-content">
            <section class="legal-section">
                <h2>General Disclaimer</h2>
                <p>FPS Checker is provided "AS IS" without warranties of any kind. We make no representations or 
                warranties regarding the accuracy, completeness, or reliability of the information provided by our tools.</p>
            </section>
            
            <section class="legal-section">
                <h2>No Liability</h2>
                <p>FPS Checker shall not be liable for:</p>
                <ul>
                    <li>Any direct, indirect, incidental, or consequential damages</li>
                    <li>Loss of data, revenue, or profits</li>
                    <li>Hardware or software damage</li>
                    <li>System performance issues</li>
                    <li>Any other losses arising from the use of our tools</li>
                </ul>
            </section>
            
            <section class="legal-section">
                <h2>Accuracy of Information</h2>
                <p>While we strive to provide accurate results, FPS measurements can be affected by:</p>
                <ul>
                    <li>Browser performance and implementation</li>
                    <li>System load and background processes</li>
                    <li>Hardware capabilities and limitations</li>
                    <li>Driver software and operating system</li>
                    <li>Network and connection factors</li>
                </ul>
                <p>Test results may not reflect real-world performance in all scenarios.</p>
            </section>
            
            <section class="legal-section">
                <h2>Not Medical or Professional Advice</h2>
                <p>FPS Checker is not a professional diagnostic tool. For serious performance issues, 
                consult with qualified IT professionals or hardware manufacturers.</p>
            </section>
            
            <section class="legal-section">
                <h2>Browser Compatibility</h2>
                <p>FPS Checker works best on modern browsers. Some features may not work on:</p>
                <ul>
                    <li>Older browser versions</li>
                    <li>Internet Explorer</li>
                    <li>Browsers with JavaScript disabled</li>
                    <li>Mobile browsers with limited capabilities</li>
                </ul>
            </section>
            
            <section class="legal-section">
                <h2>Third-Party Content</h2>
                <p>Our website may contain links to third-party websites. We are not responsible for:</p>
                <ul>
                    <li>The content of external websites</li>
                    <li>Privacy practices of third-party sites</li>
                    <li>Any damages resulting from using external links</li>
                </ul>
            </section>
            
            <section class="legal-section">
                <h2>No Guarantee of Uninterrupted Service</h2>
                <p>While we strive for high availability, we do not guarantee:</p>
                <ul>
                    <li>Uninterrupted access to our services</li>
                    <li>Continuous operation without downtime</li>
                    <li>Data persistence or backup</li>
                    <li>Availability on all devices and platforms</li>
                </ul>
            </section>
            
            <section class="legal-section">
                <h2>User Responsibility</h2>
                <p>Users are responsible for:</p>
                <ul>
                    <li>Maintaining backup copies of important data</li>
                    <li>Using antivirus and security software</li>
                    <li>Understanding hardware and software limitations</li>
                    <li>Complying with all applicable laws and regulations</li>
                </ul>
            </section>
            
            <section class="legal-section">
                <h2>Modifications</h2>
                <p>FPS Checker reserves the right to:</p>
                <ul>
                    <li>Modify or discontinue services at any time</li>
                    <li>Update or change tool functionality</li>
                    <li>Remove features or add new ones</li>
                    <li>Modify this disclaimer as needed</li>
                </ul>
            </section>
            
            <section class="legal-section">
                <h2>Jurisdictional Issues</h2>
                <p>FPS Checker is provided worldwide. Users are responsible for ensuring compliance with local laws 
                and regulations in their jurisdiction.</p>
            </section>
            
            <section class="legal-section">
                <h2>Contact for Disclaimer Changes</h2>
                <p>If you have questions about this disclaimer, please <a href="/contact.php">contact us</a>. 
                We may update this disclaimer at any time without notice.</p>
            </section>
        </article>
    </div>
</main>

<?php include 'footer.php'; ?>
