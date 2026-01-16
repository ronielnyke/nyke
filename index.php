<?php include 'logic.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>LAMBUNAO WEB DEVELOPER | Business Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --bg: #0d1117; --side: #161b22; --blue: #00d2ff; --green: #39ff14; --text: #c9d1d9; --border: #30363d; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--bg); color: var(--text); margin: 0; display: flex; height: 100vh; overflow: hidden; }
        
        .sidebar { width: 280px; background: var(--side); border-right: 1px solid var(--border); display: flex; flex-direction: column; }
        .logo-area { padding: 30px; text-align: center; }
        .logo-area img { width: 95px; border-radius: 50%; border: 2px solid var(--blue); animation: glow 2s infinite ease-in-out; }
        @keyframes glow { 0%, 100% { box-shadow: 0 0 5px var(--blue); } 50% { box-shadow: 0 0 20px var(--green); transform: scale(1.02); } }
        
        .nav-links { list-style: none; padding: 0; flex-grow: 1; }
        .nav-links li { padding: 15px 25px; cursor: pointer; transition: 0.3s; display: flex; align-items: center; gap: 12px; border-left: 4px solid transparent; }
        .nav-links li:hover, .nav-links li.active { background: #21262d; color: var(--blue); border-left-color: var(--green); }
        .sidebar-footer { padding: 20px; border-top: 1px solid var(--border); font-size: 13px; background: #0d1117; }
        
        .main { flex: 1; display: flex; flex-direction: column; }
        .content-area { flex: 1; padding: 30px; overflow-y: auto; }
        .module { display: none; }
        .module.active { display: block; animation: slideIn 0.4s ease; }
        @keyframes slideIn { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
        
        .card-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 20px; }
        .card { background: var(--side); padding: 25px; border-radius: 12px; border: 1px solid var(--border); text-align: center; transition: 0.3s; }
        .card:hover { border-color: var(--blue); transform: translateY(-5px); }
        
        table { width: 100%; border-collapse: collapse; background: var(--side); border-radius: 8px; overflow: hidden; }
        th, td { padding: 14px; border-bottom: 1px solid var(--border); text-align: left; }
        th { background: #21262d; color: var(--blue); }
        
        .btn { padding: 12px 20px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; margin-right: 10px; }
        .btn-in { background: var(--green); color: #000; }
        .btn-out { background: var(--blue); color: #000; }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="logo-area">
            <img src="roniel.jpg" alt="LWD Logo">
            <h3 style="color: var(--blue); margin: 15px 0 5px;">LAMBUNAO</h3>
            <span style="font-size: 10px; letter-spacing: 2px;">WEB DEVELOPER</span>
        </div>
        <ul class="nav-links">
            <li class="active" onclick="tab('dash', this)"><i class="fas fa-th-large"></i> Dashboard</li>
            <li onclick="tab('crypto', this)"><i class="fas fa-chart-line"></i> Cryptocurrency</li>
            <li onclick="tab('apps', this)"><i class="fas fa-users"></i> Applicants</li>
            <li onclick="tab('attn', this)"><i class="fas fa-clock"></i> Attendance</li>
        </ul>
        <div class="sidebar-footer">
            <p><i class="fas fa-phone" style="color: var(--green);"></i> 09770672770</p>
            <p><i class="fab fa-facebook" style="color: var(--blue);"></i> Roniel Nyke Gonzales</p>
        </div>
    </aside>

    <main class="main">
        <div class="tradingview-widget-container">
            <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-ticker-tape.js" async>
            { "symbols": [
                {"proName": "BINANCE:BTCUSDT", "title": "Bitcoin"},
                {"proName": "BINANCE:ETHUSDT", "title": "Ethereum"},
                {"proName": "BINANCE:SOLUSDT", "title": "Solana"},
                {"proName": "BINANCE:BNBUSDT", "title": "BNB"}
            ], "colorTheme": "dark", "isTransparent": true, "displayMode": "adaptive", "locale": "en" }
            </script>
        </div>

        <div class="content-area">
            <div id="dash" class="module active">
                <h1>Business Insights</h1>
                <div class="card-grid">
                    <div class="card"><h3>Total Applicants</h3><h2 style="color: var(--blue);"><?php echo $app_total; ?></h2></div>
                    <div class="card"><h3>Daily Logs</h3><h2 style="color: var(--green);"><?php echo $attn_today; ?></h2></div>
                    <div class="card"><h3>System Time</h3><h2 id="clock">00:00:00</h2></div>
                </div>
                <div class="card" style="text-align: left;">
                    <p><i class="fas fa-award" style="color: gold;"></i> <b>Latest Entry:</b> <?php echo $display_name; ?></p>
                </div>
            </div>

            <div id="crypto" class="module">
                <h1>Market Highest Performers</h1>
                <div class="tradingview-widget-container">
                    <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-market-overview.js" async>
                    { "colorTheme": "dark", "width": "100%", "height": 500, "isTransparent": true, "locale": "en",
                      "tabs": [{ "title": "Highest Market Cap", "symbols": [
                          {"s": "BINANCE:BTCUSDT"}, {"s": "BINANCE:ETHUSDT"}, {"s": "BINANCE:SOLUSDT"}, {"s": "BINANCE:BNBUSDT"}
                      ] }] }
                    </script>
                </div>
            </div>

            <div id="apps" class="module">
                <h1>Applicant Monitoring</h1>
                <table>
                    <tr><th>Full Name</th><th>Position</th><th>Status</th></tr>
                    <?php
                    $res = $conn->query("SELECT * FROM applicants");
                    while($r = $res->fetch_assoc()) {
                        echo "<tr><td>{$r['full_name']}</td><td>{$r['position']}</td><td>{$r['status']}</td></tr>";
                    }
                    ?>
                </table>
            </div>

            <div id="attn" class="module">
                <h1>Attendance Logs</h1>
                <div style="margin-bottom: 20px;">
                    <form method="POST" style="display:inline;">
                        <button name="punch" value="IN" class="btn btn-in">PUNCH IN</button>
                        <button name="punch" value="OUT" class="btn btn-out">PUNCH OUT</button>
                    </form>
                    <form method="POST" style="display:inline;">
                        <button name="export_excel" class="btn" style="background:white; color:black;">EXCEL EXPORT</button>
                    </form>
                </div>
                <table>
                    <tr><th>User</th><th>Action</th><th>Timestamp</th></tr>
                    <?php
                    $res = $conn->query("SELECT * FROM attendance_logs ORDER BY id DESC LIMIT 10");
                    while($r = $res->fetch_assoc()) {
                        echo "<tr><td>{$r['user_name']}</td><td>{$r['action']}</td><td>{$r['log_time']}</td></tr>";
                    }
                    ?>
                </table>
            </div>
        </div>
    </main>

    <script>
        function tab(id, el) {
            document.querySelectorAll('.module').forEach(m => m.classList.remove('active'));
            document.querySelectorAll('.nav-links li').forEach(l => l.classList.remove('active'));
            document.getElementById(id).classList.add('active');
            el.classList.add('active');
        }
        function clock() { document.getElementById('clock').innerText = new Date().toLocaleTimeString(); }
        setInterval(clock, 1000); clock();
    </script>
</body>
</html>
