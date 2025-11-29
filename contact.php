<?php
/**
 * Contact Page
 * Contact form and information
 */

$page_seo = array(
    'title' => 'Contact Us - FPS Checker Support',
    'description' => 'Get in touch with the FPS Checker team. Send us your feedback, questions, and suggestions.',
    'keywords' => 'contact, support, feedback, get in touch',
    'image' => '/assets/images/og-contact.png'
);

$canonical_url = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . '/contact.php';

include 'common-header.php';
?>

<main class="main-content">
    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">Contact Us</h1>
            <p class="page-subtitle">We'd love to hear from you</p>
        </div>
        
        <!-- Content Grid -->
        <div class="contact-grid">
            <!-- Contact Form -->
            <article class="contact-form-section card">
                <h2 class="card-title">Send us a Message</h2>
                
                <form id="contactForm" class="contact-form">
                    <div class="form-group">
                        <label for="contactName">Name *</label>
                        <input 
                            type="text" 
                            id="contactName" 
                            name="name" 
                            class="form-input" 
                            required
                            aria-label="Your name"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="contactEmail">Email *</label>
                        <input 
                            type="email" 
                            id="contactEmail" 
                            name="email" 
                            class="form-input" 
                            required
                            aria-label="Your email address"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="contactSubject">Subject *</label>
                        <input 
                            type="text" 
                            id="contactSubject" 
                            name="subject" 
                            class="form-input" 
                            required
                            aria-label="Message subject"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="contactCategory">Category</label>
                        <select id="contactCategory" name="category" class="form-input">
                            <option value="feedback">Feedback</option>
                            <option value="bug">Bug Report</option>
                            <option value="suggestion">Feature Suggestion</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="contactMessage">Message *</label>
                        <textarea 
                            id="contactMessage" 
                            name="message" 
                            class="form-input" 
                            rows="6" 
                            required
                            aria-label="Your message"
                        ></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-large">
                        <span class="btn-icon">📧</span> Send Message
                    </button>
                    
                    <div id="formStatus" class="form-status"></div>
                </form>
            </article>
            
            <!-- Contact Info -->
            <aside class="contact-info-section card">
                <h2 class="card-title">Get In Touch</h2>
                
                <div class="contact-info-item">
                    <h3 class="info-item-title">Email</h3>
                    <p><a href="mailto:support@fpschecker.com">support@fpschecker.com</a></p>
                </div>
                
                <div class="contact-info-item">
                    <h3 class="info-item-title">Response Time</h3>
                    <p>We typically respond within 24-48 hours</p>
                </div>
                
                <div class="contact-info-item">
                    <h3 class="info-item-title">Follow Us</h3>
                    <div class="social-links">
                        <a href="#" class="social-link" aria-label="Follow on Twitter">
                            <span class="icon">𝕏</span>
                        </a>
                        <a href="#" class="social-link" aria-label="Follow on Facebook">
                            <span class="icon">f</span>
                        </a>
                        <a href="#" class="social-link" aria-label="Follow on GitHub">
                            <span class="icon">⚙</span>
                        </a>
                    </div>
                </div>
                
                <div class="contact-info-item">
                    <h3 class="info-item-title">Help & FAQ</h3>
                    <p>Check our FAQ section for common questions and troubleshooting tips.</p>
                </div>
            </aside>
        </div>
        
        <!-- FAQ Section -->
        <section class="faq-section">
            <h2 class="section-title">Frequently Asked Questions</h2>
            
            <div class="faq-grid">
                <article class="faq-item card">
                    <h3>Is FPS Checker safe to use?</h3>
                    <p>Yes, completely! All testing happens locally in your browser. We don't transmit, store, or track any data.</p>
                </article>
                
                <article class="faq-item card">
                    <h3>Does FPS Checker work on mobile?</h3>
                    <p>Yes! FPS Checker is fully responsive and works on desktop, tablet, and mobile devices.</p>
                </article>
                
                <article class="faq-item card">
                    <h3>Why is my FPS lower than expected?</h3>
                    <p>FPS can be affected by CPU/GPU load, browser tabs, background applications, and driver settings.</p>
                </article>
                
                <article class="faq-item card">
                    <h3>Can I use FPS Checker for gaming?</h3>
                    <p>FPS Checker is for testing display and system performance, not for in-game FPS measurement.</p>
                </article>
                
                <article class="faq-item card">
                    <h3>What's the difference between FPS and refresh rate?</h3>
                    <p>Refresh rate is your display's capability (Hz). FPS is what your system delivers based on hardware performance.</p>
                </article>
                
                <article class="faq-item card">
                    <h3>Do I need special software?</h3>
                    <p>No! FPS Checker runs entirely in your browser. No downloads, installations, or admin rights needed.</p>
                </article>
            </div>
        </section>
    </div>
</main>

<script src="/assets/js/contact-form.js" defer></script>

<?php include 'footer.php'; ?>
