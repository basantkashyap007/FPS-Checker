<?php
/**
 * FPS Checker - Main Homepage
 * Real-time frame rate monitoring tool
 */

// Override SEO data for this page
$page_seo = array(
    'title' => 'FPS Checker - Monitor Your Frame Rate Performance in Real-Time',
    'description' => 'Free online FPS checker tool. Monitor your frame rate performance with multiple refresh rates (30, 60, 120, 240 FPS) and TestUFO support. No downloads needed.',
    'keywords' => 'fps checker, frame rate monitor, fps test, refresh rate, performance test, fps counter',
    'image' => '/assets/images/og-fps-checker.png'
);

$canonical_url = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . '/';

include 'common-header.php';
?>

<main class="main-content">
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">Monitor Your Frame Rate in Real-Time</h1>
                <p class="hero-subtitle">Free FPS checker with multiple frame rate options and performance analysis</p>
            </div>
        </div>
    </section>
    
    <!-- FPS Checker Tool -->
    <section class="fps-checker-section">
        <div class="container">
            <div class="fps-checker-wrapper">
                <!-- Control Panel -->
                <aside class="fps-controls">
                    <h2 class="controls-title">FPS Settings</h2>
                    
                    <div class="control-group">
                        <label for="fpsSelect">Frame Rate:</label>
                        <select id="fpsSelect" class="form-input">
                            <option value="30">30 FPS</option>
                            <option value="60" selected>60 FPS</option>
                            <option value="120">120 FPS</option>
                            <option value="144">144 FPS</option>
                            <option value="240">240 FPS</option>
                            <option value="360">360 FPS</option>
                        </select>
                    </div>
                    
                    <div class="control-group">
                        <label for="durationInput">Duration (minutes):</label>
                        <input 
                            type="number" 
                            id="durationInput" 
                            class="form-input" 
                            value="1" 
                            min="1" 
                            max="999"
                            aria-label="Test duration in minutes"
                        >
                    </div>
                    
                    <div class="button-group">
                        <button id="startBtn" class="btn btn-primary btn-large">
                            <span class="btn-icon">▶</span> Start Test
                        </button>
                        <button id="stopBtn" class="btn btn-secondary btn-large" disabled>
                            <span class="btn-icon">⏹</span> Stop
                        </button>
                    </div>
                </aside>
                
                <!-- Display Canvas -->
                <article class="fps-display">
                    <canvas 
                        id="fpsCanvas" 
                        class="fps-canvas"
                        role="img"
                        aria-label="FPS display canvas"
                    ></canvas>
                    
                    <!-- Stats Overlay -->
                    <div class="fps-stats">
                        <div class="stat-item">
                            <span class="stat-label">Current FPS:</span>
                            <span class="stat-value" id="currentFps">0</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">Average FPS:</span>
                            <span class="stat-value" id="averageFps">0</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">Min FPS:</span>
                            <span class="stat-value" id="minFps">0</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">Max FPS:</span>
                            <span class="stat-value" id="maxFps">0</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">Test Time:</span>
                            <span class="stat-value" id="testTime">0s</span>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section>
    
    <!-- Information Section -->
    <section class="info-section">
        <div class="container">
            <div class="info-grid">
                <article class="info-card">
                    <h3 class="info-title">What is FPS?</h3>
                    <p class="info-text">
                        FPS (Frames Per Second) measures how many individual frames your display can show each second. 
                        Higher FPS means smoother motion and better responsiveness in games and applications.
                    </p>
                </article>
                
                <article class="info-card">
                    <h3 class="info-title">Why Test FPS?</h3>
                    <p class="info-text">
                        Testing your FPS helps identify performance bottlenecks, verify your monitor's refresh rate capability, 
                        and ensure your hardware is delivering optimal performance for gaming and productivity.
                    </p>
                </article>
                
                <article class="info-card">
                    <h3 class="info-title">How It Works</h3>
                    <p class="info-text">
                        Our FPS checker runs a performance animation at your selected frame rate. 
                        Monitor real-time statistics to track your display and GPU performance accurately.
                    </p>
                </article>
            </div>
        </div>
    </section>
    
    <!-- Other Tools Showcase -->
    <section class="tools-showcase">
        <div class="container">
            <h2 class="section-title">Other Tools</h2>
            <div class="tools-grid">
                <a href="/tools/testfuo.php" class="tool-card">
                    <div class="tool-icon">🎯</div>
                    <h3 class="tool-name">TestUFO</h3>
                    <p class="tool-description">Advanced frame rate and motion testing</p>
                </a>
                
                <a href="/tools/frame-rate-display.php" class="tool-card">
                    <div class="tool-icon">📈</div>
                    <h3 class="tool-name">Frame Rate Display</h3>
                    <p class="tool-description">Real-time refresh rate visualization</p>
                </a>
                
                <a href="/tools/screen-resolution.php" class="tool-card">
                    <div class="tool-icon">📱</div>
                    <h3 class="tool-name">Screen Resolution</h3>
                    <p class="tool-description">Check your display specifications</p>
                </a>
                
                <a href="/tools/pixel-density.php" class="tool-card">
                    <div class="tool-icon">🔍</div>
                    <h3 class="tool-name">Pixel Density</h3>
                    <p class="tool-description">Calculate PPI and display density</p>
                </a>
            </div>
        </div>
    </section>
</main>

<!-- FPS Checker Script -->
<script src="/assets/js/fps-checker.js" defer></script>

<?php include 'footer.php'; ?>
