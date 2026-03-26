<?php
session_start();
// Si pas connecté, afficher le formulaire de login
if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RLKB - Admin Login</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .login-container {
            max-width: 400px;
            margin: 100px auto;
            padding: 2rem;
            background: #1a1a1a;
            border-radius: 10px;
            border: 1px solid #ff3a00;
        }
        .login-container h2 {
            text-align: center;
            color: #ff3a00;
            margin-bottom: 2rem;
        }
        .login-container input {
            width: 100%;
            padding: 1rem;
            margin-bottom: 1rem;
            background: #0a0a0a;
            border: 1px solid #333;
            border-radius: 5px;
            color: white;
        }
        .login-container button {
            width: 100%;
        }
        .error {
            color: #ff3a00;
            text-align: center;
            margin-top: 1rem;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>🔐 Administration RLKB</h2>
        <input type="text" id="username" placeholder="Identifiant">
        <input type="password" id="password" placeholder="Mot de passe">
        <button onclick="login()" class="btn-primary">Se connecter</button>
        <div id="error" class="error"></div>
    </div>

    <script>
        async function login() {
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            
            const response = await fetch('admin_api.php?action=login', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ username, password })
            });
            
            const result = await response.json();
            
            if (result.success) {
                window.location.reload();
            } else {
                document.getElementById('error').textContent = result.message;
            }
        }
    </script>
</body>
</html>
<?php
    exit;
}
?>

<!-- Si connecté, afficher l'interface admin -->
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RLKB - Administration</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-container {
            max-width: 1400px;
            margin: 100px auto;
            padding: 2rem;
            background: #1a1a1a;
            border-radius: 15px;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: #0a0a0a;
            padding: 1rem;
            border-radius: 10px;
            text-align: center;
            border-left: 3px solid #ff3a00;
        }
        .stat-card h3 {
            font-size: 2rem;
            color: #ff3a00;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid #333;
        }
        th {
            background: #ff3a00;
            color: white;
        }
        tr:hover {
            background: #2a2a2a;
        }
        .logout-btn {
            background: #ff3a00;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 5px;
            color: white;
            cursor: pointer;
            margin-bottom: 1rem;
        }
        .export-btn {
            background: #28a745;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 5px;
            color: white;
            cursor: pointer;
            margin-left: 1rem;
        }
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1>📋 Administration RLKB FIGHT CLUB</h1>
            <div>
                <button onclick="exportCSV()" class="export-btn">📥 Exporter CSV</button>
                <button onclick="logout()" class="logout-btn">🚪 Déconnexion</button>
            </div>
        </div>
        
        <div class="stats" id="stats"></div>
        
        <div style="overflow-x: auto;">
            <table id="inscriptionsTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Date</th>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Discipline</th>
                        <th>Formule</th>
                        <th>Niveau</th>
                        <th>Newsletter</th>
                    </tr>
                </thead>
                <tbody id="inscriptionsBody"></tbody>
            </table>
        </div>
    </div>

    <script>
        async function loadData() {
            // Charger les inscriptions
            const inscriptionsRes = await fetch('admin_api.php?action=get_inscriptions');
            const inscriptionsData = await inscriptionsRes.json();
            
            if (inscriptionsData.success) {
                const tbody = document.getElementById('inscriptionsBody');
                tbody.innerHTML = inscriptionsData.data.map(ins => `
                    <tr>
                        <td>${ins.id}</td>
                        <td>${new Date(ins.date_inscription).toLocaleString()}</td>
                        <td>${ins.nom}</td>
                        <td>${ins.email}</td>
                        <td>${ins.telephone}</td>
                        <td>${ins.discipline}</td>
                        <td>${ins.formule}</td>
                        <td>${ins.niveau || '-'}</td>
                        <td>${ins.newsletter ? '✅ Oui' : '❌ Non'}</td>
                    </tr>
                `).join('');
            }
            
            // Charger les statistiques
            const statsRes = await fetch('admin_api.php?action=get_stats');
            const statsData = await statsRes.json();
            
            if (statsData.success) {
                const stats = statsData.data;
                document.getElementById('stats').innerHTML = `
                    <div class="stat-card"><h3>${stats.total}</h3><p>Total inscriptions</p></div>
                    <div class="stat-card"><h3>${stats.disciplines?.kickboxing || 0}</h3><p>Kickboxing</p></div>
                    <div class="stat-card"><h3>${stats.disciplines?.boxe || 0}</h3><p>Boxe</p></div>
                    <div class="stat-card"><h3>${stats.disciplines?.mma || 0}</h3><p>MMA</p></div>
                    <div class="stat-card"><h3>${stats.formules?.standard || 0}</h3><p>Formule Standard</p></div>
                `;
            }
        }
        
        async function logout() {
            await fetch('admin_api.php?action=logout', { method: 'POST' });
            window.location.reload();
        }
        
        async function exportCSV() {
            const response = await fetch('admin_api.php?action=get_inscriptions');
            const data = await response.json();
            
            if (data.success) {
                const headers = ['ID', 'Date', 'Nom', 'Email', 'Téléphone', 'Discipline', 'Formule', 'Niveau', 'Newsletter'];
                const rows = data.data.map(ins => [
                    ins.id,
                    ins.date_inscription,
                    ins.nom,
                    ins.email,
                    ins.telephone,
                    ins.discipline,
                    ins.formule,
                    ins.niveau || '',
                    ins.newsletter ? 'Oui' : 'Non'
                ]);
                
                const csv = [headers, ...rows].map(row => row.join(';')).join('\n');
                const blob = new Blob(["\uFEFF" + csv], { type: 'text/csv' });
                const link = document.createElement('a');
                link.href = URL.createObjectURL(blob);
                link.download = 'inscriptions_rlkb.csv';
                link.click();
                URL.revokeObjectURL(blob);
            }
        }
        
        loadData();
    </script>
</body>
</html>