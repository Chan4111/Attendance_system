<?php
require_once 'config/db.php';

try {
    // 1. Pehle check karein ki Roles table mein data hai ya nahi
    $roleCheck = $pdo->query("SELECT COUNT(*) FROM roles")->fetchColumn();
    if ($roleCheck == 0) {
        $pdo->exec("INSERT INTO roles (role_name) VALUES ('Super Admin'), ('Admin'), ('Employee')");
        echo "Roles Created...<br>";
    }

    // 2. Check karein ki Admin pehle se exist toh nahi karta
    $email = 'admin@company.com';
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    
    if ($stmt->rowCount() == 0) {
        // Password ko hash karna (Sabse Secure Tarika)
        $password = 'admin123'; 
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        
        $sql = "INSERT INTO users (full_name, email, password, role_id, status) VALUES (?, ?, ?, ?, ?)";
        $pdo->prepare($sql)->execute(['Main Super Admin', $email, $hashed_password, 1, 'active']);
        
        echo "<h3 style='color:green;'>Success! Super Admin Created.</h3>";
        echo "<b>Email:</b> $email <br>";
        echo "<b>Password:</b> $password <br><br>";
        echo "<a href='index.php'>Ab Login Karein</a>";
    } else {
        echo "<h3 style='color:orange;'>Admin pehle se hi bana hua hai!</h3>";
        echo "<a href='index.php'>Login Page par jayein</a>";
    }

} catch (PDOException $e) {
    die("<h3 style='color:red;'>Error: " . $e->getMessage() . "</h3>");
}
?>
