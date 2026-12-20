<?php
// Activation de l'affichage des erreurs pour le débogage
//ini_set('display_errors', 1);
//error_reporting(E_ALL);

//ini_set('display_errors', 0);
//error_reporting(0);
session_start();

// Sécurité : vérification admin (adapte le nom de la variable de session à ton admin.php)
if (empty($_SESSION['admin_logged'])) {
    header('Location: https://benjaminlouis.eu/');
    exit;
}

require_once __DIR__ . '/config.php';

if (file_exists(__DIR__ . '/db_config.php')) {
    require_once __DIR__ . '/db_config.php';
}

if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
}

if (file_exists(__DIR__ . '/facture.php')) {
    require_once __DIR__ . '/facture.php';
}


// Connexion BDD Landing Page
try {
    $bdd = new PDO('mysql:host=localhost;dbname=' . $dbname . ';charset=utf8mb4', $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (Exception $e) {
    die('Erreur BDD : ' . $e->getMessage());
}

$token = trim($_POST['config_token'] ?? $_GET['token'] ?? '');

if (empty($token)) {
    die("Token de configuration invalide ou absent.");
}

// 1. Récupération des données client
$stmt = $bdd->prepare("
    SELECT c.*, p.*, c.id AS commande_id
    FROM commandes c
    JOIN prospects_configurations p ON c.id = p.commande_id
    WHERE p.token = ?
");
$stmt->execute([$token]);
$config = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$config) {
    die("Configuration introuvable pour cette commande.");
}

// =========================================================================
// AJOUT : Inscription des accès du client dans la BDD de la boutique
// =========================================================================
//try {
    // Connexion à la BDD de la boutique
   // $bdd_boutique = new PDO('mysql:host=localhost;dbname=toso8422_boutique;charset=utf8mb4', $username, $password, [
       // PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    //]);


    // On extrait le sous-domaine à partir du nom d'entreprise
    // $subdomain = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $config['nom_entreprise']));
  //  $subdomain = $config['subdomain'];

    // Insertion / Mise à jour de l'utilisateur avec son sous-domaine
   // $check_stmt = $bdd_boutique->prepare("SELECT id FROM admin_users WHERE username = ?");
  //  $check_stmt->execute([$config['email_admin']]);

  //  $user_exists = $check_stmt->fetch();
 //   if ($user_exists) {
  //      $stmt = $bdd_boutique->prepare("UPDATE admin_users SET password_hash = ?, subdomain = ? WHERE username = ?");
 //       $stmt->execute([$config['mot_de_passe_hash'], $subdomain, $config['email_admin']]);
  //  } else {
  //      $stmt = $bdd_boutique->prepare("INSERT INTO admin_users (username, password_hash, subdomain) VALUES (?, ?, ?)");
 //       $stmt->execute([$config['email_admin'], $config['mot_de_passe_hash'], $subdomain]);
  //  } 



//} catch (Exception $e) {
   // die('Erreur lors de la création du compte boutique : ' . $e->getMessage());
//}
// =========================================================================


// 1. LOGIQUE D'AUTO-DÉPLOIEMENT
// Copie récursive d'un dossier en excluant certains fichiers/dossiers

function copierDossier($source, $destination, $exclusions = []) {
    if (!is_dir($source)) {
        return false;
    }
    if (!is_dir($destination)) {
        mkdir($destination, 0755, true);
    }

    $items = scandir($source);
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }
        if (in_array($item, $exclusions, true)) {
            continue;
        }

        $cheminSource = $source . '/' . $item;
        $cheminDest = $destination . '/' . $item;

        if (is_dir($cheminSource)) {
            copierDossier($cheminSource, $cheminDest, $exclusions);
        } else {
            copy($cheminSource, $cheminDest);
        }
    }
    return true;
}

// --- Utilisation pour cloner la boutique modèle ---
$slugClient = preg_replace('/[^a-z0-9-]/', '', strtolower($config['subdomain']));
$dossierSource = '/home/toso8422/boutique.benjaminlouis.eu';
$dossierCible  = '/home/toso8422/' . $slugClient . '.benjaminlouis.eu';

// On exclut les configs propres au master, les caches et les uploads de test
$exclusions = [
    '.git',
    'config.php',
    'db_config.php',
    'uploads',
    'robots.txt',
    'sitemap.xml'
];

if (is_dir($dossierCible)) {
    die("Erreur : le dossier cible existe déjà ($dossierCible).");
}

if (!copierDossier($dossierSource, $dossierCible, $exclusions)) {
    die("Erreur lors de la copie des fichiers de la boutique.");
}

// Recréer un dossier uploads vide pour le client
mkdir($dossierCible . '/uploads', 0755, true);

// --- Paramètres BDD client (à récupérer via POST / formulaire de déploiement) ---
$clientDbName = trim($_POST['db_name'] ?? ('toso8422_boutique_' . $slugClient));
$clientDbUser = trim($_POST['db_user'] ?? $clientDbName);
$clientDbPass = $_POST['db_pass'] ?? '';

if ($clientDbPass === '') {
    die("Erreur : le mot de passe de la base de données client est requis.");
}

