<?php
require_once __DIR__ . "/config.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

include "php/dashboard_data.php";

// Display helpers (design only)
$admin_name = $_SESSION['admin_name'] ?? 'Admin';
$admin_initial = strtoupper(substr($admin_name, 0, 1));

$stats = [
    ['Total Wards',          $total_wards,       '🏘️', 'c-blue'],
    ['Total Citizens',       $total_citizens,    '👥', 'c-sky'],
    ['Traffic Reports',      $total_traffic,     '🚦', 'c-teal'],
    ['Electricity Records',  $total_electricity, '💡', 'c-orange'],
    ['Water Supply Records', $total_water,       '💧', 'c-indigo'],
    ['Waste Records',        $total_waste,       '♻️', 'c-green'],
    ['Total Complaints',     $total_complaints,  '📢', 'c-red'],
    ['Total Employees',      $total_employees,   '👨‍💼', 'c-purple'],
    ['Payment Records',      $total_payments,    '💳', 'c-cyan'],
    ['Total Services',       $total_services,    '🛠️', 'c-gray'],
];

$modules = [
    ['pages/wards.php',       '🏘️', 'Ward Management',         'Manage city wards and population', 'c-blue'],
    ['pages/citizens.php',    '👥', 'Citizen Management',      'Manage citizen information',       'c-sky'],
    ['pages/traffic.php',     '🚦', 'Traffic Management',      'Manage traffic reports',           'c-teal'],
    ['pages/electricity.php', '💡', 'Electricity Management',  'Manage electricity supply',        'c-orange'],
    ['pages/water.php',       '💧', 'Water Supply Management', 'Manage water supply records',      'c-indigo'],
    ['pages/waste.php',       '♻️', 'Waste Management',        'Manage waste collection records',  'c-green'],
    ['pages/complaints.php',  '📢', 'Complaints Management',   'Manage citizen complaints',        'c-red'],
    ['pages/employees.php',   '👨‍💼', 'Employee Management',     'Manage city employees',            'c-purple'],
    ['pages/payments.php',    '💳', 'Payment Management',      'Manage citizen payments',          'c-cyan'],
    ['pages/services.php',    '🛠️', 'Services Management',     'Manage city services',             'c-gray'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Smart City Admin Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<style>
*{margin:0;padding:0;box-sizing:border-box}

:root{
    --primary:#1e6fd9;
    --primary-dark:#0f3d7a;
    --accent:#22d3ee;
    --bg:#f1f5fb;
    --card:#ffffff;
    --text:#1e293b;
    --muted:#64748b;
    --border:#e5eaf2;
    --sidebar-w:260px;
}

body{
    font-family:'Poppins','Segoe UI',Arial,sans-serif;
    background:var(--bg);
    color:var(--text);
}

/* ========== SIDEBAR ========== */
.sidebar{
    position:fixed;top:0;left:0;
    width:var(--sidebar-w);height:100vh;
    background:linear-gradient(180deg,#0b2a5b 0%,#123f7d 100%);
    color:#fff;padding:24px 16px;
    overflow-y:auto;z-index:100;
    transition:transform .3s ease;
}
.sidebar::-webkit-scrollbar{width:5px}
.sidebar::-webkit-scrollbar-thumb{background:#ffffff30;border-radius:10px}

.logo{
    display:flex;align-items:center;gap:12px;
    padding:4px 8px 24px;
    border-bottom:1px solid #ffffff1f;
}
.logo-icon{
    width:44px;height:44px;border-radius:12px;
    background:linear-gradient(135deg,var(--accent),var(--primary));
    display:grid;place-items:center;font-size:22px;
    box-shadow:0 6px 16px rgba(34,211,238,.35);
}
.logo b{display:block;font-size:18px;font-weight:700}
.logo span{font-size:11.5px;color:#93c5fd}

.menu-title{
    color:#7fa8d9;font-size:10.5px;font-weight:600;
    letter-spacing:1.4px;padding:22px 12px 10px;
}

.sidebar a{
    display:flex;align-items:center;gap:12px;
    color:#d6e4f7;text-decoration:none;
    padding:11px 12px;margin:3px 0;
    border-radius:10px;font-size:13.5px;
    transition:.25s;position:relative;
}
.sidebar a .icon{
    width:32px;height:32px;border-radius:8px;
    background:#ffffff12;display:grid;place-items:center;font-size:16px;
}
.sidebar a:hover{background:#ffffff14;color:#fff;transform:translateX(3px)}
.sidebar a.active{
    background:linear-gradient(135deg,#2f80ed,#1e6fd9);
    color:#fff;font-weight:500;
    box-shadow:0 6px 16px rgba(30,111,217,.45);
}
.sidebar a.active .icon{background:#ffffff26}

/* ========== MAIN ========== */
.main{margin-left:var(--sidebar-w);min-height:100vh;display:flex;flex-direction:column}

.topbar{
    position:sticky;top:0;z-index:50;
    background:rgba(255,255,255,.85);
    backdrop-filter:blur(12px);
    padding:16px 30px;
    display:flex;justify-content:space-between;align-items:center;gap:16px;
    border-bottom:1px solid var(--border);
}
.topbar-left{display:flex;align-items:center;gap:14px}
.menu-btn{
    display:none;background:#eef4ff;border:none;
    width:40px;height:40px;border-radius:10px;
    font-size:20px;cursor:pointer;color:var(--primary-dark);
}
.topbar h2{font-size:21px;color:var(--primary-dark);font-weight:600}
.topbar .date{font-size:12.5px;color:var(--muted)}

.topbar-right{display:flex;align-items:center;gap:12px}
.admin{
    display:flex;align-items:center;gap:10px;
    background:#f1f6ff;padding:6px 16px 6px 6px;border-radius:30px;
}
.avatar{
    width:34px;height:34px;border-radius:50%;
    background:linear-gradient(135deg,var(--primary),var(--accent));
    color:#fff;display:grid;place-items:center;font-weight:600;font-size:14px;
}
.admin span{font-size:13.5px;font-weight:500;color:var(--primary-dark)}
.logout-btn{
    display:flex;align-items:center;gap:6px;
    background:#fff;color:#dc2626;border:1.5px solid #fecaca;
    padding:9px 16px;border-radius:10px;
    text-decoration:none;font-size:13.5px;font-weight:600;transition:.25s;
}
.logout-btn:hover{background:#dc2626;color:#fff;border-color:#dc2626}

.container{width:100%;max-width:1400px;margin:0 auto;padding:28px 30px;flex:1}

/* ========== WELCOME BANNER ========== */
.welcome{
    position:relative;overflow:hidden;
    background:linear-gradient(120deg,#0f3d7a 0%,#1e6fd9 60%,#22a6d6 100%);
    color:#fff;border-radius:20px;padding:30px 34px;margin-bottom:30px;
    box-shadow:0 14px 34px rgba(30,111,217,.28);
}
.welcome::before,.welcome::after{
    content:"";position:absolute;border-radius:50%;background:#ffffff14;
}
.welcome::before{width:260px;height:260px;right:-60px;top:-90px}
.welcome::after{width:160px;height:160px;right:160px;bottom:-90px}
.welcome h1{font-size:25px;font-weight:600;margin-bottom:6px;position:relative}
.welcome p{color:#dbeafe;font-size:14px;position:relative;max-width:560px}
.welcome .big-icon{
    position:absolute;right:40px;top:50%;transform:translateY(-50%);
    font-size:70px;opacity:.9;
}

.section-title{
    display:flex;align-items:center;gap:10px;
    color:var(--primary-dark);font-size:19px;font-weight:600;
    margin:6px 0 18px;
}
.section-title::before{
    content:"";width:5px;height:22px;border-radius:5px;
    background:linear-gradient(180deg,var(--accent),var(--primary));
}

/* ========== COLOR THEMES ========== */
.c-blue  {--c:#1976d2;--c-soft:#e3f0fd}
.c-sky   {--c:#0ea5e9;--c-soft:#e0f4fd}
.c-teal  {--c:#14b8a6;--c-soft:#dcf7f3}
.c-orange{--c:#f59e0b;--c-soft:#fef3dc}
.c-indigo{--c:#6366f1;--c-soft:#e8e9fe}
.c-green {--c:#22c55e;--c-soft:#dcfce7}
.c-red   {--c:#ef4444;--c-soft:#fee4e4}
.c-purple{--c:#a855f7;--c-soft:#f3e8ff}
.c-cyan  {--c:#06b6d4;--c-soft:#dcf6fb}
.c-gray  {--c:#64748b;--c-soft:#eef1f5}

/* ========== STAT CARDS ========== */
.cards{
    display:grid;
    grid-template-columns:repeat(5,minmax(0,1fr));
    gap:18px;margin-bottom:32px;
}
.card{
    background:var(--card);border-radius:16px;padding:20px;
    border:1px solid var(--border);
    position:relative;overflow:hidden;transition:.25s;
}
.card::after{
    content:"";position:absolute;left:0;right:0;bottom:0;height:4px;
    background:var(--c);
}
.card:hover{transform:translateY(-5px);box-shadow:0 14px 28px #1e406e18}
.card-top{display:flex;justify-content:space-between;align-items:flex-start;gap:10px}
.card h3{color:var(--muted);font-size:13px;font-weight:500;line-height:1.4}
.card-icon{
    width:42px;height:42px;min-width:42px;border-radius:12px;
    background:var(--c-soft);display:grid;place-items:center;font-size:20px;
}
.number{color:var(--text);font-size:30px;font-weight:700;margin-top:12px}

/* ========== ANALYTICS ========== */
.analytics-grid{
    display:grid;grid-template-columns:2fr 1fr;gap:20px;margin-bottom:32px;
}
.analytics-card{
    background:var(--card);border:1px solid var(--border);
    border-radius:18px;padding:22px 24px;min-width:0;
}
.analytics-card h3{font-size:15px;font-weight:600;color:var(--text);margin-bottom:4px}
.analytics-card small{color:var(--muted);font-size:12px}
.chart-container{position:relative;width:100%;height:300px;margin-top:16px}

.ward-table{width:100%;border-collapse:collapse;margin-top:14px;font-size:13.5px}
.ward-table th{text-align:left;color:var(--muted);font-weight:500;padding:8px 6px;border-bottom:1px solid var(--border)}
.ward-table td{padding:10px 6px;border-bottom:1px solid var(--border);color:var(--text)}
.ward-table td:last-child,.ward-table th:last-child{text-align:right}



/* ========== MODULES ========== */
.modules{
    display:grid;grid-template-columns:repeat(3,minmax(0,1fr));
    gap:16px;margin-bottom:32px;
}
.module{
    display:flex;align-items:center;gap:15px;
    background:var(--card);border:1px solid var(--border);
    padding:18px;border-radius:16px;
    text-decoration:none;color:var(--text);transition:.25s;
}
.module:hover{
    border-color:var(--c);transform:translateY(-4px);
    box-shadow:0 12px 26px #1e406e14;
}
.module-icon{
    width:50px;height:50px;min-width:50px;border-radius:14px;
    background:var(--c-soft);display:grid;place-items:center;font-size:24px;
    transition:.25s;
}
.module:hover .module-icon{transform:scale(1.08) rotate(-4deg)}
.module-text{flex:1;min-width:0}
.module h3{font-size:14.5px;font-weight:600;margin-bottom:3px}
.module p{font-size:12.5px;color:var(--muted);line-height:1.4}
.arrow{color:#cbd5e1;font-size:20px;transition:.25s}
.module:hover .arrow{color:var(--c);transform:translateX(4px)}

/* ========== SUMMARY ========== */
.summary{display:grid;grid-template-columns:1fr 1fr;gap:20px}
.summary-card{
    border-radius:18px;padding:24px 26px;color:#fff;
    display:flex;align-items:center;gap:18px;
    position:relative;overflow:hidden;
}
.summary-card::after{
    content:"";position:absolute;width:150px;height:150px;border-radius:50%;
    background:#ffffff1a;right:-40px;top:-50px;
}
.summary-card.money{background:linear-gradient(135deg,#059669,#10b981)}
.summary-card.pending{background:linear-gradient(135deg,#dc2626,#f97316)}
.summary-icon{
    width:56px;height:56px;min-width:56px;border-radius:16px;
    background:#ffffff26;display:grid;place-items:center;font-size:26px;
}
.summary-card p{font-size:13px;opacity:.9}
.summary-card h2{font-size:26px;font-weight:700;margin-top:2px}

.footer{
    text-align:center;padding:20px;color:var(--muted);font-size:12.5px;
    border-top:1px solid var(--border);background:#fff;
}

/* Overlay for mobile menu */
.overlay{
    display:none;position:fixed;inset:0;background:#0f172a80;z-index:90;
}

/* ========== RESPONSIVE ========== */
@media (max-width:1250px){
    .cards{grid-template-columns:repeat(3,minmax(0,1fr))}
}
@media (max-width:1000px){
    .analytics-grid{grid-template-columns:1fr}
    .modules{grid-template-columns:repeat(2,minmax(0,1fr))}
}
@media (max-width:850px){
    .sidebar{transform:translateX(-100%)}
    .sidebar.open{transform:translateX(0)}
    .overlay.show{display:block}
    .main{margin-left:0}
    .menu-btn{display:grid;place-items:center}
    .topbar{padding:12px 16px}
    .topbar .date{display:none}
    .container{padding:20px 16px}
    .cards{grid-template-columns:repeat(2,minmax(0,1fr))}
    .summary{grid-template-columns:1fr}
    .welcome .big-icon{display:none}
}
@media (max-width:560px){
    .modules{grid-template-columns:1fr}
    .admin span{display:none}
    .admin{padding:4px}
    .logout-btn .txt{display:none}
    .topbar h2{font-size:17px}
    .welcome{padding:24px}
    .welcome h1{font-size:20px}
}
</style>
</head>

<body>

<div class="overlay" id="overlay" onclick="toggleMenu()"></div>

<!-- ========== SIDEBAR ========== -->
<aside class="sidebar" id="sidebar">

    <div class="logo">
        <div class="logo-icon">🏙</div>
        <div>
            <b>Smart City</b>
            <span>Management System</span>
        </div>
    </div>

    <div class="menu-title">MAIN MENU</div>

    <a href="dashboard.php" class="active">
        <span class="icon">🏠</span> Dashboard
    </a>

    <div class="menu-title">MANAGEMENT</div>

    <a href="pages/wards.php"><span class="icon">🏘️</span> Ward Management</a>
    <a href="pages/citizens.php"><span class="icon">👥</span> Citizen Management</a>
    <a href="pages/traffic.php"><span class="icon">🚦</span> Traffic Management</a>
    <a href="pages/electricity.php"><span class="icon">💡</span> Electricity Management</a>
    <a href="pages/water.php"><span class="icon">💧</span> Water Supply</a>
    <a href="pages/waste.php"><span class="icon">♻️</span> Waste Management</a>
    <a href="pages/complaints.php"><span class="icon">📢</span> Complaints</a>
    <a href="pages/employees.php"><span class="icon">👨‍💼</span> Employees</a>
    <a href="pages/payments.php"><span class="icon">💳</span> Payments</a>
    <a href="pages/services.php"><span class="icon">🛠️</span> Services</a>

    <div class="menu-title">NEW FEATURES</div>
    <a href="add_on/index.php"><span class="icon">✨</span> Notifications, Reports &amp; More</a>
    <a href="register.php"><span class="icon">➕</span> Add New Admin</a>

</aside>

<!-- ========== MAIN AREA ========== -->
<main class="main">

    <!-- TOPBAR -->
    <div class="topbar">
        <div class="topbar-left">
            <button class="menu-btn" onclick="toggleMenu()" aria-label="Menu">☰</button>
            <div>
                <h2>Smart City Dashboard</h2>
                <div class="date" id="today"></div>
            </div>
        </div>

        <div class="topbar-right">
            <div class="admin">
                <div class="avatar"><?php echo htmlspecialchars($admin_initial); ?></div>
                <span><?php echo htmlspecialchars($admin_name); ?></span>
            </div>

            <a href="logout.php" class="logout-btn"
               onclick="return confirm('Are you sure you want to logout?')">
                ⎋ <span class="txt">Logout</span>
            </a>
        </div>
    </div>
    <!-- topbar ends here (this closing div was missing before) -->

    <div class="container">

        <!-- WELCOME -->
        <div class="welcome">
            <h1>Welcome back, <?php echo htmlspecialchars($admin_name); ?>! 👋</h1>
            <p>Here's what's happening in your city today. Monitor records, track complaints and manage all city services from one place.</p>
            <div class="big-icon">🏙️</div>
        </div>

        <!-- STAT CARDS -->
        <h2 class="section-title">Dashboard Overview</h2>

        <div class="cards">
            <?php foreach ($stats as $s) { ?>
                <div class="card <?php echo $s[3]; ?>">
                    <div class="card-top">
                        <h3><?php echo $s[0]; ?></h3>
                        <div class="card-icon"><?php echo $s[2]; ?></div>
                    </div>
                    <div class="number"><?php echo $s[1]; ?></div>
                </div>
            <?php } ?>
        </div>




        <!-- ANALYTICS -->
        <h2 class="section-title">Analytics &amp; Reports</h2>

        <div class="analytics-grid">
            <div class="analytics-card">
                <h3>Management Records Overview</h3>
                <small>Total records in each module</small>
                <div class="chart-container">
                    <canvas id="moduleBarChart"></canvas>
                </div>
            </div>

            <div class="analytics-card">
                <h3>Records Distribution</h3>
                <small>Share of records by module</small>
                <div class="chart-container">
                    <canvas id="moduleDoughnutChart"></canvas>
                </div>
            </div>
        </div>
        <!-- CITIZENS PER WARD -->
        <div class="analytics-grid ward-grid">
            <div class="analytics-card">
                <h3>Citizens by Ward</h3>
                <small>Number of registered citizens in each ward</small>
                <div class="chart-container">
                    <canvas id="wardChart"></canvas>
                </div>
            </div>

            <div class="analytics-card">
                <h3>Ward Summary</h3>
                <small>Ward-wise citizen count</small>
                <table class="ward-table">
                    <thead><tr><th>Ward</th><th>Citizens</th></tr></thead>
                    <tbody>
                    <?php foreach ($wardLabels as $i => $label) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($label); ?></td>
                            <td><strong><?php echo $wardCounts[$i]; ?></strong></td>
                        </tr>
                    <?php } ?>
                    <?php if (!$wardLabels) { ?>
                        <tr><td colspan="2">No wards found.</td></tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>



        <!-- MODULES -->
        <h2 class="section-title">Management Modules</h2>

        <div class="modules">
            <?php foreach ($modules as $m) { ?>
                <a href="<?php echo $m[0]; ?>" class="module <?php echo $m[4]; ?>">
                    <div class="module-icon"><?php echo $m[1]; ?></div>
                    <div class="module-text">
                        <h3><?php echo $m[2]; ?></h3>
                        <p><?php echo $m[3]; ?></p>
                    </div>
                    <span class="arrow">›</span>
                </a>
            <?php } ?>
        </div>

        <!-- SUMMARY -->
        <h2 class="section-title">Financial &amp; Complaint Summary</h2>

        <div class="summary">
            <div class="summary-card money">
                <div class="summary-icon">💰</div>
                <div>
                    <p>Total Payment Collection</p>
                    <h2>৳ <?php echo number_format((float)$total_collection, 2); ?></h2>
                </div>
            </div>

            <div class="summary-card pending">
                <div class="summary-icon">⏳</div>
                <div>
                    <p>Pending Complaints</p>
                    <h2><?php echo $pending_complaints; ?></h2>
                </div>
            </div>
        </div>

    </div>

    <footer class="footer">
        © <?php echo date('Y'); ?> Smart City Management System | DBMS Project
    </footer>

</main>

<script>
// Today's date in topbar
document.getElementById('today').textContent =
    new Date().toLocaleDateString('en-GB', {
        weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
    });

// Mobile menu open / close
function toggleMenu() {
    document.getElementById('sidebar').classList.toggle('open');
    document.getElementById('overlay').classList.toggle('show');
}

// Chart data from PHP
const chartLabels = <?php echo json_encode(
    $chartLabels,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
); ?>;

const chartValues = <?php echo json_encode(
    $chartValues,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
); ?>;

const chartColors = [
    '#1976d2', '#0ea5e9', '#14b8a6', '#f59e0b', '#6366f1',
    '#22c55e', '#ef4444', '#a855f7', '#06b6d4', '#64748b'
];

Chart.defaults.font.family = "'Poppins', 'Segoe UI', Arial, sans-serif";
Chart.defaults.color = '#64748b';

// Bar Chart
new Chart(document.getElementById('moduleBarChart'), {
    type: 'bar',
    data: {
        labels: chartLabels,
        datasets: [{
            label: 'Total Records',
            data: chartValues,
            backgroundColor: chartColors,
            borderRadius: 8,
            maxBarThickness: 38
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: { backgroundColor: '#0f3d7a', padding: 10, cornerRadius: 8 }
        },
        scales: {
            x: { grid: { display: false } },
            y: {
                beginAtZero: true,
                ticks: { precision: 0 },
                grid: { color: '#eef2f7' },
                border: { display: false }
            }
        }
    }
});

// Doughnut Chart
new Chart(document.getElementById('moduleDoughnutChart'), {
    type: 'doughnut',
    data: {
        labels: chartLabels,
        datasets: [{
            data: chartValues,
            backgroundColor: chartColors,
            borderWidth: 3,
            borderColor: '#ffffff',
            hoverOffset: 8
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '65%',
        plugins: {
            legend: {
                position: 'bottom',
                labels: { usePointStyle: true, pointStyle: 'circle', boxWidth: 8, padding: 12, font: { size: 11 } }
            },
            tooltip: { backgroundColor: '#0f3d7a', padding: 10, cornerRadius: 8 }
        }
    }
});

// Citizens per ward chart
const wardLabels = <?php echo json_encode($wardLabels, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
const wardCounts = <?php echo json_encode($wardCounts, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;

new Chart(document.getElementById('wardChart'), {
    type: 'bar',
    data: {
        labels: wardLabels,
        datasets: [{
            label: 'Citizens',
            data: wardCounts,
            backgroundColor: '#1976d2',
            borderRadius: 8,
            maxBarThickness: 46
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: { backgroundColor: '#0f3d7a', padding: 10, cornerRadius: 8 }
        },
        scales: {
            x: { grid: { display: false } },
            y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#eef2f7' }, border: { display: false } }
        }
    }
});



</script>

</body>
</html>