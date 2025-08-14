<?php
// Enable MySQLi error reporting for debugging
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Database connection parameters
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "books_data";

// Connect to database
$conn = new mysqli($host, $user, $pass, $dbname);

// Initialize variables
$id = 1;
$error = "";
$success = "";

// Determine ID and validate
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 1;
    if ($id <= 0) {
        die("Invalid or missing book ID.");
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : ;
    if ($id <= 0) {
        die("Invalid or missing book ID.");
    }
}

// Fetch existing book data for GET or after POST (to refill form)
if ($_SERVER['REQUEST_METHOD'] === 'GET' || $error || $success) {
    $stmt = $conn->prepare("SELECT title, publisher, author, edition, no_of_page, price, publish_date, isbn FROM books WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows === 1) {
        $stmt->bind_result($title, $publisher, $author, $edition, $no_of_page, $price, $publish_date, $isbn);
        $stmt->fetch();
    } else {
        die("Book not found.");
    }
    $stmt->close();
}

// Process form submission (POST request)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $publisher = trim($_POST['publisher']);
    $author = trim($_POST['author']);
    $edition = trim($_POST['edition']);
    $no_of_page = isset($_POST['no_of_page']) && $_POST['no_of_page'] !== '' ? intval($_POST['no_of_page']) : null;
    $price = isset($_POST['price']) && $_POST['price'] !== '' ? floatval($_POST['price']) : null;
    $publish_date = isset($_POST['publish_date']) && $_POST['publish_date'] !== '' ? $_POST['publish_date'] : null;
    $isbn = trim($_POST['isbn']);

    // Debug output (comment out after testing)
    echo "<pre>Debug Data:\n";
    var_dump([
        'id' => $id,
        'title' => $title,
        'publisher' => $publisher,
        'author' => $author,
        'edition' => $edition,
        'no_of_page' => $no_of_page,
        'price' => $price,
        'publish_date' => $publish_date,
        'isbn' => $isbn
    ]);
    echo "</pre>";

    // Basic validation
    if (empty($title) || empty($publisher) || empty($author)) {
        $error = "Title, Publisher, and Author are required fields.";
    }

    if (!$error) {
        $stmt = $conn->prepare("UPDATE books SET title=?, publisher=?, author=?, edition=?, no_of_page=?, price=?, publish_date=?, isbn=? WHERE id=?");
        $stmt->bind_param(
            "sssisdssi",
            $title,
            $publisher,
            $author,
            $edition,
            $no_of_page,
            $price,
            $publish_date,
            $isbn,
            $id
        );

        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            $success = "Book updated successfully.";
        } else {
            $error = "No changes made or book not found. Please try changing some values.";
        }
        $stmt->close();

        // Refresh the data to show updated values in the form
        $stmt = $conn->prepare("SELECT title, publisher, author, edition, no_of_page, price, publish_date, isbn FROM books WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows === 1) {
            $stmt->bind_result($title, $publisher, $author, $edition, $no_of_page, $price, $publish_date, $isbn);
            $stmt->fetch();
        } else {
            $error = "Book not found after update.";
        }
        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Book</title>
</head>
<body>
    <h2>Edit Book</h2>

    <?php if ($error): ?>
        <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <?php if ($success): ?>
        <p style="color:green;"><?php echo htmlspecialchars($success); ?></p>
    <?php endif; ?>

    <form method="post" action="">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">

        Title: <input type="text" name="title" value="<?php echo htmlspecialchars($title ?? ''); ?>" required><br><br>
        Publisher: <input type="text" name="publisher" value="<?php echo htmlspecialchars($publisher ?? ''); ?>" required><br><br>
        Author: <input type="text" name="author" value="<?php echo htmlspecialchars($author ?? ''); ?>" required><br><br>
        Edition: <input type="text" name="edition" value="<?php echo htmlspecialchars($edition ?? ''); ?>"><br><br>
        Number of Pages: <input type="number" name="no_of_page" min="1" value="<?php echo htmlspecialchars($no_of_page ?? ''); ?>"><br><br>
        Price: <input type="number" step="0.01" name="price" min="0" value="<?php echo htmlspecialchars($price ?? ''); ?>"><br><br>
        Publish Date: <input type="date" name="publish_date" value="<?php echo htmlspecialchars($publish_date ?? ''); ?>"><br><br>
        ISBN: <input type="text" name="isbn" value="<?php echo htmlspecialchars($isbn ?? ''); ?>"><br><br>

        <input type="submit" value="Update Book">
    </form>

    <p><a href="view_books.php">Back to Books List</a></p>
</body>
</html>
