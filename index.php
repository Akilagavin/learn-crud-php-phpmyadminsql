<?php
// --- THE CONNECTION (The Handshake) ---
$host = 'localhost'; $user = 'root'; $pass = ''; $db = 'simple_crud';
$conn = new mysqli($host, $user, $pass, $db);

// 1. CREATE (POST Method: Like sending a sealed letter)
// Technical term: 'POST' keeps data hidden from the URL for security.
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $conn->query("INSERT INTO items (name) VALUES ('$name')");
}

// 2. DELETE (GET Method: Like a postcard everyone can see)
// Technical term: 'GET' puts the ID in the URL (e.g., ?delete=5).
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM items WHERE id=$id");
}

// 3. UPDATE (POST Method: Swapping old info for new)
// Technical term: Synchronizing the server data with your input.
if (isset($_POST['update'])) {
    $id = $_POST['id']; $name = $_POST['name'];
    $conn->query("UPDATE items SET name='$name' WHERE id=$id");
}

// 4. READ (The Fetch: Getting the latest list)
// Technical term: Executing a 'Query' to retrieve the 'Result Set'.
$result = $conn->query("SELECT * FROM items");
?>

<!DOCTYPE html>
<html>
<body>

    <h2>Add New Item</h2>
    <form method="POST">
        <input type="text" name="name" required>
        <button type="submit" name="add">Add to Database</button>
    </form>

    <hr>

    <h2>Current Records</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Name (Edit and Save)</th>
            <th>Action</th>
        </tr>
        
        <?php 
        // THE LOOP: PHP walks through the database list one by one.
        // Technical term: 'fetch_assoc' turns a database row into a PHP variable.
        while($row = $result->fetch_assoc()): 
        ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td>
                <form method="POST">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                    <input type="text" name="name" value="<?php echo $row['name']; ?>">
                    <button type="submit" name="update">Update</button>
                </form>
            </td>
            <td>
                <a href="?delete=<?php echo $row['id']; ?>">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

</body>
</html>