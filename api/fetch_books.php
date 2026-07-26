<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
checkAuth();
checkRole('user');

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category = $_POST['category'] ?? '';
    
    $valid_categories = ['App Development' => 'mobile+development', 'Mobile Development' => 'mobile+development', 'AI' => 'artificial+intelligence'];
    
    // For App Development, let's use web+development as an alternative since the assignment PDF mentions: web development, mobile development, artificial intelligence
    // The dropdown has: App Development, Mobile Development, AI
    if ($category === 'App Development') {
        $query = 'web+development';
    } elseif ($category === 'Mobile Development') {
        $query = 'mobile+development';
    } elseif ($category === 'AI') {
        $query = 'artificial+intelligence';
    } else {
        echo json_encode(['error' => 'Invalid category']);
        exit;
    }

    $user_id = $_SESSION['user_id'];
    
    // Check rate limit: 5 times within 24 hours
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM api_logs WHERE user_id = ? AND request_time >= DATE_SUB(NOW(), INTERVAL 24 HOUR)");
    $stmt->execute([$user_id]);
    $request_count = $stmt->fetchColumn();

    if ($request_count >= 5) {
        echo json_encode(['error' => 'Rate limit exceeded. Max 5 API requests per 24 hours.']);
        exit;
    }

    // Log the API request
    $stmt = $pdo->prepare("INSERT INTO api_logs (user_id, request_time) VALUES (?, NOW())");
    $stmt->execute([$user_id]);

    // Fetch from Google Books API
    $url = "https://www.googleapis.com/books/v1/volumes?q=" . $query;
    $response = @file_get_contents($url);
    
    if ($response === FALSE) {
        echo json_encode(['error' => 'Failed to fetch data from API.']);
        exit;
    }
    
    $data = json_decode($response, true);
    $books = [];
    
    if (isset($data['items'])) {
        foreach ($data['items'] as $item) {
            $title = $item['volumeInfo']['title'] ?? 'Unknown Title';
            $author = isset($item['volumeInfo']['authors']) ? implode(', ', $item['volumeInfo']['authors']) : 'Unknown Author';
            
            // Insert into db silently
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM books WHERE title = ? AND category = ?");
            $stmt->execute([$title, $category]);
            if ($stmt->fetchColumn() == 0) {
                $insertStmt = $pdo->prepare("INSERT INTO books (title, author, category) VALUES (?, ?, ?)");
                $insertStmt->execute([$title, $author, $category]);
            }
            
            $books[] = ['title' => $title, 'author' => $author];
        }
    }

    echo json_encode(['success' => true, 'books' => $books]);
} else {
    echo json_encode(['error' => 'Invalid request method.']);
}
?>
