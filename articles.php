<?php
require_once 'includes/auth_check.php';
require_once 'config/db.php';
$page_title = "Articles";

$message = '';
if (isset($_GET['msg'])) $message = htmlspecialchars($_GET['msg']);

$stmt = $pdo->query("SELECT * FROM articles ORDER BY date_creation DESC");
$articles = $stmt->fetchAll();
?>
<?php require_once 'includes/header.php'; ?>

<div class="page-header">
  <h2> Liste des Articles</h2>
  <div class="page-actions">
    <a href="ajouter_article.php" class="btn btn-vert"> Ajouter un article</a>
    <a href="accueil.php" class="btn btn-jaune"> Accueil</a>
    <a href="deconnexion.php" class="btn btn-rouge"> Déconnexion</a>
  </div>
</div>

<?php if ($message): ?>
  <div class="alert alert-succes"> <?php echo $message; ?></div>
<?php endif; ?>

<div class="table-wrapper">
  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>Désignation</th>
        <th>Description</th>
        <th>Prix unitaire (FCFA)</th>
        <th>Stock</th>
        <th>Date ajout</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($articles)): ?>
        <tr><td colspan="6" style="text-align:center; color:#888; padding:24px;">Aucun article enregistré.</td></tr>
      <?php else: ?>
        <?php foreach ($articles as $a): ?>
          <tr>
            <td><?php echo $a['id']; ?></td>
            <td><?php echo htmlspecialchars($a['designation']); ?></td>
            <td><?php echo htmlspecialchars($a['description'] ?: '—'); ?></td>
            <td style="font-weight:bold; color:var(--vert-fonce);">
              <?php echo number_format($a['prix_unitaire'], 0, ',', ' '); ?> FCFA
            </td>
            <td>
              <span style="background:<?php echo $a['stock'] <= 5 ? '#c62828' : 'var(--vert)'; ?>;
                           color:#fff; padding:3px 10px; border-radius:12px; font-size:0.85rem;">
                <?php echo $a['stock']; ?>
              </span>
            </td>
            <td><?php echo date('d/m/Y', strtotime($a['date_creation'])); ?></td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php require_once 'includes/footer.php'; ?>
