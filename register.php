<?php
// Add New Admin (শুধু logged-in admin পারবে)
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/php/db_connect.php';

$msg = '';
$ok = false;
$name = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = post_str('name');
    $email = post_str('email');
    $password = $_POST['password'] ?? '';
    $password = is_string($password) ? $password : '';

    if ($name === '' || mb_strlen($name) > 100) {
        $msg = 'Name দিন (সর্বোচ্চ ১০০ অক্ষর)।';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
        $msg = 'সঠিক Email দিন।';
    } elseif (strlen($password) < 8) {
        $msg = 'Password কমপক্ষে ৮ অক্ষরের হতে হবে।';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, "INSERT INTO admins (name, email, password) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'sss', $name, $email, $hash);
        if (mysqli_stmt_execute($stmt)) {
            $ok = true;
            $msg = 'নতুন Admin যোগ হয়েছে।';
            $name = $email = '';
        } else {
            $msg = db_error_message($conn, 'Admin যোগ করা যায়নি।');
        }
        mysqli_stmt_close($stmt);
    }
}
$h = fn($s) => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Smart City | Add New Admin</title>
<style>
  body{font-family:system-ui,Segoe UI,Arial,sans-serif;background:#eef2f7;margin:0;display:flex;min-height:100vh;align-items:center;justify-content:center}
  .card{background:#fff;padding:32px;border-radius:14px;box-shadow:0 8px 30px rgba(0,0,0,.08);width:100%;max-width:400px;margin:16px}
  h1{margin:0 0 18px;font-size:22px}
  label{display:block;margin:12px 0 4px;font-size:14px}
  input{width:100%;padding:10px;border:1px solid #cbd5e1;border-radius:8px;box-sizing:border-box;font-size:15px}
  button{margin-top:18px;width:100%;padding:11px;border:0;border-radius:8px;background:#2563eb;color:#fff;font-size:16px;cursor:pointer}
  .msg{padding:10px;border-radius:8px;margin-bottom:8px;background:#fee2e2;color:#991b1b}
  .msg.ok{background:#dcfce7;color:#166534}
  a{display:block;text-align:center;margin-top:14px;color:#2563eb;text-decoration:none}
</style>
</head>
<body>
<div class="card">
  <h1>➕ Add New Admin</h1>
  <?php if ($msg) { ?><div class="msg <?php echo $ok ? 'ok' : ''; ?>"><?php echo $h($msg); ?></div><?php } ?>
  <form method="POST">
    <?php echo csrf_field(); ?>
    <label>Name</label><input type="text" name="name" value="<?php echo $h($name); ?>" maxlength="100" required>
    <label>Email</label><input type="email" name="email" value="<?php echo $h($email); ?>" maxlength="100" required>
    <label>Password (min 8)</label><input type="password" name="password" minlength="8" required>
    <button type="submit">Create Admin</button>
  </form>
  <a href="dashboard.php">← Back to Dashboard</a>
</div>
</body>
</html>
