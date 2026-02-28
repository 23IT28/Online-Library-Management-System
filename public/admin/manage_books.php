<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

require_once '../../classes/Book.php';

$book = new Book();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_book'])) {
        $title = $_POST['title'];
        $author = $_POST['author'];
        $publisher = $_POST['publisher'];
        $edition = $_POST['edition'];
        $category = $_POST['category'];
        $isbn = $_POST['isbn'];
        $quantity = $_POST['quantity'];
        $book->addBook($title, $author, $publisher, $edition, $category, $isbn, $quantity);
        $success = "Book added successfully.";
    } elseif (isset($_POST['update_book'])) {
        $id = $_POST['id'];
        $title = $_POST['title'];
        $author = $_POST['author'];
        $publisher = $_POST['publisher'];
        $edition = $_POST['edition'];
        $category = $_POST['category'];
        $isbn = $_POST['isbn'];
        $quantity = $_POST['quantity'];
        $book->updateBook($id, $title, $author, $publisher, $edition, $category, $isbn, $quantity);
        $success = "Book updated successfully.";
    } elseif (isset($_POST['delete_book'])) {
        $id = $_POST['id'];
        $book->deleteBook($id);
        $success = "Book deleted successfully.";
    }
}

$books = $book->getAllBooks();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Books</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <div class="container">
        <h2>Manage Books</h2>
        <?php if (isset($success)) echo "<p class='success'>$success</p>"; ?>

        <h3>Add Book</h3>
        <form method="POST">
            <input type="hidden" name="add_book" value="1">
            <label>Title:</label><input type="text" name="title" required>
            <label>Author:</label><input type="text" name="author" required>
            <label>Publisher:</label><input type="text" name="publisher">
            <label>Edition:</label><input type="text" name="edition">
            <label>Category:</label><input type="text" name="category">
            <label>ISBN:</label><input type="text" name="isbn">
            <label>Quantity:</label><input type="number" name="quantity" required>
            <button class="btn btn-green" type="submit">Add Book</button>
        </form>

        <h3>All Books</h3>
        <table>
            <tr>
                <th>Title</th>
                <th>Author</th>
                <th>Category</th>
                <th>Quantity</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($books as $b): ?>
            <tr>
                <td><?php echo $b['title']; ?></td>
                <td><?php echo $b['author']; ?></td>
                <td><?php echo $b['category']; ?></td>
                <td><?php echo $b['quantity']; ?></td>
                <td>
                    <a href="edit_book.php?id=<?php echo $b['id']; ?>">Edit</a>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="delete_book" value="1">
                        <input type="hidden" name="id" value="<?php echo $b['id']; ?>">
                        <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>

        <a href="dashboard.php">Back to Dashboard</a>
    </div>
</body>
</html>
