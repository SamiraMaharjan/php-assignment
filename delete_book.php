<?php
// Database connection parameters
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "books_data"; 

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['id'])) {
    var_dump($_GET['id']); // Debug output
}

if (isset($_GET['id']) && ctype_digit($_GET['id'])) {
    $id = intval($_GET['id']);
    
    $check = $conn->prepare("SELECT id FROM books WHERE id = ?");
    $check->bind_param("i", $id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows === 1) {
        $check->close();
        $stmt = $conn->prepare("DELETE FROM books WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            echo "Book with ID $id has been deleted successfully.<br>";
        } else {
            echo "Error deleting book: " . $stmt->error . "<br>";
        }
        $stmt->close();
    } else {
        echo "Book with ID $id does not exist.<br>";
        $check->close();
    }
} else {
    echo "Invalid book ID.<br>";
}

$conn->close();

echo '<a href="view_books.php">Back to Books List</a>';
?>
