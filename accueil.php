<?php
require_once 'includes/auth_check.php';
require_once 'config/db.php';
$page_title = "Accueil";
?>
<?php require_once 'includes/header.php'; ?>

<style>
  .accueil-wrapper {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 16px;
    max-width: 420px;
    margin: 0 auto;
    padding-top: 10px;
  }
  .accueil-wrapper h2 {
    color: var(--vert-fonce);
    font-size: 1.4rem;
    border-left: 5px solid var(--jaune);
    padding-left: 12px;
    align-self: flex-start;
    width: 100%;
    margin-bottom: 8px;
  }
  .menu-btn {
    display: flex;
    align-items: center;
    gap: 14px;
    width: 100%;
    padding: 16px 22px;
    border: none;
    border-radius: 10px;
    font-size: 1rem;
    font-weight: bold;
    cursor: pointer;
    text-decoration: none;
    transition: transform 0.15s, box-shadow 0.15s;
    box-shadow: 0 3px 8px rgba(0,0,0,0.12);
  }
  .menu-btn:hover { transform: translateX(6px); box-shadow: 0 5px 14px rgba(0,0,0,0.18); }
  .menu-btn .icone { font-size: 1.4rem; }

  .btn-utilisateurs { background: var(--vert); color: var(--blanc); }
  .btn-articles     { background: var(--vert-clair); color: var(--blanc); }
  .btn-clients      { background: var(--jaune); color: var(--noir); }
  .btn-ventes       { background: #f57f17; color: var(--blanc); }
  .btn-new-vente    { background: var(--noir); color: var(--blanc); border: 2px solid var(--jaune); }
  .btn-deconnexion  { background: #c62828; color: var(--blanc); margin-top: 14px; }

  .user-info {
    background: var(--blanc);
    border-radius: 10px;
    padding: 14px 20px;
    width: 100%;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    border-left: 5px solid var(--jaune);
    margin-bottom: 8px;
    font-size: 0.9rem;
    color: #444;
  }
  .user-info strong { color: var(--vert-fonce); }
</style>

<div class="accueil-wrapper">

  <div class="user-info">
     Bienvenue, <strong><?php echo htmlspecialchars($_SESSION['utilisateur_prenom'] . ' ' . $_SESSION['utilisateur_nom']); ?></strong>
    &nbsp;|&nbsp; <?php echo htmlspecialchars($_SESSION['utilisateur_email']); ?>
  </div>

  <h2>📋 Menu Principal</h2>

  <a href="users.php" class="menu-btn btn-utilisateurs">
    <span class="icone"></span> Liste des Utilisateurs
  </a>

  <a href="articles.php" class="menu-btn btn-articles">
    <span class="icone"></span> Liste des Articles
  </a>

  <a href="clients.php" class="menu-btn btn-clients">
    <span class="icone"></span> Liste des Clients
  </a>

  <a href="ventes.php" class="menu-btn btn-ventes">
    <span class="icone"></span> Liste des Ventes
  </a>

  <a href="effectuer_vente.php" class="menu-btn btn-new-vente">
    <span class="icone"></span> Effectuer une Vente
  </a>

  <a href="deconnexion.php" class="menu-btn btn-deconnexion">
    <span class="icone"></span> Se Déconnecter
  </a>

</div>

<?php require_once 'includes/footer.php'; ?>
