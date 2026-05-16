<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'غير مصرح']);
    exit();
}

$userId = $_SESSION['user_id'];

// Get statistics
$stats = [];

// Quiz stats
$quizQuery = "SELECT COUNT(*) as attempts, AVG(percentage) as avg_score 
              FROM quiz_results WHERE user_id = ?";
$stmt = $conn->prepare($quizQuery);
$stmt->bind_param("i", $userId);
$stmt->execute();
$quizResult = $stmt->get_result()->fetch_assoc();

$stats['quiz_attempts'] = (int)($quizResult['attempts'] ?? 0);
$stats['avg_score'] = round($quizResult['avg_score'] ?? 0, 2);

// Chat stats
$chatQuery = "SELECT COUNT(*) as chats FROM chat_history WHERE user_id = ?";
$stmt = $conn->prepare($chatQuery);
$stmt->bind_param("i", $userId);
$stmt->execute();
$chatResult = $stmt->get_result()->fetch_assoc();
$stats['chat_sessions'] = (int)($chatResult['chats'] ?? 0);

// Recent quizzes
$recentQuery = "SELECT * FROM quiz_results WHERE user_id = ? ORDER BY created_at DESC LIMIT 5";
$stmt = $conn->prepare($recentQuery);
$stmt->bind_param("i", $userId);
$stmt->execute();
$recentQuizzes = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$formattedQuizzes = [];
foreach ($recentQuizzes as $quiz) {
    $formattedQuizzes[] = [
        'score' => $quiz['score'],
        'total' => $quiz['total_questions'],
        'percentage' => $quiz['percentage'],
        'date' => date('Y/m/d', strtotime($quiz['created_at']))
    ];
}

// Recent chats
$chatQuery = "SELECT * FROM chat_history WHERE user_id = ? ORDER BY created_at DESC LIMIT 5";
$stmt = $conn->prepare($chatQuery);
$stmt->bind_param("i", $userId);
$stmt->execute();
$recentChats = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$formattedChats = [];
foreach ($recentChats as $chat) {
    $formattedChats[] = [
        'user_message' => $chat['user_message'],
        'bot_reply' => $chat['bot_reply'],
        'datetime' => date('Y/m/d H:i', strtotime($chat['created_at']))
    ];
}

// Chart data
$chartQuery = "SELECT percentage FROM quiz_results WHERE user_id = ? ORDER BY created_at DESC LIMIT 4";
$stmt = $conn->prepare($chartQuery);
$stmt->bind_param("i", $userId);
$stmt->execute();
$chartResults = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$chartData = array_reverse(array_column($chartResults, 'percentage'));
while (count($chartData) < 4) {
    array_unshift($chartData, 0);
}

echo json_encode([
    'success' => true,
    'stats' => $stats,
    'recent_quizzes' => $formattedQuizzes,
    'recent_chats' => $formattedChats,
    'chart_data' => $chartData,
    'last_update' => date('Y-m-d H:i:s')
]);
?>