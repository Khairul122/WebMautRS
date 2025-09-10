<?php
session_start();

require_once __DIR__ . '/koneksi.php';

echo "<h2>Test Login Database</h2>";

echo "<h3>1. Test Database Connection:</h3>";
try {
    $koneksi = require __DIR__ . '/koneksi.php';
    echo "✅ Database connected successfully<br>";
} catch (Exception $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "<br>";
    exit;
}

echo "<h3>2. Users in Database:</h3>";
$result = $koneksi->query("SELECT * FROM users");
if ($result && $result->num_rows > 0) {
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>ID</th><th>Username</th><th>Password</th><th>Nama</th><th>Jabatan</th><th>Status</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['username'] . "</td>";
        echo "<td>" . $row['password'] . "</td>";
        echo "<td>" . $row['nama_lengkap'] . "</td>";
        echo "<td>" . $row['jabatan'] . "</td>";
        echo "<td>" . $row['status'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "❌ No users found<br>";
    exit;
}

echo "<h3>3. Test AuthModel:</h3>";
require_once __DIR__ . '/models/AuthModel.php';
$authModel = new AuthModel();

$testUser = $authModel->getUserByUsername('admin');
if ($testUser) {
    echo "✅ User found by username: " . $testUser['username'] . "<br>";
    echo "Password: " . $testUser['password'] . "<br>";
    echo "Status: " . $testUser['status'] . "<br>";
} else {
    echo "❌ User not found<br>";
}

echo "<h3>4. Test Login Function:</h3>";
$loginResult = $authModel->checkLogin('admin', 'admin');
if ($loginResult) {
    echo "✅ Login successful!<br>";
    echo "User ID: " . $loginResult['user_id'] . "<br>";
    echo "Username: " . $loginResult['username'] . "<br>";
    echo "Jabatan: " . $loginResult['jabatan'] . "<br>";
} else {
    echo "❌ Login failed<br>";
}

echo "<h3>5. Test Session:</h3>";
if (!empty($_SESSION)) {
    echo "Current session:<br>";
    foreach ($_SESSION as $key => $value) {
        echo "$key: $value<br>";
    }
} else {
    echo "No active session<br>";
}

echo "<h3>6. Quick Login Test:</h3>";
echo '<form method="POST">';
echo 'Username: <input type="text" name="test_username" value="admin"><br><br>';
echo 'Password: <input type="text" name="test_password" value="admin"><br><br>';
echo '<input type="submit" name="test_login" value="Test Login">';
echo '</form>';

if (isset($_POST['test_login'])) {
    $testUsername = $_POST['test_username'];
    $testPassword = $_POST['test_password'];
    
    $result = $authModel->checkLogin($testUsername, $testPassword);
    
    if ($result) {
        echo "<div style='color: green; margin-top: 10px;'>✅ Login berhasil! Redirect ke dashboard...</div>";
        $_SESSION['user_id'] = $result['user_id'];
        $_SESSION['username'] = $result['username'];
        $_SESSION['nama_lengkap'] = $result['nama_lengkap'];
        $_SESSION['jabatan'] = $result['jabatan'];
        
        echo "<script>setTimeout(function(){ window.location.href = 'index.php?controller=Dashboard&action=admin'; }, 2000);</script>";
    } else {
        echo "<div style='color: red; margin-top: 10px;'>❌ Login gagal!</div>";
    }
}
?>