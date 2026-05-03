<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

$currentUser = auth_user();

$pageTitle = 'Home';
$bodyClass = 'page-home';
require __DIR__ . '/header.php';
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-container hero-container--simple">
        <div class="hero-content">
            <h1 class="hero-title">Welcome to ICE_QUIZ</h1>
            <p class="hero-subtitle">Practice quizzes anytime, improve your skills, and excel in your studies with our interactive learning platform.</p>
            <div class="hero-buttons">
                <a href="subjects.php" class="btn btn--primary btn--large">Start Quiz</a>
                <a href="subjects.php" class="btn btn--secondary btn--large">Explore Subjects</a>
            </div>
        </div>
    </div>
</section>

<!-- Why Use ICE QUIZ -->
<section class="why-section">
    <div class="container">
        <h2 class="section-title">Why Use ICE QUIZ</h2>
        <div class="features-grid">
            <div class="feature-card glass-card">
                <div class="feature-icon">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="12" cy="12" r="9" stroke="#3b82f6" stroke-width="2" fill="none"/>
                        <path d="M12 6v6l4 2" stroke="#3b82f6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <h3 class="feature-title">Practice Anytime</h3>
                <p class="feature-description">Access quizzes 24/7 from any device. Learn at your own pace.</p>
            </div>
            <div class="feature-card glass-card">
                <div class="feature-icon">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3 3v18h18" stroke="#10b981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M18 9l-5 5-3-3-5 5" stroke="#10b981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <h3 class="feature-title">Improve Skills</h3>
                <p class="feature-description">Track your progress and enhance your knowledge with targeted quizzes.</p>
            </div>
            <div class="feature-card glass-card">
                <div class="feature-icon">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z" stroke="#f59e0b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <h3 class="feature-title">Fast & Simple</h3>
                <p class="feature-description">Quick setup, instant results, and easy-to-use interface.</p>
            </div>
            <div class="feature-card glass-card">
                <div class="feature-icon">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="2" y="3" width="20" height="14" rx="2" ry="2" stroke="#8b5cf6" stroke-width="2"/>
                        <line x1="8" y1="21" x2="16" y2="21" stroke="#8b5cf6" stroke-width="2"/>
                        <line x1="12" y1="17" x2="12" y2="21" stroke="#8b5cf6" stroke-width="2"/>
                    </svg>
                </div>
                <h3 class="feature-title">Clean Environment</h3>
                <p class="feature-description">Distraction-free learning experience focused on your success.</p>
            </div>
        </div>
    </div>
</section>

<!-- Interactive Quizzes for Students -->
<section class="students-section simple-section">
    <div class="container">
        <div class="section-simple">
            <h2 class="section-title">Interactive Quizzes for Students</h2>
            <p class="section-description">Help students master key concepts with quizzes designed to test understanding and critical thinking. Engage learners with interactive questions that make learning fun and effective.</p>
        </div>
    </div>
</section>

<!-- Professional Skill Quizzes -->
<section class="professional-section simple-section">
    <div class="container">
        <div class="section-simple">
            <h2 class="section-title">Professional Skill Quizzes</h2>
            <p class="section-description">Boost your professional knowledge and skills with quizzes tailored for work or career development. Track progress, improve retention, and make learning practical and engaging.</p>
        </div>
    </div>
</section>

<?php
require __DIR__ . '/footer.php';
