<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Get chat history if user is logged in
$chat_history = [];
if (isset($_SESSION['user_id'])) {
    $stmt = $conn->prepare("SELECT * FROM chat_history WHERE user_id = ? ORDER BY created_at DESC LIMIT 10");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $chat_history = $result->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المساعد الذكي - نظام التصنيف الإلكتروني</title>
    
    <!-- Bootstrap 5 RTL CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts - Cairo -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- AOS Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root {
            --dark-blue: #0a192f;
            --soft-gray: #f5f5f5;
            --white: #ffffff;
            --primary: #2563eb;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Cairo', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding-top: 70px;
        }

        /* Navigation */
        .navbar {
            background: linear-gradient(135deg, #0a192f 0%, #1e3a8a 100%);
            padding: 1rem 0;
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: white !important;
        }

        .navbar-brand i {
            color: #ffd700;
        }

        .nav-link {
            color: rgba(255,255,255,0.9) !important;
            font-weight: 500;
            margin: 0 0.5rem;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            color: white !important;
            transform: translateY(-2px);
        }

        .nav-link.active {
            color: #ffd700 !important;
        }

        .dropdown-menu {
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border-radius: 10px;
            padding: 10px;
        }

        .dropdown-item {
            border-radius: 8px;
            padding: 10px 15px;
            transition: all 0.3s ease;
        }

        .dropdown-item:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white !important;
            transform: translateX(-5px);
        }

        /* Chatbot Container */
        .chatbot-wrapper {
            padding: 50px 0;
        }

        .chat-container {
            background: white;
            border-radius: 30px;
            box-shadow: 0 30px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            height: 700px;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        /* Chat Header */
        .chat-header {
            background: linear-gradient(135deg, #0a192f 0%, #1e3a8a 100%);
            color: white;
            padding: 20px 25px;
            border-bottom: 3px solid #ffd700;
        }

        .bot-avatar {
            width: 60px;
            height: 60px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            border: 2px solid #ffd700;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(255, 215, 0, 0.7);
            }
            70% {
                box-shadow: 0 0 0 10px rgba(255, 215, 0, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(255, 215, 0, 0);
            }
        }

        .online-indicator {
            display: inline-block;
            width: 10px;
            height: 10px;
            background: #10b981;
            border-radius: 50%;
            margin-left: 5px;
            animation: blink 1.5s infinite;
        }

        @keyframes blink {
            0% { opacity: 1; }
            50% { opacity: 0.5; }
            100% { opacity: 1; }
        }

        /* Chat Messages */
        .chat-messages {
            flex: 1;
            overflow-y: auto;
            padding: 25px;
            background: #f8f9fa;
        }

        .message {
            display: flex;
            margin-bottom: 25px;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .bot-message {
            justify-content: flex-start;
        }

        .user-message {
            justify-content: flex-end;
        }

        .message-content {
            max-width: 70%;
            padding: 15px 20px;
            border-radius: 20px;
            position: relative;
            word-wrap: break-word;
            line-height: 1.6;
        }

        .bot-message .message-content {
            background: white;
            border-bottom-right-radius: 5px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .user-message .message-content {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-bottom-left-radius: 5px;
        }

        .message-time {
            font-size: 11px;
            color: #999;
            margin-top: 5px;
            text-align: left;
        }

        .user-message .message-time {
            color: rgba(255,255,255,0.7);
        }

        /* Chat Input */
        .chat-input-container {
            padding: 25px;
            background: white;
            border-top: 2px solid #e0e0e0;
        }

        .suggestions-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 15px;
        }

        .suggestion-chip {
            background: #f0f0f0;
            color: #333;
            padding: 8px 18px;
            border-radius: 25px;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 1px solid transparent;
        }

        .suggestion-chip:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 10px rgba(102,126,234,0.3);
        }

        #chatInput {
            border: 2px solid #e0e0e0;
            border-radius: 30px;
            padding: 15px 20px;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        #chatInput:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
            outline: none;
        }

        .btn-send {
            border-radius: 30px;
            padding: 15px 35px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-send:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102,126,234,0.4);
        }

        .btn-send:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        /* Typing Indicator */
        .typing-indicator {
            display: flex;
            gap: 5px;
            padding: 15px 20px;
            background: white;
            border-radius: 20px;
            margin-bottom: 15px;
            width: fit-content;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .typing-indicator span {
            width: 10px;
            height: 10px;
            background: #667eea;
            border-radius: 50%;
            animation: typing 1.4s infinite ease-in-out;
        }

        .typing-indicator span:nth-child(1) { animation-delay: 0s; }
        .typing-indicator span:nth-child(2) { animation-delay: 0.2s; }
        .typing-indicator span:nth-child(3) { animation-delay: 0.4s; }

        @keyframes typing {
            0%, 60%, 100% { transform: translateY(0); }
            30% { transform: translateY(-10px); }
        }

        /* Welcome Message */
        .welcome-message {
            text-align: center;
            color: #666;
            padding: 40px 20px;
            background: white;
            border-radius: 15px;
            margin: 20px;
        }

        .welcome-message i {
            font-size: 60px;
            color: #667eea;
            margin-bottom: 20px;
        }

        .welcome-message h5 {
            font-size: 24px;
            margin-bottom: 15px;
            color: #333;
        }

        /* Classification Section */
        .classification-section {
            background: #f8f9fa;
            padding: 60px 0;
        }

        .classification-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .classification-result {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 20px;
            margin-top: 20px;
        }

        /* Footer */
        .footer {
            background: #0a192f;
            color: white;
            padding: 30px 0;
            margin-top: 50px;
        }

        /* Dark Mode */
        body.dark-mode .chat-container {
            background: #2d2d2d;
        }

        body.dark-mode .chat-messages {
            background: #1a1a1a;
        }

        body.dark-mode .bot-message .message-content {
            background: #2d2d2d;
            color: #f0f0f0;
        }

        body.dark-mode .chat-input-container {
            background: #2d2d2d;
            border-top-color: #404040;
        }

        body.dark-mode #chatInput {
            background: #1a1a1a;
            border-color: #404040;
            color: #f0f0f0;
        }

        body.dark-mode .suggestion-chip {
            background: #1a1a1a;
            color: #b0b0b0;
        }

        body.dark-mode .welcome-message {
            background: #2d2d2d;
            color: #b0b0b0;
        }

        body.dark-mode .welcome-message h5 {
            color: #f0f0f0;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .chat-container {
                height: 600px;
            }

            .message-content {
                max-width: 85%;
            }

            .suggestions-container {
                display: none;
            }

            .btn-send {
                padding: 15px 20px;
            }
        }

        @media (max-width: 576px) {
            .chat-container {
                height: 500px;
            }

            .chat-header h4 {
                font-size: 16px;
            }

            .bot-avatar {
                width: 45px;
                height: 45px;
                font-size: 22px;
            }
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
                        <a class="nav-link active" href="chatbot.php">المساعد الذكي</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="quiz.php">الاختبارات</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">حول المشروع</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle"></i>
                                <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="dashboard.php">
                                        <i class="fas fa-chart-line me-2 text-primary"></i>
                                        لوحة التحكم
                                    </a>
                                </li>
                                <?php if ($_SESSION['user_role'] == 'admin'): ?>
                                <li>
                                    <a class="dropdown-item text-warning" href="admin/dashboard.php">
                                        <i class="fas fa-crown me-2"></i>
                                        لوحة الأدمن
                                    </a>
                                </li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item text-danger" href="logout.php">
                                        <i class="fas fa-sign-out-alt me-2"></i>
                                        تسجيل خروج
                                    </a>
                                </li>
                            </ul>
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

    <!-- Chatbot Section -->
    <section class="chatbot-wrapper">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <!-- Chat Container -->
                    <div class="chat-container" data-aos="fade-up">
                        <!-- Chat Header -->
                        <div class="chat-header">
                            <div class="d-flex align-items-center">
                                <div class="bot-avatar ms-3">
                                    <i class="fas fa-robot"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center">
                                        <h4 class="mb-1">المساعد الذكي</h4>
                                        <span class="online-indicator me-2"></span>
                                        <span class="small">متصل</span>
                                    </div>
                                    <p class="mb-0 small">
                                        أجب عن أسئلتك في التصنيف الإلكتروني
                                    </p>
                                </div>
                                <div>
                                    <span class="badge bg-warning text-dark">
                                        <i class="fas fa-star"></i> ذكي
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Chat Messages -->
                        <div class="chat-messages" id="chatMessages">
                            <!-- Welcome Message -->
                            <div class="text-center welcome-message" id="welcomeMessage">
                                <i class="fas fa-robot"></i>
                                <h5>مرحباً بك في المساعد الذكي</h5>
                                <p class="text-muted">أنا هنا لمساعدتك في فهم أنظمة التصنيف</p>
                                <p class="small text-muted mb-3">يمكنك سؤالي عن:</p>
                                <div class="d-flex justify-content-center gap-2 flex-wrap">
                                    <span class="badge bg-primary p-2">تصنيف ديوي</span>
                                    <span class="badge bg-success p-2">UDC</span>
                                    <span class="badge bg-info p-2">رؤوس الموضوعات</span>
                                    <span class="badge bg-warning p-2">البيانات الوصفية</span>
                                    <span class="badge bg-danger p-2">أرقام التصنيف</span>
                                </div>
                            </div>
                            
                            <!-- Chat History -->
                            <?php if (!empty($chat_history)): ?>
                                <?php foreach(array_reverse($chat_history) as $chat): ?>
                                    <!-- User Message -->
                                    <div class="message user-message">
                                        <div class="message-content">
                                            <?php echo htmlspecialchars($chat['user_message']); ?>
                                            <div class="message-time">
                                                <?php echo date('h:i A', strtotime($chat['created_at'])); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Bot Message -->
                                    <div class="message bot-message">
                                        <div class="message-content">
                                            <i class="fas fa-robot ms-2"></i>
                                            <?php echo nl2br(htmlspecialchars($chat['bot_reply'])); ?>
                                            <div class="message-time">
                                                <?php echo date('h:i A', strtotime($chat['created_at'])); ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Typing Indicator -->
                        <div class="px-4" id="typingIndicator" style="display: none;">
                            <div class="typing-indicator">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                        </div>
                        
                        <!-- Chat Input -->
                        <div class="chat-input-container">
                            <!-- Suggestions -->
                            <div class="suggestions-container" id="suggestions">
                                <span class="suggestion-chip" data-question="ما هو تصنيف ديوي؟">
                                    <i class="fas fa-question-circle ms-1"></i> تصنيف ديوي
                                </span>
                                <span class="suggestion-chip" data-question="ما رقم كتب الحاسوب؟">
                                    <i class="fas fa-laptop ms-1"></i> كتب الحاسوب
                                </span>
                                <span class="suggestion-chip" data-question="شرح نظام UDC">
                                    <i class="fas fa-book ms-1"></i> نظام UDC
                                </span>
                                <span class="suggestion-chip" data-question="ما هي رؤوس الموضوعات؟">
                                    <i class="fas fa-tags ms-1"></i> رؤوس الموضوعات
                                </span>
                                <span class="suggestion-chip" data-question="ما هو التصنيف الإلكتروني؟">
                                    <i class="fas fa-globe ms-1"></i> تصنيف إلكتروني
                                </span>
                                <span class="suggestion-chip" data-question="What is DDC?">
                                    <i class="fas fa-language ms-1"></i> What is DDC?
                                </span>
                            </div>
                            
                            <!-- Input Area -->
                            <div class="input-group">
                                <input type="text" 
                                       class="form-control" 
                                       id="chatInput" 
                                       placeholder="اكتب سؤالك هنا..."
                                       autocomplete="off"
                                       dir="auto">
                                <button class="btn btn-send" type="button" id="sendMessage">
                                    <i class="fas fa-paper-plane ms-2"></i>
                                    إرسال
                                </button>
                            </div>
                            
                            <!-- Quick Actions -->
                            <div class="mt-2 text-center">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle me-1"></i>
                                    يمكنك السؤال بالعربية أو الإنجليزية
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Classification Assistant Section -->
    <section class="classification-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="classification-card" data-aos="fade-up">
                        <div class="text-center mb-4">
                            <h3>
                                <i class="fas fa-magic text-primary ms-2"></i>
                                المساعد الذكي للتصنيف
                            </h3>
                            <p class="text-muted">
                                أدخل عنوان الكتاب أو الموضوع للحصول على رقم تصنيف مناسب
                            </p>
                        </div>
                        
                        <form id="classificationForm">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">عنوان الكتاب</label>
                                    <input type="text" 
                                           class="form-control" 
                                           id="bookTitle" 
                                           placeholder="مثال: مقدمة في علوم الحاسوب">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">الموضوع (اختياري)</label>
                                    <input type="text" 
                                           class="form-control" 
                                           id="bookTopic" 
                                           placeholder="مثال: برمجة، شبكات">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-3">
                                <i class="fas fa-search ms-2"></i>
                                احصل على التصنيف
                            </button>
                        </form>
                        
                        <div id="classificationResult" class="classification-result" style="display: none;">
                            <!-- Results will be displayed here -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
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

        // Dark Mode Toggle
        const darkModeToggle = document.getElementById('darkModeToggle');
        const body = document.body;
        
        if (localStorage.getItem('darkMode') === 'enabled') {
            body.classList.add('dark-mode');
            darkModeToggle.innerHTML = '<i class="fas fa-sun"></i>';
        }
        
        darkModeToggle.addEventListener('click', function() {
            body.classList.toggle('dark-mode');
            if (body.classList.contains('dark-mode')) {
                localStorage.setItem('darkMode', 'enabled');
                darkModeToggle.innerHTML = '<i class="fas fa-sun"></i>';
            } else {
                localStorage.setItem('darkMode', 'disabled');
                darkModeToggle.innerHTML = '<i class="fas fa-moon"></i>';
            }
        });

        // Chat functionality
        const chatMessages = document.getElementById('chatMessages');
        const chatInput = document.getElementById('chatInput');
        const sendButton = document.getElementById('sendMessage');
        const typingIndicator = document.getElementById('typingIndicator');
        const welcomeMessage = document.getElementById('welcomeMessage');
        const suggestions = document.querySelectorAll('.suggestion-chip');

        // Hide welcome message if there are messages
        <?php if (!empty($chat_history)): ?>
        if (welcomeMessage) {
            welcomeMessage.style.display = 'none';
        }
        <?php endif; ?>

        // Send message function
        async function sendMessage() {
            const message = chatInput.value.trim();
            
            if (message === '') {
                showToast('الرجاء كتابة رسالة', 'warning');
                return;
            }
            
            // Disable input and button while sending
            chatInput.disabled = true;
            sendButton.disabled = true;
            
            // Hide welcome message
            if (welcomeMessage) {
                welcomeMessage.style.display = 'none';
            }
            
            // Add user message
            addMessage(message, 'user');
            chatInput.value = '';
            
            // Show typing indicator
            typingIndicator.style.display = 'block';
            scrollToBottom();
            
            try {
                const response = await fetch('chatbot/process.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ message: message })
                });
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const data = await response.json();
                
                // Hide typing indicator
                typingIndicator.style.display = 'none';
                
                // Add bot response
                if (data.response) {
                    addMessage(data.response, 'bot');
                } else if (data.error) {
                    addMessage('عذراً، حدث خطأ: ' + data.error, 'bot');
                } else {
                    addMessage('عذراً، لم أتمكن من فهم سؤالك. حاول بطريقة أخرى.', 'bot');
                }
                
                scrollToBottom();
                
            } catch (error) {
                console.error('Error:', error);
                typingIndicator.style.display = 'none';
                addMessage('عذراً، حدث خطأ في الاتصال بالخادم. تأكد من اتصالك بالإنترنت.', 'bot');
                scrollToBottom();
            } finally {
                // Re-enable input and button
                chatInput.disabled = false;
                sendButton.disabled = false;
                chatInput.focus();
            }
        }

        // Add message to chat
        function addMessage(text, sender) {
            const messageDiv = document.createElement('div');
            messageDiv.className = `message ${sender}-message`;
            
            const now = new Date();
            const timeString = now.toLocaleTimeString('ar-EG', { 
                hour: '2-digit', 
                minute: '2-digit' 
            });
            
            messageDiv.innerHTML = `
                <div class="message-content">
                    ${sender === 'bot' ? '<i class="fas fa-robot ms-2"></i>' : ''}
                    ${text.replace(/\n/g, '<br>')}
                    <div class="message-time">${timeString}</div>
                </div>
            `;
            
            chatMessages.appendChild(messageDiv);
            scrollToBottom();
        }

        // Scroll to bottom
        function scrollToBottom() {
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }

        // Toast notification
        function showToast(message, type = 'info') {
            const toast = document.createElement('div');
            toast.style.cssText = `
                position: fixed;
                bottom: 20px;
                right: 20px;
                background: white;
                color: #333;
                padding: 12px 24px;
                border-radius: 8px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                z-index: 9999;
                border-right: 4px solid ${type === 'success' ? '#28a745' : type === 'warning' ? '#ffc107' : '#17a2b8'};
                direction: rtl;
                animation: slideIn 0.3s ease;
            `;
            toast.innerHTML = message;
            document.body.appendChild(toast);
            
            setTimeout(() => {
                toast.remove();
            }, 3000);
        }

        // Event listeners
        sendButton.addEventListener('click', sendMessage);
        
        chatInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                sendMessage();
            }
        });

        // Suggestion chips
        suggestions.forEach(chip => {
            chip.addEventListener('click', function() {
                chatInput.value = this.dataset.question;
                sendMessage();
            });
        });

        // Focus input
        chatInput.focus();

        // Classification form
        const classificationForm = document.getElementById('classificationForm');
        const classificationResult = document.getElementById('classificationResult');
        
        if (classificationForm) {
            classificationForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                const title = document.getElementById('bookTitle').value.trim();
                const topic = document.getElementById('bookTopic').value.trim();
                
                if (!title && !topic) {
                    showToast('الرجاء إدخال عنوان الكتاب أو الموضوع', 'warning');
                    return;
                }
                
                const submitBtn = this.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> جاري البحث...';
                submitBtn.disabled = true;
                
                try {
                    const response = await fetch('chatbot/classification_helper.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ title, topic })
                    });
                    
                    const result = await response.json();
                    
                    if (result.error) {
                        showToast('حدث خطأ في الاتصال', 'error');
                    } else if (result.data && result.data.length > 0) {
                        let html = '<h6 class="mb-3">نتائج البحث:</h6><div class="row">';
                        result.data.forEach(item => {
                            html += `
                                <div class="col-md-6 mb-3">
                                    <div class="card">
                                        <div class="card-body">
                                            <h6 class="card-title text-primary">${escapeHtml(item.subject)}</h6>
                                            <p class="mb-1"><strong>ديوي:</strong> ${escapeHtml(item.dewey_number || 'غير محدد')}</p>
                                            <p class="mb-1"><strong>UDC:</strong> ${escapeHtml(item.udc_number || 'غير محدد')}</p>
                                            <p class="mb-1"><strong>رأس الموضوع:</strong> ${escapeHtml(item.subject_heading || 'غير محدد')}</p>
                                            <small class="text-muted">${escapeHtml(item.keywords || '')}</small>
                                        </div>
                                    </div>
                                </div>
                            `;
                        });
                        html += '</div>';
                        classificationResult.innerHTML = html;
                    } else {
                        classificationResult.innerHTML = `
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                لا توجد نتائج. جرب كلمات مفتاحية مختلفة.
                            </div>
                        `;
                    }
                    
                    classificationResult.style.display = 'block';
                    
                } catch (error) {
                    console.error('Error:', error);
                    showToast('فشل الاتصال بالخادم', 'error');
                } finally {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }
            });
        }

        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.padding = '0.5rem 0';
                navbar.style.boxShadow = '0 2px 20px rgba(0,0,0,0.2)';
            } else {
                navbar.style.padding = '1rem 0';
                navbar.style.boxShadow = '0 2px 20px rgba(0,0,0,0.1)';
            }
        });
    </script>
</body>
</html>