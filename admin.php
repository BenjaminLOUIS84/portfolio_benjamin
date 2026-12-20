<?php
session_start();
require_once 'config.php';

// Traitement de la déconnexion
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    unset($_SESSION['admin_logged']);
    unset($_SESSION['admin_user']);
    unset($_SESSION['admin_subdomain']);
    session_destroy();
    header('Location: admin.php');
    exit;
}

// Traitement de la connexion
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($username) && !empty($password) && isset($bdd)) {
        $stmt = $bdd->prepare("SELECT * FROM admin_users WHERE username = :user LIMIT 1");
        $stmt->execute([':user' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Vérification sécurisée du mot de passe haché
        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['admin_logged']    = true;
            $_SESSION['admin_user']      = $user['username'];
            $_SESSION['admin_subdomain'] = $user['subdomain'] ?? null; // Stockage du sous-domaine
            header('Location: admin.php');
            exit;
        } else {
            $error = "Identifiant ou mot de passe incorrect.";
        }
    } else {
        $error = "Veuillez remplir tous les champs.";
    }
}

// Si NON connecté : Affichage du formulaire de connexion
if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true):
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Administration</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; background: #f4f6f9; display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); width: 340px; }
        h2 { margin-top: 0; font-size: 20px; text-align: center; color: #2d3748; }
        .field { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-size: 14px; color: #4a5568; }
        input { width: 100%; padding: 10px; border: 1px solid #cbd5e0; border-radius: 6px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #3182ce; color: white; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; }
        button:hover { background: #2b6cb0; }
        .err { background: #fed7d7; color: #9b2c2c; padding: 10px; border-radius: 6px; font-size: 14px; margin-bottom: 15px; text-align: center; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Administration</h2>
        <?php if ($error): ?><div class="err"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="POST">
            <div class="field">
                <label for="username">Identifiant</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="field">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" name="login">Se connecter</button>
        </form>
    </div>
</body>
</html>
<?php
exit;
endif;

// --- ZONE CONNECTÉE : Tableau de bord ---

$user_subdomain = $_SESSION['admin_subdomain'] ?? null;
$is_super_admin = ($_SESSION['admin_user'] === 'admin'); // Votre compte principal voit tout

// Traitement de l'archivage
if (isset($_GET['action']) && $_GET['action'] === 'archiver' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    if ($is_super_admin) {
        $stmt = $bdd->prepare("UPDATE commandes SET statut = 'Archivée' WHERE id = ?");
        $stmt->execute([$id]);
    } else {
        $stmt = $bdd->prepare("UPDATE commandes SET statut = 'Archivée' WHERE id = ? AND subdomain = ?");
        $stmt->execute([$id, $user_subdomain]);
    }
    header('Location: admin.php#section-commandes');
    exit;
}

// Traitement de la suppression
if (isset($_GET['action']) && $_GET['action'] === 'supprimer' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    if ($is_super_admin) {
        $stmt = $bdd->prepare("DELETE FROM commandes WHERE id = ?");
        $stmt->execute([$id]);
    } else {
        $stmt = $bdd->prepare("DELETE FROM commandes WHERE id = ? AND subdomain = ?");
        $stmt->execute([$id, $user_subdomain]);
    }
    header('Location: admin.php#section-commandes');
    exit;
}

// Récupération des commandes avec filtrage par sous-domaine
$search = trim($_GET['search_commande'] ?? '');
$commandes = [];

if (isset($bdd)) {
    $sql = "SELECT c.*, p.telephone, p.statut_deploiement, p.id AS config_id, p.token AS config_token
            FROM commandes c
            LEFT JOIN prospects_configurations p ON c.id = p.commande_id
            WHERE 1=1";
    $params = [];

    // Si ce n'est PAS le super-admin global, on filtre la liste par sous-domaine
    if (!$is_super_admin) {
        $sql .= " AND c.subdomain = :subdomain";
        $params[':subdomain'] = $user_subdomain;
    }

    if (!empty($search)) {
        $sql .= " AND (c.client_nom LIKE :search OR c.client_email LIKE :search OR c.domaine_souhaite LIKE :search OR c.id = :id_exact)";
        $params[':search'] = '%' . $search . '%';
        $params[':id_exact'] = is_numeric($search) ? (int)$search : 0;
    }

    $sql .= " ORDER BY c.date_commande DESC";

    $stmt = $bdd->prepare($sql);
    $stmt->execute($params);
    $commandes = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Admin - Commandes</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; background: #f8fafc; color: #1e293b; margin: 0; padding: 20px; }
        .container { max-width: 1100px; margin: 0 auto; }
        .top { display: flex; justify-content: space-between; align-items: center; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 20px; }
        h1 { margin: 0; font-size: 20px; }
        .btn-out { color: #ef4444; text-decoration: none; padding: 8px 14px; border: 1px solid #ef4444; border-radius: 6px; font-size: 14px; font-weight: 600; }
        .btn-out:hover { background: #ef4444; color: white; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        th, td { padding: 12px 16px; text-align: left; border-bottom: 1px solid #e2e8f0; font-size: 14px; }
        th { background: #f1f5f9; color: #475569; }
        .badge { display: inline-block; padding: 3px 8px; border-radius: 12px; font-weight: 600; font-size: 12px; }
        .badge-payee { background: #dcfce7; color: #166534; }
        .badge-attente { background: #fef3c7; color: #92400e; }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            margin-top: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            white-space: nowrap;
        }

        @media (max-width: 768px) {
            .top {
                flex-direction: column !important;
                align-items: flex-start !important;
                gap: 12px !important;
            }
        }
        .boutonFunction {display: contents;}
    </style>
</head>
<body>
    <div class="container">

        <div class="top">
            <h1>Commandes benjaminlouis.eu</h1><br>
           
            <div class="boutonFunction">
                <a href="https://benjaminlouis.eu" class="btn-out" style="margin-right: 15px; font-size: 14px; color: #64748b;">Aller sur ma landing page</a>
                <a href="https://benjaminlouis.eu/solution.php" class="btn-out" style="margin-right: 15px; font-size: 14px; color: #64748b;">Créer une Boutique</a>
            </div>

            <div>
                <span style="margin-right: 15px; font-size: 14px; color: #64748b;">Connecté : <strong><?= htmlspecialchars($_SESSION['admin_user']) ?></strong></span>
                <a href="admin.php?action=logout" class="btn-out">Déconnexion 🚪</a>
            </div>
        </div>
       
        <div class="table-responsive">

            <div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
                <form method="GET" action="admin.php" style="display: flex; gap: 10px; align-items: center;">
                    <input type="text" name="search_commande" placeholder="Rechercher par nom, email, domaine..."
                        value="<?= htmlspecialchars($_GET['search_commande'] ?? '') ?>"
                        style="padding: 8px 12px; width: 300px; border: 1px solid #ccc; border-radius: 4px;">
               
                    <button type="submit" style="padding: 8px 15px; background-color: #3182ce; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;">
                        🔍 Rechercher
                    </button>
               
                    <?php if (!empty($_GET['search_commande'])): ?>
                        <a href="admin.php" style="padding: 8px 12px; background-color: #e2e8f0; color: #2d3748; text-decoration: none; border-radius: 4px; font-size: 0.9rem;">
                            ✖ Réinitialiser
                        </a>
                    <?php endif; ?>
                </form>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>#ID</th>
                        <th>Nom / Client</th>
                        <th>E-mail</th>
                        <th>Téléphone</th>
                        <th>Domaine</th>
                        <th>Option Int.</th>
                        <th>Montant HT</th>
                        <th>Statut</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($commandes)): ?>
                        <tr><td colspan="9" style="text-align:center; padding: 30px; color: #64748b;">Aucune commande pour le moment.</td></tr>
                    <?php else: ?>
                        <?php foreach ($commandes as $cmd): ?>
                            <tr>
                                <td><strong>#<?= $cmd['id'] ?></strong></td>
                                <td><?= htmlspecialchars($cmd['client_nom']) ?></td>
                                <td><a href="mailto:<?= htmlspecialchars($cmd['client_email']) ?>"><?= htmlspecialchars($cmd['client_email']) ?></a></td>
                                
                                <td><code><?= htmlspecialchars($cmd['telephone'] ?? '') ?></code></td>
                                
                                <td><code><?= htmlspecialchars($cmd['domaine_souhaite']) ?></code></td>
                                
                               

                                <td>
                                    <form action="toggle_option.php" method="POST" style="display:inline;">
                                        <input type="hidden" name="id" value="<?= $cmd['id'] ?>">
                                        <input type="hidden" name="current_opt" value="<?= $cmd['option_multilingue'] ?>">
                                        <?php if ($cmd['option_multilingue']): ?>
                                            <button type="submit" style="background:#e8f5e9; color:#2e7d32; border:1px solid #c8e6c9; padding:4px 8px; border-radius:4px; font-weight:bold; cursor:pointer;" title="Cliquez pour désactiver">
                                                ✅ Oui
                                            </button>
                                        <?php else: ?>
                                            <button type="submit" onclick="return confirm('Activer le Pack International (Multilingue) pour ce client ?');" style="background:#ffebee; color:#c62828; border:1px solid #ffcdd2; padding:4px 8px; border-radius:4px; font-weight:bold; cursor:pointer;" title="Cliquez pour activer (+290€ HT)">
                                                ❌ Non (Activer)
                                            </button>
                                        <?php endif; ?>
                                    </form>
                                </td>


                                <td><strong><?= number_format($cmd['montant_ht'], 2, ',', ' ') ?> €</strong></td>
                                <td>
                                    <?php if ($cmd['statut'] === 'paye'): ?>
                                        <span class="badge badge-paye">Payée</span>
                                    <?php else: ?>
                                        <span class="badge badge-attente">En attente</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= date('d/m/Y H:i', strtotime($cmd['date_commande'])) ?></td>

                                <td style="display: flex; gap: 5px; align-items: center;">

                                    <a href="config-boutique.php?token=<?= $cmd['config_token'] ?>" target="_blank" style="background-color: #7ae24a; color: white; padding: 4px 8px; border-radius: 4px; text-decoration: none; font-size: 12px;">Modifier Config</a>

                                    <a href="facture.php?slug=<?= $cmd['slug'] ?>" target="_blank" style="background-color: #2b6cb0; color: white; padding: 4px 8px; border-radius: 4px; text-decoration: none; font-size: 12px;">
                                        📄 Facture PDF
                                    </a>


                                    <?php if (!empty($cmd['config_id'])): ?>
                                        <?php if ($cmd['statut_deploiement'] === 'en_attente'): ?>
                                            <button
                                                type="button"
                                                class="btn-deploy"
                                                data-token="<?= htmlspecialchars((string)($cmd['config_token'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                                                data-slug="<?= htmlspecialchars((string)($cmd['domaine_souhaite'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                                                style="padding:4px 8px; background:#16a34a; color:white; border:none; border-radius:4px; cursor:pointer; font-size:0.85rem;">
                                                🚀 Déployer
                                            </button>
                                        <?php else: ?>
                                            <span style="padding: 4px 8px; background-color: #c6f6d5; color: #22543d; border-radius: 4px; font-size: 0.85rem; font-weight: bold;">
                                                ✅ Déployé
                                            </span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span style="padding: 4px 8px; background-color: #edf2f7; color: #718096; border-radius: 4px; font-size: 0.85rem;" title="En attente des infos du client">
                                            ⏳ Attente config
                                        </span>
                                    <?php endif; ?>

                                    <?php
                                    // Détermination dynamique de l'URL d'aperçu selon le déploiement
                                    $url_apercu = ($cmd['statut_deploiement'] !== 'en_attente')
                                        ? "https://" . $cmd['domaine_souhaite'] . ".benjaminlouis.eu/index.php"
                                        : "https://boutique.benjaminlouis.eu/index.php?preview_subdomain=" . urlencode($cmd['domaine_souhaite']);
                                    ?>
                                    <a href="<?php echo htmlspecialchars($url_apercu); ?>" target="_blank" style="background-color: #17a2b8; color: white; padding: 4px 8px; border-radius: 4px; text-decoration: none; font-size: 0.85rem;">
                                        👁️ Aperçu
                                    </a>

                                                                        

                                    <?php if (($cmd['statut'] ?? '') !== 'Archivée'): ?>
                                        <a href="admin.php?action=archiver&id=<?= $cmd['id'] ?>" onclick="return confirm('Archiver la commande #<?= $cmd['id'] ?> ?');" style="padding: 4px 8px; background-color: #718096; color: white; text-decoration: none; border-radius: 4px; font-size: 0.85rem;" title="Archiver">
                                            📦
                                        </a>
                                    <?php endif; ?>

                                    <a href="admin.php?action=supprimer&id=<?= $cmd['id'] ?>" onclick="return confirm('Supprimer définitivement la commande #<?= $cmd['id'] ?> ?');" style="padding: 4px 8px; background-color: #e53e3e; color: white; text-decoration: none; border-radius: 4px; font-size: 0.85rem;" title="Supprimer">
                                        🗑️
                                    </a>

                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <!-- Modale de déploiement isolé (BDD client) -->
    <div id="deployModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,.55); z-index:9999; align-items:center; justify-content:center;">
    <div style="background:#fff; padding:24px; border-radius:10px; width:100%; max-width:440px; box-shadow:0 12px 32px rgba(0,0,0,.25);">
    <h3 style="margin-top:0;">Déployer la boutique (<span id="deploySlugLabel"></span>)</h3>
    <p style="font-size:13px; color:#555;">
      Crée d'abord la base et l'utilisateur dans cPanel, puis renseigne (ou génère) les identifiants à injecter dans <code>db_config.php</code>.
    </p>

    <form method="POST" action="deployer.php" id="deployForm">
      <input type="hidden" name="config_token" id="deployConfigToken">

      <label style="display:block; margin-bottom:10px; font-size:14px;">
        Nom de la base (BDD)
        <input type="text" name="db_name" id="deployDbName" required pattern="[a-zA-Z0-9_]+" style="width:100%; padding:8px; margin-top:4px;">
      </label>

      <label style="display:block; margin-bottom:10px; font-size:14px;">
        Utilisateur MySQL
        <input type="text" name="db_user" id="deployDbUser" required pattern="[a-zA-Z0-9_]+" style="width:100%; padding:8px; margin-top:4px;">
      </label>

      <label style="display:block; margin-bottom:14px; font-size:14px;">
        Mot de passe BDD
        <div style="display:flex; gap:8px; margin-top:4px;">
          <input type="text" name="db_pass" id="deployDbPass" required minlength="12" autocomplete="new-password" style="flex:1; padding:8px;">
          <button type="button" onclick="genererMdpBdd()" style="padding:8px 12px; cursor:pointer;">Générer</button>
        </div>
      </label>

      <div style="display:flex; justify-content:flex-end; gap:10px;">
        <button type="button" onclick="fermerModalDeploy()" style="padding:8px 14px; cursor:pointer;">Annuler</button>
        <button type="submit" style="padding:8px 16px; background:#16a34a; color:#fff; border:none; border-radius:6px; cursor:pointer;">
          Lancer le déploiement
        </button>
      </div>
    </form>
  </div>
</div>

<script>
    
document.addEventListener('click', function (e) {
  const btn = e.target.closest('.btn-deploy');
  if (!btn) return;
  ouvrirModalDeploy(btn.dataset.token || '', btn.dataset.slug || '');
});

function ouvrirModalDeploy(configToken, slug) {
  const cleanSlug = (slug || '').toLowerCase().replace(/[^a-z0-9_]/g, '');
  const defaultDb = 'toso8422_boutique_' + cleanSlug;

  document.getElementById('deployConfigToken').value = configToken;
  document.getElementById('deploySlugLabel').textContent = cleanSlug;
  document.getElementById('deployDbName').value = defaultDb;
  document.getElementById('deployDbUser').value = defaultDb;
  document.getElementById('deployDbPass').value = '';
  document.getElementById('deployModal').style.display = 'flex';
}

function fermerModalDeploy() {
  document.getElementById('deployModal').style.display = 'none';
}

function genererMdpBdd() {
  const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789!@#$%*-_';
  const bytes = new Uint8Array(20);
  crypto.getRandomValues(bytes);
  let pwd = '';
  for (let i = 0; i < bytes.length; i++) {
    pwd += chars[bytes[i] % chars.length];
  }
  document.getElementById('deployDbPass').value = pwd;
}
</script>
</body>
</html>