<?php
require_once 'includes/auth_check.php';
require_once 'config/db.php';
$page_title = "Détail de la vente";

$id = intval($_GET['id'] ?? 0);
if (!$id) { header("Location: ventes.php"); exit(); }

$stmt = $pdo->prepare("
    SELECT v.*, 
           CONCAT(c.nom, ' ', c.prenom) AS client_nom, c.email AS client_email, c.telephone AS client_tel,
           CONCAT(u.prenom, ' ', u.nom) AS vendeur_nom
    FROM ventes v
    JOIN clients c ON v.client_id = c.id
    JOIN utilisateurs u ON v.utilisateur_id = u.id
    WHERE v.id = ?
");
$stmt->execute([$id]);
$vente = $stmt->fetch();
if (!$vente) { header("Location: ventes.php"); exit(); }

$stmt2 = $pdo->prepare("
    SELECT dv.*, a.designation
    FROM detail_ventes dv
    JOIN articles a ON dv.article_id = a.id
    WHERE dv.vente_id = ?
");
$stmt2->execute([$id]);
$lignes = $stmt2->fetchAll();
?>
<?php require_once 'includes/header.php'; ?>

<div class="page-header">
  <h2> Détail de la Vente #<?php echo $vente['id']; ?></h2>
  <div class="page-actions">
    <a href="ventes.php" class="btn btn-jaune">⬅ Retour liste</a>
    <a href="deconnexion.php" class="btn btn-rouge">Déconnexion</a>
  </div>
</div>

<div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:24px;">

  <div class="card" style="max-width:100%;">
    <h2 style="font-size:1rem; text-align:left;"> Client</h2>
    <p style="margin-top:10px;"><strong><?php echo htmlspecialchars($vente['client_nom']); ?></strong></p>
    <p style="color:#555;"><?php echo htmlspecialchars($vente['client_email'] ?: '—'); ?></p>
    <p style="color:#555;"><?php echo htmlspecialchars($vente['client_tel'] ?: '—'); ?></p>
  </div>

  <div class="card" style="max-width:100%;">
    <h2 style="font-size:1rem; text-align:left;"> Infos vente</h2>
    <p style="margin-top:10px;">Vendeur : <strong><?php echo htmlspecialchars($vente['vendeur_nom']); ?></strong></p>
    <p>Date : <strong><?php echo date('d/m/Y à H:i', strtotime($vente['date_vente'])); ?></strong></p>
    <p>Statut :
      <span style="background:<?php echo $vente['statut']==='validee' ? 'var(--vert)' : '#c62828'; ?>;
                   color:#fff; padding:2px 10px; border-radius:10px; font-size:0.85rem;">
        <?php echo ucfirst(str_replace('_', ' ', $vente['statut'])); ?>
      </span>
    </p>
  </div>

</div>

<div class="table-wrapper">
  <table>
    <thead>
      <tr>
        <th>Article</th>
        <th>Prix unitaire</th>
        <th>Quantité</th>
        <th>Sous-total</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($lignes as $l): ?>
        <tr>
          <td><?php echo htmlspecialchars($l['designation']); ?></td>
          <td><?php echo number_format($l['prix_unitaire'], 0, ',', ' '); ?> FCFA</td>
          <td><?php echo $l['quantite']; ?></td>
          <td><strong><?php echo number_format($l['sous_total'], 0, ',', ' '); ?> FCFA</strong></td>
        </tr>
      <?php endforeach; ?>
      <tr style="background: var(--vert); color:#fff;">
        <td colspan="3" style="text-align:right; font-weight:bold;">TOTAL</td>
        <td style="font-weight:bold; font-size:1.1rem;">
          <?php echo number_format($vente['montant_total'], 0, ',', ' '); ?> FCFA
        </td>
      </tr>
    </tbody>
  </table>
</div>

<?php require_once 'includes/footer.php'; ?>
