<?php
require 'db_connect.php';

$sql = "SELECT id, password FROM users";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $userId = $row['id'];
        $password = $row['password'];

        // Skip if already hashed (usually 60 characters with $2y$ prefix)
        if (strlen($password) === 60 && str_starts_with($password, '$2y$')) {
            continue;
        }

        // Hash and update
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $updateStmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $updateStmt->bind_param("si", $hashedPassword, $userId);
        $updateStmt->execute();
        $updateStmt->close();

        echo "Updated user ID $userId<br>";
    }

    echo "<br>✅ Passwords updated securely.";
} else {
    echo "No users found.";
}

$conn->close();
?>
