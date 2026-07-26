<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
checkAuth();
checkRole('user');

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_request'])) {
    $category = $_POST['category'] ?? '';
    $book_title = $_POST['book_title'] ?? '';

    if ($category && $book_title) {
        $stmt = $pdo->prepare("INSERT INTO book_requests (user_id, book_title, category, status) VALUES (?, ?, ?, 'pending')");
        try {
            $stmt->execute([$_SESSION['user_id'], $book_title, $category]);
            $success = "Book requested successfully.";
        } catch (PDOException $e) {
            $error = "Failed to submit request.";
        }
    } else {
        $error = "Please select a category and a book.";
    }
}
?>
<?php require_once '../includes/header.php'; ?>
<div class="row">
    <div class="col-md-8 mx-auto">
        <h2 class="mb-4">Request a Book</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <div class="card mb-4">
            <div class="card-body">
                <form id="bookRequestForm" method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($_SESSION['username']); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" value="<?php echo htmlspecialchars($_SESSION['email']); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select class="form-select" id="category" name="category" required>
                            <option value="">Select a Category</option>
                            <option value="App Development">App Development</option>
                            <option value="Mobile Development">Mobile Development</option>
                            <option value="AI">AI</option>
                        </select>
                    </div>
                    
                    <div id="loading" class="text-primary d-none mb-3">Fetching books from API...</div>
                    <div id="apiError" class="alert alert-danger d-none"></div>

                    <div class="mb-3" id="bookTitleContainer" style="display: none;">
                        <label class="form-label">Book Title</label>
                        <select class="form-select" id="book_title" name="book_title" required>
                            <!-- Populated by JS -->
                        </select>
                    </div>
                    
                    <button type="submit" name="submit_request" class="btn btn-primary" id="submitBtn" disabled>Submit Request</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('category').addEventListener('change', function() {
    const category = this.value;
    const bookSelect = document.getElementById('book_title');
    const bookContainer = document.getElementById('bookTitleContainer');
    const loading = document.getElementById('loading');
    const apiError = document.getElementById('apiError');
    const submitBtn = document.getElementById('submitBtn');

    if (!category) {
        bookContainer.style.display = 'none';
        submitBtn.disabled = true;
        return;
    }

    loading.classList.remove('d-none');
    apiError.classList.add('d-none');
    bookContainer.style.display = 'none';
    submitBtn.disabled = true;

    const formData = new FormData();
    formData.append('category', category);

    fetch('../api/fetch_books.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        loading.classList.add('d-none');
        if (data.error) {
            apiError.textContent = data.error;
            apiError.classList.remove('d-none');
        } else if (data.success) {
            bookSelect.innerHTML = '<option value="">Select a Book</option>';
            data.books.forEach(book => {
                const option = document.createElement('option');
                option.value = book.title;
                option.textContent = book.title + ' (by ' + book.author + ')';
                bookSelect.appendChild(option);
            });
            bookContainer.style.display = 'block';
            submitBtn.disabled = false;
        }
    })
    .catch(error => {
        loading.classList.add('d-none');
        apiError.textContent = 'A network error occurred. Please try again.';
        apiError.classList.remove('d-none');
    });
});
</script>
<?php require_once '../includes/footer.php'; ?>
