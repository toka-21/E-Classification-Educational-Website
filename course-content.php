<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$modules = getCourseModules();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Content - E-Classification Learning System</title>
    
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
                    <h1 class="display-4 fw-bold">Course Content</h1>
                    <p class="lead">Master electronic classification through structured learning modules</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Progress Bar -->
    <section class="py-4">
        <div class="container">
            <div class="progress-container" data-aos="fade-up">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted">Your Learning Progress</span>
                    <span class="text-primary fw-bold" id="progressPercentage">0%</span>
                </div>
                <div class="progress" style="height: 10px;">
                    <div class="progress-bar progress-bar-striped progress-bar-animated" 
                         id="learningProgress" 
                         role="progressbar" 
                         style="width: 0%;" 
                         aria-valuenow="0" 
                         aria-valuemin="0" 
                         aria-valuemax="100">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Course Modules -->
    <section class="py-4">
        <div class="container">
            <div class="row">
                <?php foreach ($modules as $index => $module): ?>
                <div class="col-md-6 mb-4" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                    <div class="module-card">
                        <div class="module-header">
                            <h3><?php echo $module['title']; ?></h3>
                            <span class="badge bg-primary">Module <?php echo $module['module_order']; ?></span>
                        </div>
                        <p class="text-muted mb-3"><?php echo $module['description']; ?></p>
                        
                        <div class="module-content" id="module-<?php echo $module['id']; ?>-content" style="display: none;">
                            <?php echo $module['content']; ?>
                            
                            <?php if (!empty($module['pdf_url'])): ?>
                            <div class="mt-3">
                                <a href="<?php echo $module['pdf_url']; ?>" class="btn btn-outline-primary btn-sm" target="_blank">
                                    <i class="fas fa-file-pdf me-2"></i>Download PDF Resource
                                </a>
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="module-footer">
                            <button class="btn btn-primary toggle-module" data-module="<?php echo $module['id']; ?>">
                                <i class="fas fa-eye me-2"></i>View Module
                            </button>
                            
                            <?php if (isLoggedIn()): ?>
                            <button class="btn btn-outline-success mark-complete" data-module="<?php echo $module['id']; ?>">
                                <i class="fas fa-check me-2"></i>Mark as Complete
                            </button>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Examples -->
                        <div class="examples-section mt-3">
                            <h6 class="text-primary">
                                <i class="fas fa-lightbulb me-2"></i>Examples
                            </h6>
                            <?php
                            // Get examples based on module
                            $examples = [];
                            switch($module['title']) {
                                case 'Introduction to Electronic Classification':
                                    $examples = [
                                        'Digital library organization',
                                        'Metadata assignment in online catalogs',
                                        'Automated subject classification'
                                    ];
                                    break;
                                case 'Dewey Decimal Classification':
                                    $examples = [
                                        '005.133 for Python programming',
                                        '823.914 for modern English fiction',
                                        '510 for mathematics textbooks'
                                    ];
                                    break;
                                case 'UDC Classification System':
                                    $examples = [
                                        '004:37 for educational technology',
                                        '61:62 for biomedical engineering',
                                        '7.03 for art history'
                                    ];
                                    break;
                                case 'Subject Headings and Metadata':
                                    $examples = [
                                        'LCSH: "Artificial intelligence"',
                                        'Dublin Core metadata elements',
                                        'MARC 21 format for bibliographic data'
                                    ];
                                    break;
                            }
                            ?>
                            <ul class="list-unstyled">
                                <?php foreach ($examples as $example): ?>
                                <li><i class="fas fa-arrow-right text-primary me-2"></i><?php echo $example; ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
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
    <script>
        // Toggle module content
        document.querySelectorAll('.toggle-module').forEach(button => {
            button.addEventListener('click', function() {
                const moduleId = this.dataset.module;
                const content = document.getElementById(`module-${moduleId}-content`);
                
                if (content.style.display === 'none' || content.style.display === '') {
                    content.style.display = 'block';
                    this.innerHTML = '<i class="fas fa-eye-slash me-2"></i>Hide Module';
                } else {
                    content.style.display = 'none';
                    this.innerHTML = '<i class="fas fa-eye me-2"></i>View Module';
                }
            });
        });
        
        // Progress tracking
        let completedModules = JSON.parse(localStorage.getItem('completedModules') || '[]');
        updateProgress();
        
        document.querySelectorAll('.mark-complete').forEach(button => {
            button.addEventListener('click', function() {
                const moduleId = this.dataset.module;
                
                if (!completedModules.includes(moduleId)) {
                    completedModules.push(moduleId);
                    localStorage.setItem('completedModules', JSON.stringify(completedModules));
                    
                    this.innerHTML = '<i class="fas fa-check-circle me-2"></i>Completed';
                    this.classList.remove('btn-outline-success');
                    this.classList.add('btn-success');
                    
                    showNotification('Module marked as complete!', 'success');
                } else {
                    // Remove from completed
                    completedModules = completedModules.filter(id => id !== moduleId);
                    localStorage.setItem('completedModules', JSON.stringify(completedModules));
                    
                    this.innerHTML = '<i class="fas fa-check me-2"></i>Mark as Complete';
                    this.classList.remove('btn-success');
                    this.classList.add('btn-outline-success');
                    
                    showNotification('Module marked as incomplete.', 'info');
                }
                
                updateProgress();
            });
        });
        
        function updateProgress() {
            const totalModules = <?php echo count($modules); ?>;
            const completedCount = completedModules.length;
            const percentage = Math.round((completedCount / totalModules) * 100);
            
            document.getElementById('learningProgress').style.width = percentage + '%';
            document.getElementById('progressPercentage').textContent = percentage + '%';
            
            // Update button states
            document.querySelectorAll('.mark-complete').forEach(button => {
                const moduleId = button.dataset.module;
                if (completedModules.includes(moduleId)) {
                    button.innerHTML = '<i class="fas fa-check-circle me-2"></i>Completed';
                    button.classList.remove('btn-outline-success');
                    button.classList.add('btn-success');
                } else {
                    button.innerHTML = '<i class="fas fa-check me-2"></i>Mark as Complete';
                    button.classList.remove('btn-success');
                    button.classList.add('btn-outline-success');
                }
            });
        }
        
        function showNotification(message, type) {
            // Create notification element
            const notification = document.createElement('div');
            notification.className = `toast-notification toast-${type}`;
            notification.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'info-circle'} me-2"></i>
                ${message}
            `;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.classList.add('show');
            }, 100);
            
            setTimeout(() => {
                notification.classList.remove('show');
                setTimeout(() => {
                    notification.remove();
                }, 300);
            }, 3000);
        }
    </script>
</body>
</html>