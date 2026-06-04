<?php
require_once 'includes/auth_check.php';
require_once 'config/db.php';
$page_title = "Ventes";

$message = '';
if (isset($_GET['msg'])) $message = htmlspecialchars($_GET['msg']);

$stmt = $pdo->query("
    SELECT v.*, 
           CONCAT(c.nom, ' ', c.prenom) AS client_nom,
           CONCAT(u.prenom, ' ', u.nom) AS vendeur_nom
    FROM ventes v
    JOIN clients c ON v.client_id = c.id
    JOIN utilisateurs u ON v.utilisateur_id = u.id
    ORDER BY v.date_vente DESC
");
$ventes = $stmt->fetchAll();
?>
<?php require_once 'includes/header.php'; ?>

<div class="page-header">
  <h2> Liste des Ventes</h2>
  <div class="page-actions">
    <a href="effectuer_vente.php" class="btn btn-vert">Nouvelle vente</a>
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
        <th>Client</th>
        <th>Vendeur</th>
        <th>Montant total (FCFA)</th>
        <th>Statut</th>
        <th>Date de vente</th>
        <th>Détail</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($ventes)): ?>
        <tr><td colspan="7" style="text-align:center; color:#888; padding:24px;">Aucune vente enregistrée.</td></tr>
      <?php else: ?>
        <?php foreach ($ventes as $v): ?>
          <?php
            $statutColor = match($v['statut']) {
              'validee'   => '#2e7d32',
              'annulee'   => '#c62828',
              default     => '#f57f17',
            };
          ?>
          <tr>
            <td><?php echo $v['id']; ?></td>
            <td><?php echo htmlspecialchars($v['client_nom']); ?></td>
            <td><?php echo htmlspecialchars($v['vendeur_nom']); ?></td>
            <td style="font-weight:bold; color:var(--vert-fonce);">
              <?php echo number_format($v['montant_total'], 0, ',', ' '); ?> FCFA
            </td>
            <td>
              <span style="background:<?php echo $statutColor; ?>; color:#fff;
                           padding:3px 12px; border-radius:12px; font-size:0.82rem;">
                <?php echo ucfirst(str_replace('_', ' ', $v['statut'])); ?>
              </span>
            </td>
            <td><?php echo date('d/m/Y H:i', strtotime($v['date_vente'])); ?></td>
            <td><a href="detail_vente.php?id=<?php echo $v['id']; ?>" class="btn btn-vert btn-sm"> Voir</a></td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php require_once 'includes/footer.php'; ?>
