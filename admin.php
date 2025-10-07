<?php

$conn = new mysqli("localhost", "root", "", "secure_app");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']); 
    $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $msg = "<p style='color:green;'> User deleted successfully.</p>";
    } else {
        $msg = "<p style='color:red;'>Error deleting user.</p>";
    }
    $stmt->close();
}

$result = $conn->query("SELECT id, username, email FROM users ORDER BY id ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Manage Users</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 30px auto;
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 8px #ccc;
        }
        h2 {
            color: #333;
            border-bottom: 2px solid #555;
            padding-bottom: 5px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            background: #fff;
            border-radius: 6px;
            overflow: hidden;
            box-shadow: 0 0 5px #ddd;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px 12px;
            text-align: left;
            font-size: 14px;
        }
        th {
            background-color: #f2f2f2;
            color: #333;
        }
        a.delete {
            background: #e74c3c;
            color: white;
            padding: 5px 10px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 13px;
        }
        a.delete:hover {
            background: #c0392b;
        }
        .msg {
            margin-bottom: 15px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<h2>Admin Dashboard - Manage Users</h2>

<div class="msg">
    <?php if (!empty($msg)) echo $msg; ?>
</div>

<table>
    <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Email</th>
        <th>Action</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['username']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><a class="delete" href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a></td>
        </tr>
    <?php } ?>
</table>

</body>
</html>
<?php $conn->close(); ?>
