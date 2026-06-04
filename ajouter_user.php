<?php
require_once 'includes/auth_check.php';
require_once 'config/db.php';
$page_title = "Ajouter un utilisateur";

$erreur = '';
$ancien = [];
if (isset($_GET['erreur'])) $erreur = htmlspecialchars($_GET['erreur']);
if (isset($_SESSION['form_data'])) { $ancien = $_SESSION['form_data']; unset($_SESSION['form_data']); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom      = trim($_POST['nom'] ?? '');
    $prenom   = trim($_POST['prenom'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $tel      = trim($_POST['telephone'] ?? '');
    $adresse  = trim($_POST['adresse'] ?? '');
    $role     = $_POST['role'] ?? 'utilisateur';
    $mdp      = $_POST['mot_de_passe'] ?? '';
    $confirm  = $_POST['confirmer_mdp'] ?? '';

    if (empty($nom) || empty($prenom) || empty($email) || empty($mdp)) {
        $erreur = "Veuillez remplir tous les champs obligatoires.";
    } elseif ($mdp !== $confirm) {
        $erreur = "Les mots de passe ne correspondent pas.";
    } elseif (strlen($mdp) < 6) {
        $erreur = "Le mot de passe doit contenir au moins 6 caractères.";
    } else {
        $check = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            $erreur = "Cet email est déjà utilisé.";
        } else {
            $hash = password_hash($mdp, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, email, telephone, adresse, mot_de_passe, role) VALUES (?,?,?,?,?,?,?)");
            $stmt->execute([$nom, $prenom, $email, $tel, $adresse, $hash, $role]);
            header("Location: users.php?msg=" . urlencode("Utilisateur ajouté avec succès."));
            exit();
        }
    }
}
?>
<?php require_once 'includes/header.php'; ?>

<div class="page-header">
  <h2>Ajouter un Utilisateur</h2>
  <div class="page-actions">
    <a href="users.php" class="btn btn-jaune">⬅ Retour liste</a>
    <a href="deconnexion.php" class="btn btn-rouge"> Déconnexion</a>
  </div>
</div>

<?php if ($erreur): ?>
  <div class="alert alert-erreur"><?php echo $erreur; ?></div>
<?php endif; ?>

<div class="card">
  <form method="POST">
    <div class="form-group">
      <label>Nom *</label>
      <input type="text" name="nom" required value="<?php echo htmlspecialchars($ancien['nom'] ?? ''); ?>"/>
    </div>
    <div class="form-group">
      <label>Prénom *</label>
      <input type="text" name="prenom" required value="<?php echo htmlspecialchars($ancien['prenom'] ?? ''); ?>"/>
    </div>
    <div class="form-group">
      <label>Email *</label>
      <input type="email" name="email" required value="<?php echo htmlspecialchars($ancien['email'] ?? ''); ?>"/>
    </div>
    <div class="form-group">
      <label>Téléphone</label>
      <input type="tel" name="telephone" value="<?php echo htmlspecialchars($ancien['telephone'] ?? ''); ?>"/>
    </div>
    <div class="form-group">
      <label>Adresse</label>
      <input type="text" name="adresse" value="<?php echo htmlspecialchars($ancien['adresse'] ?? ''); ?>"/>
    </div>
    <div class="form-group">
      <label>Rôle</label>
      <select name="role">
        <option value="utilisateur">Utilisateur</option>
        <option value="admin">Admin</option>
      </select>
    </div>
    <div class="form-group">
      <label>Mot de passe *</label>
      <input type="password" name="mot_de_passe" required/>
    </div>
    <div class="form-group">
      <label>Confirmer le mot de passe *</label>
      <input type="password" name="confirmer_mdp" required/>
    </div>
    <div style="display:flex; gap:12px; margin-top:10px;">
      <button type="submit" class="btn btn-vert" style="flex:1;"> Ajouter</button>
      <a href="users.php" class="btn btn-noir" style="flex:1;"> Annuler</a>
    </div>
  </form>
</div>

<?php require_once 'includes/footer.php'; ?>
