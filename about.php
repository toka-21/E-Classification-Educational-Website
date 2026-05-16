<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - E-Classification Learning System</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- AOS Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/dark-mode.css">
</head>
<body>
    <!-- Navigation (same as index.php) -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <!-- Same navigation as index.php -->
    </nav>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center" data-aos="fade-up">
                    <h1 class="display-4 fw-bold">About Our Project</h1>
                    <p class="lead">Intelligent Web-Based Learning System for Electronic Classification</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Content -->
    <section class="py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-6" data-aos="fade-right">
                    <h2 class="fw-bold mb-4">System Overview</h2>
                    <p class="lead">Our intelligent learning platform combines modern web technologies with artificial intelligence to provide an interactive and effective learning experience for electronic classification.</p>
                    <p>The system features a smart hybrid chatbot that can answer questions in both Arabic and English, suggest classification numbers, and provide instant feedback to learners. With comprehensive course content, interactive quizzes, and a classification assistant, students can master electronic classification concepts efficiently.</p>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <img src="assets/images/about-illustration.svg" alt="About Illustration" class="img-fluid rounded shadow">
                </div>
            </div>
            
            <div class="row mb-5">
                <div class="col-12" data-aos="fade-up">
                    <h2 class="fw-bold mb-4 text-center">Project Objectives</h2>
                </div>
                
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="objective-card">
                        <div class="objective-number">1</div>
                        <h4>Intelligent Learning</h4>
                        <p>Provide an AI-powered learning environment that adapts to student needs and provides personalized assistance.</p>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="objective-card">
                        <div class="objective-number">2</div>
                        <h4>Interactive Experience</h4>
                        <p>Engage students with interactive quizzes, real-time feedback, and gamification elements to enhance learning.</p>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="objective-card">
                        <div class="objective-number">3</div>
                        <h4>Smart Assistance</h4>
                        <p>Develop a hybrid chatbot that can understand natural language queries and provide accurate classification suggestions.</p>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="400">
                    <div class="objective-card">
                        <div class="objective-number">4</div>
                        <h4>Comprehensive Resources</h4>
                        <p>Offer structured course materials, PDF resources, and real-world examples for complete understanding.</p>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="500">
                    <div class="objective-card">
                        <div class="objective-number">5</div>
                        <h4>Progress Tracking</h4>
                        <p>Enable students to track their learning progress and identify areas for improvement.</p>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="600">
                    <div class="objective-card">
                        <div class="objective-number">6</div>
                        <h4>Accessibility</h4>
                        <p>Ensure the platform is accessible on all devices and supports multiple languages for wider reach.</p>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-12" data-aos="fade-up">
                    <h2 class="fw-bold mb-4 text-center">Target Users</h2>
                </div>
                
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="target-user-card">
                        <i class="fas fa-user-graduate fa-3x mb-3 text-primary"></i>
                        <h4>Library Science Students</h4>
                        <p>Undergraduate and graduate students studying library and information science who need to understand classification systems.</p>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="target-user-card">
                        <i class="fas fa-user-tie fa-3x mb-3 text-primary"></i>
                        <h4>Librarians</h4>
                        <p>Professional librarians seeking to enhance their skills in electronic classification and modern cataloging techniques.</p>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="target-user-card">
                        <i class="fas fa-chalkboard-teacher fa-3x mb-3 text-primary"></i>
                        <h4>Educators</h4>
                        <p>Teachers and instructors who want to incorporate classification concepts into their curriculum.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer (same as index.php) -->
    <footer class="footer py-4">
        <!-- Same footer as index.php -->
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>