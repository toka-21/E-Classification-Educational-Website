<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Get user's previous results if logged in
$user_results = [];
if (isset($_SESSION['user_id'])) {
    $stmt = $conn->prepare("SELECT * FROM quiz_results WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $user_results = $result->fetch_all(MYSQLI_ASSOC);
}

// Quiz questions data
$quiz_questions = [
    [
        'id' => 1,
        'question' => 'ما هو نظام تصنيف ديوي العشري؟',
        'options' => [
            'نظام لتنظيم المكتبات اخترعه ملفل ديوي',
            'نظام لتصنيف الكتب حسب اللون',
            'نظام لترتيب الكتب حسب حجمها',
            'نظام لحساب عدد الكتب في المكتبة'
        ],
        'correct' => 0,
        'explanation' => 'نظام ديوي العشري (DDC) هو نظام تصنيف مكتبي اخترعه ملفل ديوي عام 1876، وينظم الكتب حسب الموضوع باستخدام أرقام من 000 إلى 999.'
    ],
    [
        'id' => 2,
        'question' => 'ما هو الرقم الصحيح لكتب الحاسوب في تصنيف ديوي؟',
        'options' => ['100', '200', '004', '800'],
        'correct' => 2,
        'explanation' => 'كتب الحاسوب تقع تحت الرقم 004 في تصنيف ديوي، بينما 005 للبرمجة و 006 للذكاء الاصطناعي.'
    ],
    [
        'id' => 3,
        'question' => 'ماذا تعني UDC؟',
        'options' => [
            'التصنيف العشري العام',
            'التصنيف العشري الكوني',
            'نظام التصنيف الموحد',
            'قسم الكتب الجامعية'
        ],
        'correct' => 1,
        'explanation' => 'UDC تعني Universal Decimal Classification (التصنيف العشري الكوني)، وهو نظام تصنيف مفصل يستخدم في المكتبات العلمية.'
    ],
    [
        'id' => 4,
        'question' => 'أي من التالي يعتبر من رؤوس الموضوعات؟',
        'options' => [
            'الذكاء الاصطناعي',
            '004',
            'كتاب أحمر',
            'رف رقم 5'
        ],
        'correct' => 0,
        'explanation' => 'رؤوس الموضوعات هي مصطلحات موحدة تصف محتوى الموضوع، مثل "الذكاء الاصطناعي" و "التعلم الآلي".'
    ],
    [
        'id' => 5,
        'question' => 'ما هي البيانات الوصفية (Metadata)؟',
        'options' => [
            'بيانات تصف بيانات أخرى',
            'بيانات مشفرة',
            'بيانات محذوفة',
            'بيانات مكررة'
        ],
        'correct' => 0,
        'explanation' => 'البيانات الوصفية هي "بيانات عن البيانات"، وتشمل معلومات مثل المؤلف، العنوان، التاريخ، والموضوع.'
    ],
    [
        'id' => 6,
        'question' => 'ما هو الرقم المناسب لكتب الفيزياء في ديوي؟',
        'options' => ['100', '200', '530', '900'],
        'correct' => 2,
        'explanation' => 'الفيزياء تقع تحت الرقم 530 في تصنيف ديوي، ضمن العلوم الطبيعية (500).'
    ],
    [
        'id' => 7,
        'question' => 'من هو مبتكر نظام ديوي العشري؟',
        'options' => [
            'ملفل ديوي',
            'جون ديوي',
            'توماس إديسون',
            'أينشتاين'
        ],
        'correct' => 0,
        'explanation' => 'ملفل ديوي (Melvil Dewey) هو من اخترع نظام تصنيف ديوي العشري عام 1876.'
    ],
    [
        'id' => 8,
        'question' => 'أي من هذه الرموز يستخدم في نظام UDC؟',
        'options' => [
            'الرمز : للعلاقات',
            'الرمز + فقط',
            'الرمز - فقط',
            'لا يوجد رموز خاصة'
        ],
        'correct' => 0,
        'explanation' => 'نظام UDC يستخدم رموزاً خاصة مثل : للعلاقات، + للإضافة، / للمدى، وغيرها.'
    ],
    [
        'id' => 9,
        'question' => 'ما هي الأقسام الرئيسية في تصنيف ديوي؟',
        'options' => [
            '10 أقسام رئيسية',
            '5 أقسام رئيسية',
            '20 قسماً رئيسياً',
            '100 قسم رئيسي'
        ],
        'correct' => 0,
        'explanation' => 'يتكون تصنيف ديوي من 10 أقسام رئيسية (000-900)، كل قسم ينقسم إلى 10 أقسام فرعية وهكذا.'
    ],
    [
        'id' => 10,
        'question' => 'ما هو الهدف الرئيسي من التصنيف الإلكتروني؟',
        'options' => [
            'تنظيم الموارد الرقمية وتسهيل الوصول إليها',
            'حذف الكتب القديمة',
            'طباعة الكتب',
            'بيع الكتب عبر الإنترنت'
        ],
        'correct' => 0,
        'explanation' => 'التصنيف الإلكتروني يهدف إلى تنظيم الموارد الرقمية وتسهيل استرجاعها عبر إضافة البيانات الوصفية والتصنيفات المناسبة.'
    ]
];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الاختبارات - نظام التصنيف الإلكتروني</title>
    
    <!-- Bootstrap 5 RTL CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts - Cairo -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
        .quiz-header {
            background: linear-gradient(135deg, #0a192f 0%, #1e3a8a 100%);
            color: white;
            padding: 60px 0 40px;
            margin-bottom: 40px;
        }
        .question-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        .question-card:hover {
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .question-card.correct {
            border-color: #28a745;
            background: #f0fff4;
        }
        .question-card.incorrect {
            border-color: #dc3545;
            background: #fff5f5;
        }
        .question-number {
            display: inline-block;
            width: 35px;
            height: 35px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 50%;
            text-align: center;
            line-height: 35px;
            margin-left: 10px;
        }
        .options-container {
            margin-top: 20px;
        }
        .option-item {
            padding: 12px 20px;
            margin-bottom: 10px;
            background: #f8f9fa;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        .option-item:hover {
            background: #e9ecef;
        }
        .option-item.selected {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-color: #764ba2;
        }
        .option-item.correct-answer {
            background: #28a745;
            color: white;
        }
        .option-item.wrong-answer {
            background: #dc3545;
            color: white;
        }
        .option-prefix {
            display: inline-block;
            width: 25px;
            height: 25px;
            background: rgba(0,0,0,0.1);
            border-radius: 50%;
            text-align: center;
            line-height: 25px;
            margin-left: 10px;
            font-weight: bold;
        }
        .selected .option-prefix {
            background: rgba(255,255,255,0.2);
            color: white;
        }
        .quiz-controls {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            margin-top: 30px;
        }
        .progress {
            height: 10px;
            border-radius: 10px;
        }
        .progress-bar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .result-modal {
            text-align: center;
            padding: 30px;
        }
        .score-circle {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            margin: 20px auto;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            font-weight: bold;
            color: white;
        }
        .score-high {
            background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%);
        }
        .score-medium {
            background: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
        }
        .score-low {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        .history-card {
            background: white;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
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
        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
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
                        <a class="nav-link active" href="quiz.php">الاختبارات</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">حول المشروع</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">
                                <i class="fas fa-user ms-1"></i>
                                <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">تسجيل خروج</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">دخول</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-light text-dark px-3 rounded-pill" href="register.php">
                                تسجيل جديد
                            </a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <button class="btn btn-link nav-link" id="darkModeToggle">
                            <i class="fas fa-moon"></i>
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Quiz Header -->
    <section class="quiz-header">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center" data-aos="fade-up">
                    <h1 class="display-4 fw-bold mb-3">اختبر معرفتك في التصنيف</h1>
                    <p class="lead mb-4">10 أسئلة متعددة الخيارات في أنظمة التصنيف المختلفة</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-4">
        <div class="container">
            <div class="row">
                <!-- Quiz Area -->
                <div class="col-lg-8 mb-4">
                    <div class="card" data-aos="fade-left">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fas fa-pencil-alt text-primary ms-2"></i>
                                أجب على الأسئلة التالية
                            </h5>
                            <span class="badge bg-primary" id="answeredCount">0/10</span>
                        </div>
                        <div class="card-body">
                            <!-- Progress Bar -->
                            <div class="progress mb-4">
                                <div class="progress-bar" id="quizProgress" style="width: 0%;">0%</div>
                            </div>

                            <!-- Questions Container -->
                            <div id="questionsContainer"></div>

                            <!-- Quiz Controls -->
                            <div class="quiz-controls">
                                <div class="row">
                                    <div class="col-md-4 mb-2">
                                        <button class="btn btn-outline-primary w-100" id="resetQuiz" type="button">
                                            <i class="fas fa-redo ms-2"></i>
                                            إعادة تعيين
                                        </button>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <button class="btn btn-primary w-100" id="submitQuiz" type="button">
                                            <i class="fas fa-check-circle ms-2"></i>
                                            إرسال الإجابات
                                        </button>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <button class="btn btn-success w-100" id="showResults" style="display: none;" type="button">
                                            <i class="fas fa-chart-bar ms-2"></i>
                                            عرض النتيجة
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <!-- Previous Results -->
                    <?php if (isset($_SESSION['user_id']) && !empty($user_results)): ?>
                    <div class="card mb-4" data-aos="fade-right">
                        <div class="card-header bg-white">
                            <h5 class="mb-0">
                                <i class="fas fa-history text-primary ms-2"></i>
                                آخر نتائجك
                            </h5>
                        </div>
                        <div class="card-body">
                            <?php foreach ($user_results as $result): ?>
                            <div class="history-card">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-muted">
                                            <?php echo date('Y/m/d', strtotime($result['created_at'])); ?>
                                        </small>
                                        <h6 class="mb-0">الدرجة: <?php echo $result['score']; ?>/<?php echo $result['total_questions']; ?></h6>
                                    </div>
                                    <div class="text-center">
                                        <span class="badge bg-<?php 
                                            echo $result['percentage'] >= 70 ? 'success' : 
                                                ($result['percentage'] >= 50 ? 'warning' : 'danger'); 
                                        ?>">
                                            <?php echo $result['percentage']; ?>%
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Tips Card -->
                    <div class="card" data-aos="fade-right" data-aos-delay="100">
                        <div class="card-header bg-white">
                            <h5 class="mb-0">
                                <i class="fas fa-lightbulb text-warning ms-2"></i>
                                نصائح للاختبار
                            </h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled">
                                <li class="mb-3">
                                    <i class="fas fa-check-circle text-success ms-2"></i>
                                    اقرأ كل سؤال بعناية قبل الإجابة
                                </li>
                                <li class="mb-3">
                                    <i class="fas fa-check-circle text-success ms-2"></i>
                                    يمكنك تغيير إجابتك في أي وقت
                                </li>
                                <li class="mb-3">
                                    <i class="fas fa-check-circle text-success ms-2"></i>
                                    ستظهر الإجابات الصحيحة بعد التصحيح
                                </li>
                                <li class="mb-3">
                                    <i class="fas fa-check-circle text-success ms-2"></i>
                                    راجع الأخطاء للاستفادة منها
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Result Modal -->
    <div class="modal fade" id="resultModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body result-modal">
                    <i class="fas fa-trophy fa-4x text-warning mb-3"></i>
                    <h3 class="mb-3">نتيجتك في الاختبار</h3>
                    <div id="scoreCircle" class="score-circle"></div>
                    <h2 id="scoreText" class="mb-3"></h2>
                    <p id="scoreMessage" class="mb-4"></p>
                    <div class="d-flex justify-content-center gap-2">
                        <button class="btn btn-primary" onclick="window.location.reload()" type="button">
                            <i class="fas fa-redo ms-2"></i>
                            إعادة الاختبار
                        </button>
                        <button class="btn btn-secondary" data-bs-dismiss="modal" type="button">
                            <i class="fas fa-times ms-2"></i>
                            إغلاق
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toastNotification" class="toast-notification">
        <i class="fas fa-check-circle text-success ms-2"></i>
        <span id="toastMessage">تم حفظ النتيجة بنجاح</span>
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

        // Quiz data
        const quizQuestions = <?php echo json_encode($quiz_questions); ?>;
        
        // State
        let userAnswers = new Array(quizQuestions.length).fill(null);
        let quizSubmitted = false;

        // Load questions
        function loadQuestions() {
            const container = document.getElementById('questionsContainer');
            let html = '';

            quizQuestions.forEach((q, index) => {
                html += `
                    <div class="question-card" id="question-${index}" data-question="${index}">
                        <div class="d-flex align-items-start">
                            <span class="question-number">${index + 1}</span>
                            <div class="flex-grow-1">
                                <h5 class="mb-3">${q.question}</h5>
                                <div class="options-container" id="options-${index}">
                                    ${q.options.map((opt, optIndex) => `
                                        <div class="option-item" 
                                             onclick="selectOption(${index}, ${optIndex})"
                                             id="option-${index}-${optIndex}">
                                            <span class="option-prefix">${String.fromCharCode(65 + optIndex)}</span>
                                            ${opt}
                                        </div>
                                    `).join('')}
                                </div>
                                <div class="explanation-${index}" style="display: none;"></div>
                            </div>
                        </div>
                    </div>
                `;
            });

            container.innerHTML = html;
            updateProgress();
        }

        // Select option
        function selectOption(questionIndex, optionIndex) {
            if (quizSubmitted) return;

            for (let i = 0; i < quizQuestions[questionIndex].options.length; i++) {
                const opt = document.getElementById(`option-${questionIndex}-${i}`);
                if (opt) opt.classList.remove('selected');
            }

            const selectedOpt = document.getElementById(`option-${questionIndex}-${optionIndex}`);
            if (selectedOpt) selectedOpt.classList.add('selected');

            userAnswers[questionIndex] = optionIndex;
            updateProgress();
        }

        // Update progress
        function updateProgress() {
            const answered = userAnswers.filter(a => a !== null).length;
            const total = quizQuestions.length;
            const percentage = (answered / total) * 100;

            document.getElementById('answeredCount').textContent = `${answered}/${total}`;
            document.getElementById('quizProgress').style.width = percentage + '%';
            document.getElementById('quizProgress').textContent = Math.round(percentage) + '%';
        }

        // Save quiz result
        async function saveQuizResult(score, total) {
            try {
                const response = await fetch('quiz/save_result.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        score: score,
                        total: total,
                        percentage: Math.round((score / total) * 100)
                    })
                });
                
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                
                const data = await response.json();
                
                if (data.success) {
                    showToast('تم حفظ النتيجة بنجاح', 'success');
                    
                    // إرسال إشارة لتحديث dashboard
                    localStorage.setItem('quizCompleted', Date.now().toString());
                    
                    // إرسال عبر Broadcast Channel
                    const channel = new BroadcastChannel('quiz_updates');
                    channel.postMessage({
                        type: 'quiz_completed',
                        score: score,
                        total: total,
                        percentage: Math.round((score / total) * 100),
                        timestamp: Date.now()
                    });
                    
                    return true;
                } else {
                    throw new Error(data.message || 'حدث خطأ في حفظ النتيجة');
                }
            } catch (error) {
                console.error('Error saving result:', error);
                showToast('حدث خطأ في حفظ النتيجة: ' + error.message, 'error');
                throw error;
            }
        }

        // Submit quiz
        document.getElementById('submitQuiz').addEventListener('click', async function(event) {
            event.preventDefault(); // منع أي سلوك افتراضي
            
            // التحقق من الإجابة على جميع الأسئلة
            const unanswered = userAnswers.findIndex(a => a === null);
            
            if (unanswered !== -1) {
                showToast('الرجاء الإجابة على جميع الأسئلة أولاً', 'warning');
                document.getElementById(`question-${unanswered}`).scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
                return;
            }

            // منع الضغط المتكرر على الزر
            if (quizSubmitted) {
                showToast('تم إرسال الإجابات بالفعل', 'info');
                return;
            }

            // إظهار مؤشر التحميل
            const submitBtn = document.getElementById('submitQuiz');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<span class="loading-spinner ms-2"></span> جاري التصحيح...';
            submitBtn.disabled = true;

            // حساب الدرجة
            let score = 0;
            quizQuestions.forEach((q, index) => {
                if (userAnswers[index] === q.correct) {
                    score++;
                }

                // إظهار الإجابات الصحيحة والخاطئة
                const questionCard = document.getElementById(`question-${index}`);
                const correctOpt = document.getElementById(`option-${index}-${q.correct}`);
                correctOpt.classList.add('correct-answer');

                if (userAnswers[index] !== q.correct) {
                    const wrongOpt = document.getElementById(`option-${index}-${userAnswers[index]}`);
                    if (wrongOpt) wrongOpt.classList.add('wrong-answer');
                    questionCard.classList.add('incorrect');
                } else {
                    questionCard.classList.add('correct');
                }
            });

            quizSubmitted = true;

            // حفظ النتيجة إذا كان المستخدم مسجل دخول
            <?php if (isset($_SESSION['user_id'])): ?>
            try {
                await saveQuizResult(score, quizQuestions.length);
            } catch (error) {
                console.error('Error saving result:', error);
                showToast('تم حساب النتيجة ولكن حدث خطأ في الحفظ', 'warning');
            } finally {
                // إعادة الزر لحالته الطبيعية
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
            <?php else: ?>
            // إعادة الزر لحالته الطبيعية
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
            <?php endif; ?>

            // عرض النتيجة
            showResultModal(score, quizQuestions.length);

            // إخفاء زر الإرسال وإظهار زر عرض النتيجة
            document.getElementById('submitQuiz').style.display = 'none';
            document.getElementById('showResults').style.display = 'block';
        });

        // Show result modal
        function showResultModal(score, total) {
            const percentage = Math.round((score / total) * 100);
            const modal = new bootstrap.Modal(document.getElementById('resultModal'));
            
            const scoreCircle = document.getElementById('scoreCircle');
            scoreCircle.className = 'score-circle';
            
            if (percentage >= 70) {
                scoreCircle.classList.add('score-high');
            } else if (percentage >= 50) {
                scoreCircle.classList.add('score-medium');
            } else {
                scoreCircle.classList.add('score-low');
            }
            
            scoreCircle.innerHTML = `${percentage}%`;
            document.getElementById('scoreText').innerHTML = `${score}/${total}`;
            
            let message = '';
            if (percentage >= 70) {
                message = 'ممتاز! أداء رائع. أنت مستعد للتحديات القادمة.';
            } else if (percentage >= 50) {
                message = 'جيد جداً! واصل التعلم وستتحسن أكثر.';
            } else {
                message = 'تحتاج للمزيد من المراجعة. استخدم المساعد الذكي لمساعدتك.';
            }
            
            document.getElementById('scoreMessage').textContent = message;
            modal.show();
        }

        // Reset quiz
        document.getElementById('resetQuiz').addEventListener('click', function(event) {
            event.preventDefault();
            
            userAnswers = new Array(quizQuestions.length).fill(null);
            quizSubmitted = false;
            
            document.querySelectorAll('.option-item').forEach(opt => {
                opt.classList.remove('selected', 'correct-answer', 'wrong-answer');
            });
            
            document.querySelectorAll('.question-card').forEach(card => {
                card.classList.remove('correct', 'incorrect');
            });
            
            document.getElementById('submitQuiz').style.display = 'block';
            document.getElementById('showResults').style.display = 'none';
            
            updateProgress();
            showToast('تم إعادة تعيين الاختبار', 'info');
        });

        // Show results button
        document.getElementById('showResults').addEventListener('click', function(event) {
            event.preventDefault();
            const score = userAnswers.filter((answer, index) => answer === quizQuestions[index].correct).length;
            showResultModal(score, quizQuestions.length);
        });

        // Toast notification
        function showToast(message, type = 'info') {
            const toast = document.getElementById('toastNotification');
            const toastMessage = document.getElementById('toastMessage');
            
            toastMessage.textContent = message;
            
            if (type === 'success') {
                toast.style.borderRightColor = '#28a745';
            } else if (type === 'error') {
                toast.style.borderRightColor = '#dc3545';
            } else if (type === 'warning') {
                toast.style.borderRightColor = '#ffc107';
            } else {
                toast.style.borderRightColor = '#17a2b8';
            }
            
            toast.style.display = 'block';
            
            setTimeout(() => {
                toast.style.display = 'none';
            }, 3000);
        }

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

        // Load questions on page load
        document.addEventListener('DOMContentLoaded', loadQuestions);
    </script>
</body>
</html>