<?php
require_once 'includes/auth_check.php';
require_once 'config/db.php';
$page_title = "Ajouter un article";

$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $designation = trim($_POST['designation'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $prix        = floatval($_POST['prix_unitaire'] ?? 0);
    $stock       = intval($_POST['stock'] ?? 0);

    if (empty($designation) || $prix <= 0) {
        $erreur = "La désignation et un prix valide sont obligatoires.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO articles (designation, description, prix_unitaire, stock) VALUES (?,?,?,?)");
        $stmt->execute([$designation, $description, $prix, $stock]);
        header("Location: articles.php?msg=" . urlencode("Article ajouté avec succès."));
        exit();
    }
}
?>
<?php require_once 'includes/header.php'; ?>

<div class="page-header">
  <h2> Ajouter un Article</h2>
  <div class="page-actions">
    <a href="articles.php" class="btn btn-jaune">⬅ Retour liste</a>
    <a href="deconnexion.php" class="btn btn-rouge"> Déconnexion</a>
  </div>
</div>

<?php if ($erreur): ?>
  <div class="alert alert-erreur"> <?php echo $erreur; ?></div>
<?php endif; ?>

<div class="card">
  <form method="POST">
    <div class="form-group">
      <label>Désignation *</label>
      <input type="text" name="designation" required value="<?php echo htmlspecialchars($_POST['designation'] ?? ''); ?>" placeholder="Nom de l'article"/>
    </div>
    <div class="form-group">
      <label>Description</label>
      <textarea name="description" rows="3" style="width:100%;padding:10px;border:1px solid #ccc;border-radius:6px;"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
    </div>
    <div class="form-group">
      <label>Prix unitaire (FCFA) *</label>
      <input type="number" name="prix_unitaire" required min="0" step="0.01"
             value="<?php echo htmlspecialchars($_POST['prix_unitaire'] ?? ''); ?>" placeholder="0"/>
    </div>
    <div class="form-group">
      <label>Stock initial</label>
      <input type="number" name="stock" min="0"
             value="<?php echo htmlspecialchars($_POST['stock'] ?? '0'); ?>"/>
    </div>
    <div style="display:flex; gap:12px; margin-top:10px;">
      <button type="submit" class="btn btn-vert" style="flex:1;"> Ajouter</button>
      <a href="articles.php" class="btn btn-noir" style="flex:1;"> Annuler</a>
    </div>
  </form>
</div>

<?php require_once 'includes/footer.php'; ?>
