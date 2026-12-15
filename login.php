<?php
require_once __DIR__ . "/config.php";

include "php/db_connect.php";
require_once __DIR__ . "/php/throttle.php";

// Already logged in?
if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit;
}

$message = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    csrf_verify();

    if (login_blocked($conn, 'admin')) {
        $message = "Too many failed attempts. Please wait " . LOGIN_WINDOW_MIN . " minutes.";
    } elseif ($email == "" || $password == "") {
        $message = "Please enter email and password!";
    } else {

        // Find admin by email
        $stmt = mysqli_prepare(
            $conn,
            "SELECT id, name, email, password
             FROM admins
             WHERE email = ?"
        );

        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $admin = mysqli_fetch_assoc($result);

        if ($admin && password_verify($password, $admin['password'])) {

            // Create secure session
            session_regenerate_id(true);

            login_succeeded($conn, 'admin');
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            $_SESSION['admin_email'] = $admin['email'];

            header("Location: dashboard.php");
            exit;

        } else {
            login_failed($conn, 'admin');
            $message = "Invalid email or password!";
        }

        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Smart City | Admin Login</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  *{margin:0;padding:0;box-sizing:border-box}
  :root{
    --primary:#1e6fd9;
    --primary-dark:#0f3d7a;
    --accent:#22d3ee;
    --text:#1e293b;
    --muted:#64748b;
    --border:#e2e8f0;
  }
  body{
    font-family:'Poppins',Arial,sans-serif;
    min-height:100vh;
    display:flex;align-items:center;justify-content:center;
    background:linear-gradient(135deg,#0b2a5b 0%,#1e5fa8 50%,#22a6d6 100%);
    overflow:hidden;position:relative;padding:20px;
  }
  .blob{position:absolute;border-radius:50%;filter:blur(70px);opacity:.45;animation:float 12s ease-in-out infinite}
  .b1{width:380px;height:380px;background:#22d3ee;top:-100px;left:-80px}
  .b2{width:320px;height:320px;background:#6366f1;bottom:-90px;right:-60px;animation-delay:-4s}
  .b3{width:220px;height:220px;background:#38bdf8;top:40%;left:55%;animation-delay:-8s}
  @keyframes float{0%,100%{transform:translate(0,0)}50%{transform:translate(30px,-40px)}}

  .skyline{position:absolute;bottom:0;left:0;width:100%;height:180px;opacity:.18;pointer-events:none}

  .container{
    position:relative;z-index:2;
    display:flex;width:100%;max-width:960px;min-height:560px;
    background:rgba(255,255,255,.08);
    border:1px solid rgba(255,255,255,.18);
    border-radius:24px;overflow:hidden;
    backdrop-filter:blur(18px);
    box-shadow:0 30px 80px rgba(0,0,0,.35);
    animation:rise .8s ease;
  }
  @keyframes rise{from{opacity:0;transform:translateY(30px)}to{opacity:1;transform:none}}

  .info{flex:1;padding:50px 44px;color:#fff;display:flex;flex-direction:column;justify-content:center}
  .brand{display:flex;align-items:center;gap:12px;margin-bottom:28px}
  .brand-icon{
    width:52px;height:52px;border-radius:14px;
    background:linear-gradient(135deg,var(--accent),var(--primary));
    display:grid;place-items:center;box-shadow:0 8px 20px rgba(34,211,238,.4)
  }
  .brand-icon svg{width:28px;height:28px;fill:#fff}
  .brand h1{font-size:26px;font-weight:700}
  .info h2{font-size:30px;line-height:1.3;font-weight:600;margin-bottom:14px}
  .info h2 span{color:var(--accent)}
  .info p{color:rgba(255,255,255,.8);font-size:14.5px;line-height:1.7;margin-bottom:30px}
  .features{list-style:none;display:grid;gap:14px}
  .features li{display:flex;align-items:center;gap:12px;font-size:14px;color:rgba(255,255,255,.92)}
  .features .dot{width:34px;height:34px;border-radius:10px;flex-shrink:0;background:rgba(255,255,255,.14);display:grid;place-items:center}
  .features svg{width:17px;height:17px;stroke:#fff;fill:none;stroke-width:2}

  .form-side{flex:1;background:#fff;padding:50px 44px;display:flex;flex-direction:column;justify-content:center}
  .form-side h3{font-size:25px;color:var(--text);font-weight:600}
  .form-side .sub{color:var(--muted);font-size:14px;margin:6px 0 26px}

  .message{
    display:flex;align-items:center;gap:10px;
    background:#fef2f2;color:#b91c1c;border:1px solid #fecaca;
    padding:12px 14px;border-radius:12px;margin-bottom:20px;font-size:14px;
    animation:shake .4s ease;
  }
  .message svg{width:18px;height:18px;stroke:#b91c1c;fill:none;stroke-width:2;flex-shrink:0}
  @keyframes shake{0%,100%{transform:translateX(0)}25%{transform:translateX(-6px)}75%{transform:translateX(6px)}}

  .field{margin-bottom:20px}
  .field label{display:block;font-size:13.5px;font-weight:500;color:var(--text);margin-bottom:8px}
  .input-wrap{position:relative}
  .input-wrap svg.ic{
    position:absolute;left:15px;top:50%;transform:translateY(-50%);
    width:18px;height:18px;stroke:#94a3b8;fill:none;stroke-width:2;transition:.3s
  }
  .input-wrap input{
    width:100%;padding:14px 46px;
    border:1.5px solid var(--border);border-radius:12px;
    font-family:inherit;font-size:14.5px;color:var(--text);
    background:#f8fafc;outline:none;transition:.3s
  }
  .input-wrap input:focus{border-color:var(--primary);background:#fff;box-shadow:0 0 0 4px rgba(30,111,217,.12)}
  .input-wrap:focus-within svg.ic{stroke:var(--primary)}
  .toggle{position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;padding:6px;display:grid;place-items:center}
  .toggle svg{width:19px;height:19px;stroke:#94a3b8;fill:none;stroke-width:2}
  .toggle:hover svg{stroke:var(--primary)}

  .btn{
    width:100%;padding:15px;margin-top:6px;border:none;border-radius:12px;cursor:pointer;
    font-family:inherit;font-size:15.5px;font-weight:600;color:#fff;
    background:linear-gradient(135deg,var(--primary),var(--primary-dark));
    box-shadow:0 10px 24px rgba(30,111,217,.35);
    display:flex;align-items:center;justify-content:center;gap:10px;transition:.3s
  }
  .btn:hover{transform:translateY(-2px);box-shadow:0 14px 30px rgba(30,111,217,.45)}
  .btn svg{width:18px;height:18px;stroke:#fff;fill:none;stroke-width:2.2;transition:.3s}
  .btn:hover svg{transform:translateX(4px)}

  .register{text-align:center;margin-top:26px;font-size:14px;color:var(--muted)}
  .register a{color:var(--primary);font-weight:600;text-decoration:none}
  .register a:hover{text-decoration:underline}

  .secure{display:flex;align-items:center;justify-content:center;gap:6px;margin-top:18px;font-size:12px;color:#94a3b8}
  .secure svg{width:14px;height:14px;stroke:#94a3b8;fill:none;stroke-width:2}

  @media (max-width:820px){
    body{overflow:auto}
    .container{flex-direction:column;max-width:440px}
    .info{padding:34px 28px 26px;text-align:center;align-items:center}
    .info h2{font-size:22px}
    .info p,.features{display:none}
    .brand{margin-bottom:12px}
    .form-side{padding:34px 28px}
  }
</style>
</head>
<body>

<div class="blob b1"></div>
<div class="blob b2"></div>
<div class="blob b3"></div>

<svg class="skyline" viewBox="0 0 1440 180" preserveAspectRatio="none" fill="#fff">
  <path d="M0 180V120h40V80h30v40h20V60h50v60h30V90h40V40h25v80h35V70h45v50h20V100h30V30h50v90h30V80h40v40h25V60h55v60h30V95h35V50h40v70h30V85h50v35h20V20h45v100h35V75h40v45h25V65h50v55h30V100h40V45h35v75h30V90h45v30h25V55h50v65h30V80h40v40h20V35h45v85h35V95h40v25h30V70h45v50h25V100h40v80z"/>
</svg>

<div class="container">

  <!-- Left side -->
  <div class="info">
    <div class="brand">
      <div class="brand-icon">
        <svg viewBox="0 0 24 24"><path d="M3 21V10l5-3v3l5-3v3h2V3h6v18H3zm4-2h2v-2H7v2zm0-4h2v-2H7v2zm4 4h2v-2h-2v2zm0-4h2v-2h-2v2zm6 4h2v-2h-2v2zm0-4h2v-2h-2v2zm0-4h2V9h-2v2zm0-4h2V5h-2v2z"/></svg>
      </div>
      <h1>Smart City</h1>
    </div>
    <h2>Manage your city <span>smarter</span>, faster &amp; better.</h2>
    <p>Monitor services, track complaints and control city operations — all from one powerful dashboard.</p>
    <ul class="features">
      <li><span class="dot"><svg viewBox="0 0 24 24"><path d="M3 3v18h18M7 15l4-4 3 3 5-6"/></svg></span>Real-time city analytics</li>
      <li><span class="dot"><svg viewBox="0 0 24 24"><path d="M12 2l8 4v6c0 5-3.5 9-8 10-4.5-1-8-5-8-10V6l8-4z"/></svg></span>Secure administrator access</li>
      <li><span class="dot"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg></span>24/7 service monitoring</li>
    </ul>
  </div>

  <!-- Right side: login form -->
  <div class="form-side">
    <h3>Welcome Back 👋</h3>
    <p class="sub">Administrator Login — please sign in to continue</p>

    <?php if ($message != "") { ?>
      <div class="message">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
        <?php echo htmlspecialchars($message); ?>
      </div>
    <?php } ?>

    <form method="POST">
      <?php echo csrf_field(); ?>

      <div class="field">
        <label for="email">Email Address</label>
        <div class="input-wrap">
          <input
            type="email"
            id="email"
            name="email"
            placeholder="Enter your email"
            value="<?php echo htmlspecialchars($email); ?>"
            required
          >
          <svg class="ic" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>
        </div>
      </div>

      <div class="field">
        <label for="password">Password</label>
        <div class="input-wrap">
          <input
            type="password"
            id="password"
            name="password"
            placeholder="Enter your password"
            required
          >
          <svg class="ic" viewBox="0 0 24 24"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 018 0v4"/></svg>
          <button type="button" class="toggle" onclick="togglePass()" aria-label="Show password">
            <svg id="eye" viewBox="0 0 24 24"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>
          </button>
        </div>
      </div>

      <button type="submit" class="btn">
        Login to Dashboard
        <svg viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
      </button>

    </form>

    <p class="secure"><svg viewBox="0 0 24 24"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 018 0v4"/></svg>Secured administrator area</p>
  </div>

</div>

<script>
  // Show / hide password
  function togglePass(){
    const p = document.getElementById('password');
    const eye = document.getElementById('eye');
    if (p.type === 'password') {
      p.type = 'text';
      eye.innerHTML = '<path d="M17.9 17.9A10 10 0 0112 19c-7 0-11-7-11-7a18 18 0 015.1-5.9M9.9 5.2A9 9 0 0112 5c7 0 11 7 11 7a18 18 0 01-2.2 3.2M1 1l22 22"/>';
    } else {
      p.type = 'password';
      eye.innerHTML = '<path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/>';
    }
  }
</script>

</body>
</html>