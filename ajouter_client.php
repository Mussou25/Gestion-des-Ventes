<?php
require_once 'includes/auth_check.php';
require_once 'config/db.php';
$page_title = "Ajouter un client";

$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom     = trim($_POST['nom'] ?? '');
    $prenom  = trim($_POST['prenom'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $tel     = trim($_POST['telephone'] ?? '');
    $adresse = trim($_POST['adresse'] ?? '');

    if (empty($nom) || empty($prenom)) {
        $erreur = "Le nom et le prénom sont obligatoires.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO clients (nom, prenom, email, telephone, adresse) VALUES (?,?,?,?,?)");
        $stmt->execute([$nom, $prenom, $email, $tel, $adresse]);
        header("Location: clients.php?msg=" . urlencode("Client ajouté avec succès."));
        exit();
    }
}
?>
<?php require_once 'includes/header.php'; ?>

<div class="page-header">
  <h2> Ajouter un Client</h2>
  <div class="page-actions">
    <a href="clients.php" class="btn btn-jaune">⬅ Retour liste</a>
    <a href="deconnexion.php" class="btn btn-rouge"> Déconnexion</a>
  </div>
</div>

<?php if ($erreur): ?>
  <div class="alert alert-erreur"> <?php echo $erreur; ?></div>
<?php endif; ?>

<div class="card">
  <form method="POST">
    <div class="form-group">
      <label>Nom *</label>
      <input type="text" name="nom" required value="<?php echo htmlspecialchars($_POST['nom'] ?? ''); ?>"/>
    </div>
    <div class="form-group">
      <label>Prénom *</label>
      <input type="text" name="prenom" required value="<?php echo htmlspecialchars($_POST['prenom'] ?? ''); ?>"/>
    </div>
    <div class="form-group">
      <label>Email</label>
      <input type="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"/>
    </div>
    <div class="form-group">
      <label>Téléphone</label>
      <input type="tel" name="telephone" value="<?php echo htmlspecialchars($_POST['telephone'] ?? ''); ?>"/>
    </div>
    <div class="form-group">
      <label>Adresse</label>
      <input type="text" name="adresse" value="<?php echo htmlspecialchars($_POST['adresse'] ?? ''); ?>"/>
    </div>
    <div style="display:flex; gap:12px; margin-top:10px;">
      <button type="submit" class="btn btn-vert" style="flex:1;"> Ajouter</button>
      <a href="clients.php" class="btn btn-noir" style="flex:1;"> Annuler</a>
    </div>
  </form>
</div>

<?php require_once 'includes/footer.php'; ?>
