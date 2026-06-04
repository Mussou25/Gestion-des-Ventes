<?php
require_once 'includes/auth_check.php';
require_once 'config/db.php';
$page_title = "Clients";

$message = '';
if (isset($_GET['msg'])) $message = htmlspecialchars($_GET['msg']);

$stmt = $pdo->query("SELECT * FROM clients ORDER BY date_creation DESC");
$clients = $stmt->fetchAll();
?>
<?php require_once 'includes/header.php'; ?>

<div class="page-header">
  <h2>Liste des Clients</h2>
  <div class="page-actions">
    <a href="ajouter_client.php" class="btn btn-vert">Ajouter un client</a>
    <a href="accueil.php" class="btn btn-jaune">Accueil</a>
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
        <th>Nom</th>
        <th>Prénom</th>
        <th>Email</th>
        <th>Téléphone</th>
        <th>Adresse</th>
        <th>Date ajout</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($clients)): ?>
        <tr><td colspan="7" style="text-align:center; color:#888; padding:24px;">Aucun client enregistré.</td></tr>
      <?php else: ?>
        <?php foreach ($clients as $c): ?>
          <tr>
            <td><?php echo $c['id']; ?></td>
            <td><?php echo htmlspecialchars($c['nom']); ?></td>
            <td><?php echo htmlspecialchars($c['prenom']); ?></td>
            <td><?php echo htmlspecialchars($c['email'] ?: '—'); ?></td>
            <td><?php echo htmlspecialchars($c['telephone'] ?: '—'); ?></td>
            <td><?php echo htmlspecialchars($c['adresse'] ?: '—'); ?></td>
            <td><?php echo date('d/m/Y', strtotime($c['date_creation'])); ?></td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php require_once 'includes/footer.php'; ?>
