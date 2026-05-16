<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

// ✅ تأكد من الترميز عند جلب البيانات
$conn->set_charset("utf8mb4");
// Require login
requireLogin();

$userId = $_SESSION['user_id'];
$userName = $_SESSION['user_name'];

// Get statistics from database
$stats = [];

// Quiz stats
$quizQuery = "SELECT COUNT(*) as attempts, AVG(percentage) as avg_score 
              FROM quiz_results WHERE user_id = ?";
$stmt = $conn->prepare($quizQuery);
$stmt->bind_param("i", $userId);
$stmt->execute();
$quizResult = $stmt->get_result()->fetch_assoc();

$stats['quiz_attempts'] = $quizResult['attempts'] ?? 0;
$stats['avg_score'] = round($quizResult['avg_score'] ?? 0, 2);

// Chat stats
$chatQuery = "SELECT COUNT(*) as chats FROM chat_history WHERE user_id = ?";
$stmt = $conn->prepare($chatQuery);
$stmt->bind_param("i", $userId);
$stmt->execute();
$chatResult = $stmt->get_result()->fetch_assoc();
$stats['chat_sessions'] = $chatResult['chats'] ?? 0;

// Recent quizzes
$recentQuery = "SELECT * FROM quiz_results WHERE user_id = ? ORDER BY created_at DESC LIMIT 5";
$stmt = $conn->prepare($recentQuery);
$stmt->bind_param("i", $userId);
$stmt->execute();
$recentQuizzes = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Recent chats
$recentChatQuery = "SELECT * FROM chat_history WHERE user_id = ? ORDER BY created_at DESC LIMIT 5";
$stmt = $conn->prepare($recentChatQuery);
$stmt->bind_param("i", $userId);
$stmt->execute();
$recentChats = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - نظام التصنيف الإلكتروني</title>
    
    <!-- Bootstrap 5 RTL CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts - Cairo -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- AOS Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background: #f8f9fa;
            padding-top: 70px;
        }
        .navbar {
            background: linear-gradient(135deg, #0a192f 0%, #1e3a8a 100%);
        }
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            height: 100%;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
        }
        .bg-gradient-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .bg-gradient-success {
            background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%);
        }
        .bg-gradient-info {
            background: linear-gradient(135deg, #a1c4fd 0%, #c2e9fb 100%);
        }
        .bg-gradient-warning {
            background: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
        }
        .history-card {
            background: white;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }
        .history-card:hover {
            transform: translateX(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .refresh-btn {
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .refresh-btn:hover {
            transform: rotate(180deg);
            color: #667eea;
        }
        .module-progress {
            height: 8px;
            border-radius: 4px;
        }
        .toast-notification {
            position: fixed;
            bottom: 20px;
            left: 20px;
            background: white;
            color: #333;
            padding: 15px 25px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            z-index: 9999;
            border-right: 4px solid #28a745;
            display: none;
            animation: slideIn 0.3s ease;
        }
        @keyframes slideIn {
            from {
                transform: translateX(100px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        .pulse-animation {
            animation: pulse 0.5s ease;
        }
        .footer {
            background: #0a192f;
            color: white;
            margin-top: 50px;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-graduation-cap ms-2"></i>
                نظام التصنيف الإلكتروني
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">الرئيسية</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="course-content.php">المحتوى التعليمي</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="chatbot.php">المساعد الذكي</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="quiz.php">الاختبارات</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">حول المشروع</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" href="dashboard.php">
                            <i class="fas fa-user ms-1"></i>
                            <?php echo htmlspecialchars($userName); ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">تسجيل خروج</a>
                    </li>
                    <li class="nav-item">
                        <button class="btn btn-link nav-link" id="darkModeToggle">
                            <i class="fas fa-moon"></i>
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container py-4">
        <!-- Welcome Header -->
        <div class="row mb-4" data-aos="fade-up">
            <div class="col-12">
                <div class="card bg-gradient-primary text-white">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="mb-2">مرحباً بك، <?php echo htmlspecialchars($userName); ?>!</h3>
                                <p class="mb-0">تتبع تقدمك التعليمي واستمر في التعلم</p>
                            </div>
                            <div>
                                <i class="fas fa-chart-line fa-4x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4" id="statsContainer">
            <div class="col-md-3 mb-3" data-aos="fade-up" data-aos-delay="100">
                <div class="stat-card">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon bg-gradient-primary ms-3">
                            <i class="fas fa-question-circle"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="text-muted mb-1">محاولات الاختبارات</h6>
                            <h2 class="mb-0" id="quizAttempts"><?php echo $stats['quiz_attempts']; ?></h2>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-card">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon bg-gradient-success ms-3">
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="text-muted mb-1">متوسط الدرجات</h6>
                            <h2 class="mb-0" id="avgScore"><?php echo $stats['avg_score']; ?>%</h2>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3" data-aos="fade-up" data-aos-delay="300">
                <div class="stat-card">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon bg-gradient-info ms-3">
                            <i class="fas fa-comments"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="text-muted mb-1">جلسات المحادثة</h6>
                            <h2 class="mb-0" id="chatSessions"><?php echo $stats['chat_sessions']; ?></h2>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3" data-aos="fade-up" data-aos-delay="400">
                <div class="stat-card">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon bg-gradient-warning ms-3">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="text-muted mb-1">الموديولات المكتملة</h6>
                            <h2 class="mb-0" id="completedModules">0/4</h2>
                            <div class="progress module-progress mt-2">
                                <div class="progress-bar bg-success" id="moduleProgress" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts and Recent Activity -->
        <div class="row">
            <div class="col-lg-6 mb-4" data-aos="fade-left">
                <div class="card h-100">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-chart-line text-primary ms-2"></i>
                            تقدم التعلم
                        </h5>
                        <span class="refresh-btn" onclick="refreshDashboardData()">
                            <i class="fas fa-sync-alt"></i>
                        </span>
                    </div>
                    <div class="card-body">
                        <canvas id="progressChart"></canvas>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 mb-4" data-aos="fade-right">
                <div class="card h-100">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-history text-success ms-2"></i>
                            آخر نتائج الاختبارات
                        </h5>
                        <a href="quiz.php" class="btn btn-sm btn-primary">اختبار جديد</a>
                    </div>
                    <div class="card-body" id="recentQuizzesContainer">
                        <?php if (empty($recentQuizzes)): ?>
                            <p class="text-muted text-center py-4">
                                <i class="fas fa-info-circle fa-2x mb-3"></i><br>
                                لا توجد نتائج اختبارات بعد
                            </p>
                        <?php else: ?>
                            <?php foreach ($recentQuizzes as $quiz): ?>
                                <div class="history-card">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <small class="text-muted">
                                                <?php echo date('Y/m/d', strtotime($quiz['created_at'])); ?>
                                            </small>
                                            <h6 class="mb-0">الدرجة: <?php echo $quiz['score']; ?>/<?php echo $quiz['total_questions']; ?></h6>
                                        </div>
                                        <div class="text-center">
                                            <span class="badge bg-<?php 
                                                echo $quiz['percentage'] >= 70 ? 'success' : 
                                                    ($quiz['percentage'] >= 50 ? 'warning' : 'danger'); 
                                            ?>">
                                                <?php echo $quiz['percentage']; ?>%
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Chat History -->
        <div class="row">
            <div class="col-12" data-aos="fade-up">
                <div class="card">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-comment-dots text-info ms-2"></i>
                            آخر المحادثات
                        </h5>
                        <a href="chatbot.php" class="btn btn-sm btn-info text-white">محادثة جديدة</a>
                    </div>
                    <div class="card-body" id="recentChatsContainer">
                        <?php if (empty($recentChats)): ?>
                            <p class="text-muted text-center py-4">
                                <i class="fas fa-comments fa-2x mb-3"></i><br>
                                لا توجد محادثات سابقة
                            </p>
                        <?php else: ?>
                            <?php foreach ($recentChats as $chat): ?>
                                <div class="history-card">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <small class="text-muted d-block mb-2">
                                                <?php echo date('Y/m/d H:i', strtotime($chat['created_at'])); ?>
                                            </small>
                                            <div class="mb-2">
                                                <span class="badge bg-primary">أنت</span>
                                                <p class="mb-1"><?php echo htmlspecialchars(substr($chat['user_message'], 0, 100)); ?>...</p>
                                            </div>
                                            <div>
                                                <span class="badge bg-success">المساعد</span>
                                                <p class="mb-0"><?php echo htmlspecialchars(substr($chat['bot_reply'], 0, 100)); ?>...</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toastNotification" class="toast-notification">
        <i class="fas fa-check-circle text-success ms-2"></i>
        <span id="toastMessage">تم تحديث البيانات</span>
    </div>

    <!-- Footer -->
    <footer class="footer py-4">
        <div class="container">
            <div class="text-center">
                <p class="mb-0">© 2024 نظام التصنيف الإلكتروني - مشروع تخرج</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true
        });

        // Progress Chart
        let progressChart;
        
        function initChart() {
            const ctx = document.getElementById('progressChart').getContext('2d');
            
            // Get chart data from PHP
            const chartData = <?php 
                $chartQuery = "SELECT percentage FROM quiz_results WHERE user_id = ? ORDER BY created_at DESC LIMIT 4";
                $stmt = $conn->prepare($chartQuery);
                $stmt->bind_param("i", $userId);
                $stmt->execute();
                $chartResults = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
                $chartData = array_reverse(array_column($chartResults, 'percentage'));
                while (count($chartData) < 4) array_unshift($chartData, 0);
                echo json_encode($chartData);
            ?>;
            
            progressChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['الأسبوع 1', 'الأسبوع 2', 'الأسبوع 3', 'الأسبوع 4'],
                    datasets: [{
                        label: 'نتائج الاختبارات',
                        data: chartData,
                        borderColor: '#667eea',
                        backgroundColor: 'rgba(102,126,234,0.1)',
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100
                        }
                    }
                }
            });
        }

        // Update completed modules from localStorage
        function updateCompletedModules() {
            const completedModules = JSON.parse(localStorage.getItem('completedModules') || '[]');
            const completedCount = completedModules.length;
            const percentage = Math.round((completedCount / 4) * 100);
            
            document.getElementById('completedModules').textContent = `${completedCount}/4`;
            document.getElementById('moduleProgress').style.width = percentage + '%';
        }

        // Refresh dashboard data
        async function refreshDashboardData() {
            try {
                showToast('جاري تحديث البيانات...');
                
                const response = await fetch('dashboard_api.php');
                const data = await response.json();
                
                if (data.success) {
                    animateNumber('quizAttempts', data.stats.quiz_attempts);
                    animateNumber('avgScore', data.stats.avg_score + '%');
                    animateNumber('chatSessions', data.stats.chat_sessions);
                    
                    updateRecentQuizzes(data.recent_quizzes);
                    updateRecentChats(data.recent_chats);
                    updateChart(data.chart_data);
                    
                    showToast('تم تحديث البيانات بنجاح', 'success');
                }
            } catch (error) {
                console.error('Error refreshing data:', error);
                showToast('حدث خطأ في تحديث البيانات', 'error');
            }
        }

        // Animate number change
        function animateNumber(elementId, newValue) {
            const element = document.getElementById(elementId);
            const currentValue = element.textContent;
            
            if (currentValue === newValue) return;
            
            element.classList.add('bg-warning', 'p-1', 'rounded', 'pulse-animation');
            
            let start = parseInt(currentValue) || 0;
            let end = parseInt(newValue) || 0;
            let duration = 500;
            let startTime = null;
            
            function animate(currentTime) {
                if (!startTime) startTime = currentTime;
                const progress = Math.min((currentTime - startTime) / duration, 1);
                const value = Math.floor(progress * (end - start) + start);
                element.textContent = value + (elementId === 'avgScore' ? '%' : '');
                
                if (progress < 1) {
                    requestAnimationFrame(animate);
                } else {
                    element.textContent = newValue;
                    setTimeout(() => {
                        element.classList.remove('bg-warning', 'p-1', 'rounded', 'pulse-animation');
                    }, 500);
                }
            }
            
            requestAnimationFrame(animate);
        }

        // Update recent quizzes
        function updateRecentQuizzes(quizzes) {
            const container = document.getElementById('recentQuizzesContainer');
            
            if (!quizzes || quizzes.length === 0) {
                container.innerHTML = `
                    <p class="text-muted text-center py-4">
                        <i class="fas fa-info-circle fa-2x mb-3"></i><br>
                        لا توجد نتائج اختبارات بعد
                    </p>
                `;
                return;
            }
            
            let html = '';
            quizzes.forEach((quiz, index) => {
                const badgeClass = quiz.percentage >= 70 ? 'success' : (quiz.percentage >= 50 ? 'warning' : 'danger');
                const animationDelay = index * 0.1;
                
                html += `
                    <div class="history-card" style="animation: slideIn 0.3s ease ${animationDelay}s both;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted">${quiz.date}</small>
                                <h6 class="mb-0">الدرجة: ${quiz.score}/${quiz.total}</h6>
                            </div>
                            <div class="text-center">
                                <span class="badge bg-${badgeClass} pulse-animation">${quiz.percentage}%</span>
                            </div>
                        </div>
                    </div>
                `;
            });
            
            container.innerHTML = html;
        }

        // Update recent chats
        function updateRecentChats(chats) {
            const container = document.getElementById('recentChatsContainer');
            
            if (!chats || chats.length === 0) {
                container.innerHTML = `
                    <p class="text-muted text-center py-4">
                        <i class="fas fa-comments fa-2x mb-3"></i><br>
                        لا توجد محادثات سابقة
                    </p>
                `;
                return;
            }
            
            let html = '';
            chats.forEach((chat, index) => {
                const animationDelay = index * 0.1;
                
                html += `
                    <div class="history-card" style="animation: slideIn 0.3s ease ${animationDelay}s both;">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <small class="text-muted d-block mb-2">${chat.datetime}</small>
                                <div class="mb-2">
                                    <span class="badge bg-primary">أنت</span>
                                    <p class="mb-1">${escapeHtml(chat.user_message.substring(0, 100))}...</p>
                                </div>
                                <div>
                                    <span class="badge bg-success">المساعد</span>
                                    <p class="mb-0">${escapeHtml(chat.bot_reply.substring(0, 100))}...</p>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            });
            
            container.innerHTML = html;
        }

        // Update chart
        function updateChart(chartData) {
            if (progressChart) {
                progressChart.data.datasets[0].data = chartData;
                progressChart.update();
            }
        }

        // Escape HTML
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Show toast
        function showToast(message, type = 'info') {
            const toast = document.getElementById('toastNotification');
            const toastMessage = document.getElementById('toastMessage');
            
            toastMessage.textContent = message;
            
            if (type === 'success') {
                toast.style.borderRightColor = '#28a745';
            } else if (type === 'error') {
                toast.style.borderRightColor = '#dc3545';
            } else {
                toast.style.borderRightColor = '#17a2b8';
            }
            
            toast.style.display = 'block';
            
            setTimeout(() => {
                toast.style.display = 'none';
            }, 3000);
        }

        // Listen for quiz updates
        window.addEventListener('storage', function(e) {
            if (e.key === 'quizCompleted') {
                console.log('New quiz detected!');
                refreshDashboardData();
            }
            if (e.key === 'completedModules') {
                updateCompletedModules();
            }
        });

        // Listen via Broadcast Channel
        const channel = new BroadcastChannel('quiz_updates');
        channel.addEventListener('message', function(event) {
            if (event.data.type === 'quiz_completed') {
                console.log('Quiz completed:', event.data);
                refreshDashboardData();
                showToast(`نتيجة جديدة: ${event.data.score}/${event.data.total} (${event.data.percentage}%)`);
            }
        });

        // Auto refresh every 30 seconds
        setInterval(refreshDashboardData, 30000);

        // Dark Mode Toggle
        document.getElementById('darkModeToggle').addEventListener('click', function() {
            document.body.classList.toggle('dark-mode');
            const icon = this.querySelector('i');
            if (document.body.classList.contains('dark-mode')) {
                icon.classList.remove('fa-moon');
                icon.classList.add('fa-sun');
            } else {
                icon.classList.remove('fa-sun');
                icon.classList.add('fa-moon');
            }
        });

        // Initialize on load
        document.addEventListener('DOMContentLoaded', function() {
            initChart();
            updateCompletedModules();
        });
    </script>
</body>
</html>