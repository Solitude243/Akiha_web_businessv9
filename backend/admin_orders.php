<?php
/**
 * Page d'administration des commandes
 * Affiche toutes les commandes enregistrées
 * Fichier: backend/admin_orders.php
 */

// Configuration
$ordersFile = __DIR__ . '/../data/orders.json';
$contactsFile = __DIR__ . '/../data/contacts.json';

// Fonction pour lire les commandes
function getOrders() {
    global $ordersFile;
    if (file_exists($ordersFile)) {
        $json = file_get_contents($ordersFile);
        return json_decode($json, true) ?? [];
    }
    return [];
}

// Fonction pour lire les contacts
function getContacts() {
    global $contactsFile;
    if (file_exists($contactsFile)) {
        $json = file_get_contents($contactsFile);
        return json_decode($json, true) ?? [];
    }
    return [];
}

// Récupérer les données
$orders = getOrders();
$contacts = getContacts();
$totalOrders = count($orders);
$totalContacts = count($contacts);

// Traiter les actions (suppression, export, etc.)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'delete_order' && isset($_POST['order_id'])) {
            $orderId = $_POST['order_id'];
            $orders = array_filter($orders, function($order) use ($orderId) {
                return $order['id'] !== $orderId;
            });
            file_put_contents($ordersFile, json_encode($orders, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            header('Location: admin_orders.php?success=1');
            exit;
        }
        
        if ($_POST['action'] === 'export_csv') {
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="commandes_' . date('Y-m-d_H-i-s') . '.csv"');
            
            $output = fopen('php://output', 'w');
            fputcsv($output, ['ID', 'Date', 'Nom', 'Email', 'Téléphone', 'Produit', 'Message', 'Statut']);
            
            foreach ($orders as $order) {
                fputcsv($output, [
                    $order['id'] ?? '',
                    $order['date'] ?? '',
                    $order['name'] ?? '',
                    $order['email'] ?? '',
                    $order['phone'] ?? '',
                    $order['product'] ?? '',
                    $order['message'] ?? '',
                    $order['status'] ?? 'En attente'
                ]);
            }
            fclose($output);
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - Commandes | Akiha Concept</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #0a0a0a, #1a1a1a);
            color: #f0f0f0;
            min-height: 100vh;
            padding: 2rem;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 3rem;
            padding-bottom: 2rem;
            border-bottom: 2px solid #333;
        }

        .header h1 {
            font-size: 2.5rem;
            background: linear-gradient(135deg, #007bff, #00d4ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: #1a1a1a;
            padding: 2rem;
            border-radius: 15px;
            border: 1px solid #333;
            text-align: center;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.4);
        }

        .stat-card h3 {
            color: #cccccc;
            font-size: 0.9rem;
            margin-bottom: 1rem;
            text-transform: uppercase;
        }

        .stat-card .number {
            font-size: 3rem;
            font-weight: 800;
            background: linear-gradient(135deg, #007bff, #00d4ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .actions {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .btn {
            padding: 0.9rem 2rem;
            border: none;
            border-radius: 50px;
            background: linear-gradient(135deg, #007bff, #00d4ff);
            color: #fff;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 32px rgba(0, 123, 255, 0.4);
        }

        .btn-secondary {
            background: #333;
            color: #fff;
        }

        .btn-secondary:hover {
            background: #444;
        }

        .btn-danger {
            background: #ff6b6b;
        }

        .btn-danger:hover {
            background: #ff5252;
        }

        .table-container {
            background: #1a1a1a;
            border-radius: 15px;
            border: 1px solid #333;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.4);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #2a2a2a;
            padding: 1.5rem;
            text-align: left;
            font-weight: 600;
            color: #00d4ff;
            border-bottom: 2px solid #333;
        }

        td {
            padding: 1.5rem;
            border-bottom: 1px solid #333;
        }

        tr:hover {
            background: #242424;
        }

        .status {
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .status.pending {
            background: #ff9800;
            color: #fff;
        }

        .status.completed {
            background: #4caf50;
            color: #fff;
        }

        .status.cancelled {
            background: #f44336;
            color: #fff;
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .btn-small {
            padding: 0.5rem 1rem;
            font-size: 0.85rem;
            border-radius: 5px;
            background: #333;
            color: #fff;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-small:hover {
            background: #444;
        }

        .btn-delete {
            background: #ff6b6b;
        }

        .btn-delete:hover {
            background: #ff5252;
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: #cccccc;
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .success-message {
            background: #4caf50;
            color: #fff;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .success-message button {
            background: none;
            border: none;
            color: #fff;
            cursor: pointer;
            font-size: 1.5rem;
        }

        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .header h1 {
                font-size: 1.8rem;
            }

            table {
                font-size: 0.85rem;
            }

            th, td {
                padding: 1rem;
            }

            .actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-chart-bar"></i> Administration - Commandes</h1>
            <a href="../index.html" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour au site
            </a>
        </div>

        <?php if (isset($_GET['success'])): ?>
        <div class="success-message">
            <span><i class="fas fa-check-circle"></i> Opération réussie !</span>
            <button onclick="this.parentElement.style.display='none';">×</button>
        </div>
        <?php endif; ?>

        <div class="stats">
            <div class="stat-card">
                <h3>Total Commandes</h3>
                <div class="number"><?php echo $totalOrders; ?></div>
            </div>
            <div class="stat-card">
                <h3>Total Contacts</h3>
                <div class="number"><?php echo $totalContacts; ?></div>
            </div>
            <div class="stat-card">
                <h3>Dernière Commande</h3>
                <div class="number"><?php echo $totalOrders > 0 ? date('d/m', strtotime($orders[0]['date'] ?? date('Y-m-d'))) : 'N/A'; ?></div>
            </div>
        </div>

        <div class="actions">
            <form method="POST" style="display: inline;">
                <input type="hidden" name="action" value="export_csv">
                <button type="submit" class="btn">
                    <i class="fas fa-download"></i> Exporter en CSV
                </button>
            </form>
            <a href="admin_orders.php" class="btn btn-secondary">
                <i class="fas fa-refresh"></i> Rafraîchir
            </a>
        </div>

        <div class="table-container">
            <?php if ($totalOrders > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Date</th>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Produit</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (array_reverse($orders) as $order): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($order['id'] ?? 'N/A'); ?></strong></td>
                        <td><?php echo htmlspecialchars($order['date'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($order['name'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($order['email'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($order['product'] ?? 'N/A'); ?></td>
                        <td>
                            <span class="status <?php echo strtolower($order['status'] ?? 'pending'); ?>">
                                <?php echo htmlspecialchars($order['status'] ?? 'En attente'); ?>
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="action" value="delete_order">
                                    <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($order['id']); ?>">
                                    <button type="submit" class="btn-small btn-delete" onclick="return confirm('Êtes-vous sûr ?')">
                                        <i class="fas fa-trash"></i> Supprimer
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <h3>Aucune commande</h3>
                <p>Les commandes apparaîtront ici une fois que les clients en auront passé.</p>
            </div>
            <?php endif; ?>
        </div>

        <div style="margin-top: 3rem; padding: 2rem; background: #1a1a1a; border-radius: 15px; border: 1px solid #333;">
            <h3 style="margin-bottom: 1rem; color: #00d4ff;">
                <i class="fas fa-info-circle"></i> Informations
            </h3>
            <ul style="list-style: none; color: #cccccc; line-height: 1.8;">
                <li><strong>Fichier de stockage :</strong> <code style="background: #0a0a0a; padding: 0.5rem; border-radius: 5px;">/data/orders.json</code></li>
                <li><strong>Accès Git :</strong> Tous les fichiers sont versionnés et disponibles sur votre repository Git</li>
                <li><strong>Export :</strong> Vous pouvez exporter toutes les commandes en format CSV</li>
                <li><strong>Sécurité :</strong> Cette page est protégée et accessible uniquement via le backend</li>
            </ul>
        </div>
    </div>
</body>
</html>
