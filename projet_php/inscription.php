<?php
session_start();

if (isset($_SESSION['utilisateur_id'])) {
    header("Location: accueil.php");
    exit();
}

$erreur = '';
$ancien = []; 
if (isset($_GET['erreur'])) {
    $erreur = htmlspecialchars($_GET['erreur']);
}

if (isset($_SESSION['form_data'])) {
    $ancien = $_SESSION['form_data'];
    unset($_SESSION['form_data']);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Inscription — Ma Plateforme</title>
  <style>
    :root {
      --vert:        #2e7d32;
      --vert-clair:  #43a047;
      --vert-fonce:  #1b5e20;
      --jaune:       #f9a825;
      --jaune-clair: #fff176;
      --noir:        #1a1a1a;
      --blanc:       #ffffff;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, var(--vert-fonce) 0%, var(--vert) 60%, var(--jaune) 100%);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    header {
      background: rgba(0,0,0,0.3);
      border-bottom: 4px solid var(--jaune);
      padding: 10px 24px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .header-logo {
      width: 80px; height: 60px;
      background: rgba(255,255,255,0.12);
      border: 2px dashed var(--jaune);
      border-radius: 8px;
      display: flex; align-items: center; justify-content: center;
      color: var(--jaune-clair); font-size: 10px; text-align: center;
    }
    .header-title h1 {
      color: var(--blanc); font-size: 1.3rem; font-weight: bold;
      letter-spacing: 1px; text-align: center;
    }

    .inscr-container {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 30px 16px;
    }

    .inscr-card {
      background: var(--blanc);
      border-radius: 14px;
      padding: 36px;
      width: 100%;
      max-width: 520px;
      box-shadow: 0 8px 30px rgba(0,0,0,0.25);
    }
    .inscr-card h2 { text-align: center; color: var(--vert-fonce); margin-bottom: 6px; font-size: 1.5rem; }
    .inscr-card p.sous-titre { text-align: center; color: #777; margin-bottom: 24px; font-size: 0.88rem; }

    .form-row {
      display: flex;
      gap: 14px;
    }
    .form-row .form-group { flex: 1; }

    .form-group { margin-bottom: 15px; }
    .form-group label { display: block; margin-bottom: 5px; font-weight: bold; color: var(--vert-fonce); font-size: 0.88rem; }
    .form-group input {
      width: 100%; padding: 10px 12px;
      border: 2px solid #ccc; border-radius: 7px;
      font-size: 0.93rem; transition: border 0.2s;
    }
    .form-group input:focus { outline: none; border-color: var(--vert); }

    .mdp-info { font-size: 0.78rem; color: #888; margin-top: 4px; }

    .btn-group { display: flex; gap: 12px; margin-top: 22px; }
    .btn {
      flex: 1; padding: 13px; border: none; border-radius: 7px;
      font-size: 0.93rem; font-weight: bold; cursor: pointer;
      text-align: center; text-decoration: none;
      display: flex; align-items: center; justify-content: center;
      transition: background 0.2s, transform 0.1s;
    }
    .btn:hover { transform: translateY(-1px); }
    .btn-vert       { background: var(--vert); color: var(--blanc); }
    .btn-vert:hover  { background: var(--vert-clair); }
    .btn-noir       { background: var(--noir); color: var(--blanc); }
    .btn-noir:hover  { background: #333; }

    .alert { padding: 11px 14px; border-radius: 7px; margin-bottom: 16px; font-size: 0.9rem; font-weight: bold; }
    .alert-erreur { background: #ffebee; color: #c62828; border-left: 4px solid #c62828; }

    footer {
      background: rgba(0,0,0,0.3); color: var(--blanc);
      text-align: center; padding: 12px;
      border-top: 4px solid var(--jaune); font-size: 0.82rem;
    }
     .header-logo img {
  width: 100%;
  height: 100%;
  object-fit: contain;
}
  </style>
</head>
<body>

<header>
  <div class="header-logo">
    <img src="images/logo_gauche.png" alt="Logo gauche">
  </div>
  <div class="header-title"><h1>BIENVENUE DANS MA PLATEFORME</h1></div>
  <div class="header-logo">
    <img src="images/logo_droit.jpg" alt="Logo droit">
  </div>  
</header>

<div class="inscr-container">
  <div class="inscr-card">
    <h2> Inscription</h2>
    <p class="sous-titre">Créez votre compte pour accéder à la plateforme</p>

    <?php if ($erreur): ?>
      <div class="alert alert-erreur"> <?php echo $erreur; ?></div>
    <?php endif; ?>

    <form method="POST" action="traitement_inscription.php">

      <div class="form-row">
        <div class="form-group">
          <label for="nom">Nom *</label>
          <input type="text" id="nom" name="nom" placeholder="Votre nom" required
                 value="<?php echo htmlspecialchars($ancien['nom'] ?? ''); ?>"/>
        </div>
        <div class="form-group">
          <label for="prenom">Prénom *</label>
          <input type="text" id="prenom" name="prenom" placeholder="Votre prénom" required
                 value="<?php echo htmlspecialchars($ancien['prenom'] ?? ''); ?>"/>
        </div>
      </div>

      <div class="form-group">
        <label for="email">Adresse e-mail *</label>
        <input type="email" id="email" name="email" placeholder="exemple@email.com" required
               value="<?php echo htmlspecialchars($ancien['email'] ?? ''); ?>"/>
      </div>

      <div class="form-group">
        <label for="telephone">Téléphone</label>
        <input type="tel" id="telephone" name="telephone" placeholder="+229 97 000 000"
               value="<?php echo htmlspecialchars($ancien['telephone'] ?? ''); ?>"/>
      </div>

      <div class="form-group">
        <label for="adresse">Adresse</label>
        <input type="text" id="adresse" name="adresse" placeholder="Votre adresse"
               value="<?php echo htmlspecialchars($ancien['adresse'] ?? ''); ?>"/>
      </div>

      <div class="form-group">
        <label for="mot_de_passe">Mot de passe *</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" placeholder="Minimum 6 caractères" required/>
        <p class="mdp-info">Au moins 6 caractères</p>
      </div>

      <div class="form-group">
        <label for="confirmer_mdp">Confirmer le mot de passe *</label>
        <input type="password" id="confirmer_mdp" name="confirmer_mdp" placeholder="Répétez le mot de passe" required/>
      </div>

      <div class="btn-group">
        <button type="submit" class="btn btn-vert"> Créer mon compte</button>
        <a href="login.php" class="btn btn-noir"> Retour connexion</a>
      </div>

    </form>
  </div>
</div>

<footer>&copy; <?php echo date('Y'); ?> — Ma Plateforme &nbsp;|&nbsp; Tous droits réservés</footer>
</body>
</html>