// Sécurité minimale sur les identifiants MySQL (lettres, chiffres, underscore)
if (!preg_match('/^[a-zA-Z0-9_]+$/', $clientDbName) || !preg_match('/^[a-zA-Z0-9_]+$/', $clientDbUser)) {
    die("Erreur : nom de base ou utilisateur MySQL invalide.");
}

$schemaPath = __DIR__ . '/structure_boutique.sql';
if (!is_file($schemaPath)) {
    die("Erreur : fichier structure_boutique.sql introuvable.");
}

// 1. Import du schéma SQL dans la base isolée + création/MAJ du compte admin client
try {
    $bddClient = new PDO(
        'mysql:host=localhost;dbname=' . $clientDbName . ';charset=utf8mb4',
        $clientDbUser,
        $clientDbPass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::MYSQL_ATTR_MULTI_STATEMENTS => true,
        ]
    );

    $sqlDump = file_get_contents($schemaPath);
    // Nettoyage basique des commentaires SQL de ligne
    $sqlClean = preg_replace('/^\s*(--|#).*$/m', '', $sqlDump);
    if (trim($sqlClean) !== '') {
        $bddClient->exec($sqlClean);
    }

    // Création ou mise à jour du compte admin dans la BDD dédiée du client
    $checkAdmin = $bddClient->prepare("SELECT id FROM admin_users WHERE username = ?");
    $checkAdmin->execute([$config['email_admin']]);
    if ($checkAdmin->fetch()) {
        $stmtAdmin = $bddClient->prepare("UPDATE admin_users SET password_hash = ?, subdomain = ? WHERE username = ?");
        $stmtAdmin->execute([$config['mot_de_passe_hash'], $slugClient, $config['email_admin']]);
    } else {
        $stmtAdmin = $bddClient->prepare("INSERT INTO admin_users (username, password_hash, subdomain) VALUES (?, ?, ?)");
        $stmtAdmin->execute([$config['email_admin'], $config['mot_de_passe_hash'], $slugClient]);
    }
} catch (Throwable $e) {
    die("Erreur import SQL / compte client : " . $e->getMessage());
}

// 2. Génération de db_config.php isolé
$dbConfigContent = "<?php\n"
    . "\$host = 'localhost';\n"
    . "\$dbname = " . var_export($clientDbName, true) . ";\n"
    . "\$username = " . var_export($clientDbUser, true) . ";\n"
    . "\$password = " . var_export($clientDbPass, true) . ";\n";

if (file_put_contents($dossierCible . '/db_config.php', $dbConfigContent) === false) {
    die("Erreur lors de l'écriture de db_config.php.");
}

// 3. Génération de config.php isolé
$siteUrl = 'https://' . $slugClient . '.benjaminlouis.eu';
$configContent = "<?php\n"
    . "define('SITE_URL', " . var_export($siteUrl, true) . ");\n"
    . "define('SITE_NAME', " . var_export($config['nom_entreprise'], true) . ");\n"
    . "define('ADMIN_EMAIL', " . var_export($config['email_admin'], true) . ");\n"
    . "define('SUBDOMAIN', " . var_export($slugClient, true) . ");\n"
    . "define('IS_PREPROD', true);\n";

if (file_put_contents($dossierCible . '/config.php', $configContent) === false) {
    die("Erreur lors de l'écriture de config.php.");
}

// 4. Blocage SEO tant que la boutique est en préprod
file_put_contents($dossierCible . '/robots.txt', "User-agent: *\nDisallow: /\n");


// 5. Mise à jour du statut
$update = $bdd->prepare("UPDATE prospects_configurations SET statut_deploiement = 'deploye' WHERE token = ?");
$update->execute([$token]);

$updateCmd = $bdd->prepare("UPDATE commandes SET statut = 'deploye' WHERE id = ?");
$updateCmd->execute([$config['commande_id']]);



// 6. Envoi du mail d'accès au client
/////////////////////////////////////////////////////
$to = $config['email_admin'];

// Génération de l'URL dédiée au client (basée sur son sous-domaine / nom d'entreprise)
$url_admin_client = get_client_admin_url($config['subdomain']);

$charset = 'UTF-8';
$subject = mb_encode_mimeheader("Votre boutique est prête ! 🚀", $charset);

$message = "Bonjour " . ($config['nom_entreprise']) . ",\n\n";
$message .= "Votre boutique en ligne a été déployée avec succès !\n\n";

$message .= "👉 Cliquez sur le lien ci-dessous pour accéder directement à votre espace d'administration :\n";
$message .= $url_admin_client . "\n\n";
$message .= "----------------------------------------\n";
$message .= "Rappel de vos identifiants de connexion :\n";
$message .= "• Identifiant (E-mail) : " . $config['email_admin'] . "\n";
$message .= "• Mot de passe : (celui défini lors de votre configuration)\n";
$message .= "----------------------------------------\n\n";
$message .= "Merci pour votre confiance.\nBenjamin Louis";
$headers = "From: boutique@benjaminlouis.eu\r\nContent-Type: text/plain; charset=UTF-8";
mail($to, $subject, $message, $headers);
//////////////////////////////////////////////////////


// Redirection vers l'admin avec confirmation
header('Location: admin.php?deploiement=succes');
exit;

 