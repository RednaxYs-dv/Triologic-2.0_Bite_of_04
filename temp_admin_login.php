<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include database connection
require_once 'db_connection.php';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    try {
        // Prepare SQL query to fetch admin user
        $tsql = "SELECT * FROM admins WHERE username = ?";
        $params = [ $username ];
        $stmt = sqlsrv_query($conn, $tsql, $params);
        
        if ($stmt === false) {
            $errors = sqlsrv_errors();
            error_log("SQL Server Error: " . print_r($errors, true));
            throw new Exception('Database error occurred during login');
        }
        
        $admin = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
        
        if ($admin) {
            // Verify password
            if (password_verify($password, $admin['password'])) {
                // Password is correct, set session variables
                $_SESSION['user_id'] = $admin['id'];
                $_SESSION['username'] = $admin['username'];
                $_SESSION['role'] = 'admin';
                $_SESSION['admin_logged_in'] = true;
                
                // Set a secure session cookie
                $sessionParams = session_get_cookie_params();
                setcookie(
                    session_name(),
                    session_id(),
                    [
                        'expires' => time() + 3600, // 1 hour
                        'path' => '/',
                        'domain' => $sessionParams['domain'],
                        'secure' => true,  // Only send over HTTPS
                        'httponly' => true, // Prevent JavaScript access
                        'samesite' => 'Strict' // Prevent CSRF
                    ]
                );
                
                // Redirect to admin dashboard
                header('Location: admin-dashboard.html');
                exit();
            } else {
                $error = 'Invalid username or password';
            }
        } else {
            $error = 'Invalid username or password';
        }
        
        // Free the statement resource
        sqlsrv_free_stmt($stmt);
        
    } catch (Exception $e) {
        error_log("Login Error: " . $e->getMessage());
        $error = 'An error occurred during login. Please try again.';
    }
}

// Handle logout
if (isset($_GET['logout'])) {
    // Unset all session variables
    $_SESSION = [];
    
    // Delete the session cookie
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly']
            ]
        );
    }
    
    // Destroy the session
    session_destroy();
    
    // Redirect to login page
    header('Location: temp_admin_login.php');
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login - TRIOLOGIC</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .login-container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background: #45a049;
        }
        .error {
            color: red;
            margin-bottom: 15px;
            text-align: center;
            padding: 10px;
            background: #ffebee;
            border-radius: 4px;
            border-left: 4px solid #f44336;
        }
        .session-info {
            margin-top: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 4px;
            font-size: 14px;
            border-left: 4px solid #4CAF50;
        }
        .session-info h3 {
            margin-top: 0;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h1>Admin Login</h1>
        
        <?php if (isset($error)): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required autofocus>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit">Login</button>
        </form>
        
        <div class="session-info">
            <h3>Debug Information</h3>
            <p><strong>Session Status:</strong> <?php echo session_status() === PHP_SESSION_ACTIVE ? 'Active' : 'Inactive'; ?></p>
            <p><a href="check_session.php" target="_blank">View Session Details</a></p>
            <?php if (isset($_SESSION['user_id'])): ?>
                <p><a href="?logout=1">Logout</a></p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
