<?php
require_once 'includes/auth_check.php';
require_once 'config/db.php';
$page_title = "Utilisateurs";

$message = '';
if (isset($_GET['msg'])) $message = htmlspecialchars($_GET['msg']);
if (isset($_GET['erreur'])) $erreur = htmlspecialchars($_GET['erreur']);


$stmt = $pdo->query("SELECT u.*, 
    (SELECT MAX(c.date_connexion) FROM connexions c WHERE c.utilisateur_id = u.id) AS derniere_connexion
    FROM utilisateurs u ORDER BY u.date_creation DESC");
$utilisateurs = $stmt->fetchAll();
?>
<?php require_once 'includes/header.php'; ?>

<div class="page-header">
  <h2>👥 Liste des Utilisateurs</h2>
  <div class="page-actions">
    <a href="ajouter_user.php" class="btn btn-vert"> Ajouter un utilisateur</a>
    <a href="accueil.php" class="btn btn-jaune"> Accueil</a>
    <a href="deconnexion.php" class="btn btn-rouge"> Déconnexion</a>
  </div>
</div>

<?php if ($message): ?>
  <div class="alert alert-succes"> <?php echo $message; ?></div>
<?php endif; ?>
<?php if (isset($erreur)): ?>
  <div class="alert alert-erreur"><?php echo $erreur; ?></div>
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
        <th>Rôle</th>
        <th>Dernière connexion</th>
        <th>Date création</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($utilisateurs)): ?>
        <tr><td colspan="8" style="text-align:center; color:#888; padding:24px;">Aucun utilisateur trouvé.</td></tr>
      <?php else: ?>
        <?php foreach ($utilisateurs as $u): ?>
          <tr>
            <td><?php echo $u['id']; ?></td>
            <td><?php echo htmlspecialchars($u['nom']); ?></td>
            <td><?php echo htmlspecialchars($u['prenom']); ?></td>
            <td><?php echo htmlspecialchars($u['email']); ?></td>
            <td><?php echo htmlspecialchars($u['telephone'] ?: '—'); ?></td>
            <td>
              <span style="background:<?php echo $u['role'] === 'admin' ? '#1b5e20' : '#2e7d32'; ?>;
                           color:#fff; padding:3px 10px; border-radius:12px; font-size:0.8rem;">
                <?php echo ucfirst($u['role']); ?>
              </span>
            </td>
            <td><?php echo $u['derniere_connexion'] ? date('d/m/Y H:i', strtotime($u['derniere_connexion'])) : '—'; ?></td>
            <td><?php echo date('d/m/Y', strtotime($u['date_creation'])); ?></td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php require_once 'includes/footer.php'; ?>
