<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    $host = "localhost";
    $user = "root";
    $pass = "";
    $dbname = "books_data";

    $conn = new mysqli($host, $user, $pass, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $title = $conn->real_escape_string(trim($_POST['title']));
    $publisher = $conn->real_escape_string(trim($_POST['publisher']));
    $author = $conn->real_escape_string(trim($_POST['author']));
    $edition = $conn->real_escape_string(trim($_POST['edition']));
    $no_of_page = !empty($_POST['no_of_page']) ? intval($_POST['no_of_page']) : NULL;
    $price = !empty($_POST['price']) ? floatval($_POST['price']) : NULL;
    $publish_date = !empty($_POST['publish_date']) ? $_POST['publish_date'] : NULL;
    $isbn = $conn->real_escape_string(trim($_POST['isbn']));

    $stmt = $conn->prepare("INSERT INTO books (title, publisher, author, edition, no_of_page, price, publish_date, isbn) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param(
        "ssssddss",
        $title,
        $publisher,
        $author,
        $edition,
        $no_of_page,
        $price,
        $publish_date,
        $isbn
    );

    if ($stmt->execute()) {
        echo "<p style='color:green;'>Book added successfully!</p>";
    } else {
        echo "<p style='color:red;'>Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Book</title>
</head>
<body>
    <h2>Add New Book</h2>
    <form method="post" action="">
        Title: <input type="text" name="title" required><br><br>
        Publisher: <input type="text" name="publisher" required><br><br>
        Author: <input type="text" name="author" required><br><br>
        Edition: <input type="text" name="edition"><br><br>
        Number of Pages: <input type="number" name="no_of_page" min="1"><br><br>
        Price: <input type="number" step="0.01" name="price" min="0"><br><br>
        Publish Date: <input type="date" name="publish_date"><br><br>
        ISBN: <input type="text" name="isbn"><br><br>
        <input type="submit" name="submit" value="Add Book">
    </form>
</body>
</html>
