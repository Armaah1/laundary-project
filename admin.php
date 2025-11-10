<?php
session_start();
require_once 'config.php';

// Simple authentication (you should implement proper authentication)
$admin_username = 'admin';
$admin_password = 'admin123';

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    // Check login credentials
    if (isset($_POST['username']) && isset($_POST['password'])) {
        if ($_POST['username'] === $admin_username && $_POST['password'] === $admin_password) {
            $_SESSION['admin_logged_in'] = true;
        } else {
            $error = 'Invalid credentials';
        }
    }
    
    // Show login form if not logged in
    if (!isset($_SESSION['admin_logged_in'])) {
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Admin Login - FreshFold Laundry</title>
            <style>
                body { font-family: Arial, sans-serif; background: #f8f9fa; margin: 0; padding: 20px; }
                .login-container { max-width: 400px; margin: 100px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
                .login-container h1 { text-align: center; color: #0c7b93; margin-bottom: 30px; }
                .form-group { margin-bottom: 20px; }
                .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
                .form-group input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
                .submit-btn { width: 100%; padding: 12px; background: #0c7b93; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
                .submit-btn:hover { background: #095b6d; }
                .error { color: #dc3545; margin-bottom: 20px; }
            </style>
        </head>
        <body>
            <div class="login-container">
                <h1>Admin Login</h1>
                <?php if (isset($error)): ?>
                    <div class="error"><?php echo $error; ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    <button type="submit" class="submit-btn">Login</button>
                </form>
            </div>
        </body>
        </html>
        <?php
        exit;
    }
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}

// Get database connection
$pdo = getDBConnection();
if (!$pdo) {
    die('Database connection failed');
}

// Handle status updates
if (isset($_POST['update_status'])) {
    $id = (int)$_POST['id'];
    $status = $_POST['status'];
    
    $stmt = $pdo->prepare("UPDATE contacts SET status = ? WHERE id = ?");
    $stmt->execute([$status, $id]);
    
    header('Location: admin.php');
    exit;
}

// Get all contacts
$stmt = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC");
$contacts = $stmt->fetchAll();

// Get statistics
$totalContacts = $pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn();
$newContacts = $pdo->query("SELECT COUNT(*) FROM contacts WHERE status = 'new'")->fetchColumn();
$readContacts = $pdo->query("SELECT COUNT(*) FROM contacts WHERE status = 'read'")->fetchColumn();
$repliedContacts = $pdo->query("SELECT COUNT(*) FROM contacts WHERE status = 'replied'")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - FreshFold Laundry</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f8f9fa; }
        .header { background: #0c7b93; color: white; padding: 20px; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { margin: 0; }
        .logout-btn { background: rgba(255,255,255,0.2); color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; }
        .logout-btn:hover { background: rgba(255,255,255,0.3); }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center; }
        .stat-number { font-size: 2rem; font-weight: bold; color: #0c7b93; }
        .stat-label { color: #666; margin-top: 5px; }
        .contacts-table { background: white; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow: hidden; }
        .contacts-table table { width: 100%; border-collapse: collapse; }
        .contacts-table th, .contacts-table td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        .contacts-table th { background: #f8f9fa; font-weight: bold; }
        .status-new { background: #fff3cd; color: #856404; padding: 5px 10px; border-radius: 15px; font-size: 0.875rem; }
        .status-read { background: #d1ecf1; color: #0c5460; padding: 5px 10px; border-radius: 15px; font-size: 0.875rem; }
        .status-replied { background: #d4edda; color: #155724; padding: 5px 10px; border-radius: 15px; font-size: 0.875rem; }
        .action-btn { padding: 5px 10px; border: none; border-radius: 3px; cursor: pointer; margin: 2px; }
        .btn-read { background: #007bff; color: white; }
        .btn-replied { background: #28a745; color: white; }
        .message-preview { max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        @media (max-width: 768px) {
            .stats { grid-template-columns: 1fr; }
            .contacts-table { overflow-x: auto; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>FreshFold Laundry - Admin Panel</h1>
        <a href="?logout=1" class="logout-btn">Logout</a>
    </div>
    
    <div class="container">
        <div class="stats">
            <div class="stat-card">
                <div class="stat-number"><?php echo $totalContacts; ?></div>
                <div class="stat-label">Total Messages</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $newContacts; ?></div>
                <div class="stat-label">New Messages</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $readContacts; ?></div>
                <div class="stat-label">Read Messages</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $repliedContacts; ?></div>
                <div class="stat-label">Replied Messages</div>
            </div>
        </div>
        
        <div class="contacts-table">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Service</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($contacts as $contact): ?>
                    <tr>
                        <td><?php echo date('M j, Y g:i A', strtotime($contact['created_at'])); ?></td>
                        <td><?php echo htmlspecialchars($contact['name']); ?></td>
                        <td><a href="mailto:<?php echo htmlspecialchars($contact['email']); ?>"><?php echo htmlspecialchars($contact['email']); ?></a></td>
                        <td><?php echo htmlspecialchars($contact['phone']); ?></td>
                        <td><?php echo htmlspecialchars($contact['service']); ?></td>
                        <td class="message-preview" title="<?php echo htmlspecialchars($contact['message']); ?>"><?php echo htmlspecialchars($contact['message']); ?></td>
                        <td>
                            <span class="status-<?php echo $contact['status']; ?>"><?php echo ucfirst($contact['status']); ?></span>
                        </td>
                        <td>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="id" value="<?php echo $contact['id']; ?>">
                                <input type="hidden" name="update_status" value="1">
                                <button type="submit" name="status" value="read" class="action-btn btn-read">Mark Read</button>
                                <button type="submit" name="status" value="replied" class="action-btn btn-replied">Mark Replied</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html> 