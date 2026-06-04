<?php
session_start();
if (isset($_SESSION['utilisateur_id']) && !empty($_SESSION['utilisateur_id'])) {
    header("Location: accueil.php");
    exit();
}

$erreur = '';
if (isset($_GET['erreur'])) {
    $erreur = htmlspecialchars($_GET['erreur']);
}
$succes = '';
if (isset($_GET['succes'])) {
    $succes = htmlspecialchars($_GET['succes']);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Connexion — Ma Plateforme</title>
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
      letter-spacing: 1px; text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
      text-align: center;
    }
    .login-container {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 30px 16px;
    }

    .login-card {
      background: var(--blanc);
      border-radius: 14px;
      padding: 40px 36px;
      width: 100%;
      max-width: 420px;
      box-shadow: 0 8px 30px rgba(0,0,0,0.25);
    }

    .login-card h2 {
      text-align: center;
      color: var(--vert-fonce);
      margin-bottom: 6px;
      font-size: 1.5rem;
    }
    .login-card p.sous-titre {
      text-align: center;
      color: #777;
      margin-bottom: 28px;
      font-size: 0.9rem;
    }

    .form-group { margin-bottom: 18px; }
    .form-group label { display: block; margin-bottom: 6px; font-weight: bold; color: var(--vert-fonce); font-size: 0.9rem; }
    .form-group input {
      width: 100%; padding: 12px;
      border: 2px solid #ccc; border-radius: 7px;
      font-size: 0.95rem; transition: border 0.2s;
    }
    .form-group input:focus { outline: none; border-color: var(--vert); }

    .btn-group {
      display: flex;
      gap: 12px;
      margin-top: 24px;
    }
    .btn {
      flex: 1; padding: 13px;
      border: none; border-radius: 7px;
      font-size: 0.95rem; font-weight: bold;
      cursor: pointer; text-align: center;
      text-decoration: none;
      display: flex; align-items: center; justify-content: center;
      transition: background 0.2s, transform 0.1s;
    }
    .btn:hover { transform: translateY(-1px); }
    .btn-vert      { background: var(--vert); color: var(--blanc); }
    .btn-vert:hover { background: var(--vert-clair); }
    .btn-jaune      { background: var(--jaune); color: var(--noir); }
    .btn-jaune:hover { background: #fbc02d; }

    .alert {
      padding: 11px 14px; border-radius: 7px;
      margin-bottom: 18px; font-size: 0.9rem; font-weight: bold;
    }
    .alert-erreur { background: #ffebee; color: #c62828; border-left: 4px solid #c62828; }
    .alert-succes { background: #e8f5e9; color: var(--vert-fonce); border-left: 4px solid var(--vert); }

    /* Bloc démo */
    .demo-box {
      background: #e8f5e9;
      border: 1px solid #a5d6a7;
      border-left: 4px solid var(--vert);
      border-radius: 8px;
      padding: 14px 18px;
      margin-top: 22px;
    }
    .demo-box .demo-titre {
      font-weight: bold;
      color: var(--vert-fonce);
      margin-bottom: 10px;
      font-size: 0.92rem;
    }
    .demo-box .role {
      font-weight: bold;
      color: var(--vert);
      font-size: 0.88rem;
      margin-top: 6px;
      margin-bottom: 2px;
    }
    .demo-box .identifiant {
      color: #374151;
      font-size: 0.88rem;
    }

    footer {
      background: rgba(0,0,0,0.3);
      color: var(--blanc);
      text-align: center;
      padding: 12px;
      border-top: 4px solid var(--jaune);
      font-size: 0.82rem;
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
  <div class="header-title">
    <h1>BIENVENUE DANS MA PLATEFORME</h1>
  </div>
  <div class="header-logo">
    <img src="images/logo_droit.jpg" alt="Logo droit">
  </div>
</header>

<div class="login-container">
  <div class="login-card">
    <h2> Connexion</h2>
    <p class="sous-titre">Entrez vos identifiants pour accéder à votre espace</p>

    <?php if ($erreur): ?>
      <div class="alert alert-erreur"> <?php echo $erreur; ?></div>
    <?php endif; ?>
    <?php if ($succes): ?>
      <div class="alert alert-succes"> <?php echo $succes; ?></div>
    <?php endif; ?>

    <form method="POST" action="traitement_connexion.php">
      <div class="form-group">
        <label for="email">Adresse e-mail</label>
        <input type="email" id="email" name="email" placeholder="exemple@email.com" required/>
      </div>
      <div class="form-group">
        <label for="motdepasse">Mot de passe</label>
        <input type="password" id="motdepasse" name="motdepasse" placeholder="Votre mot de passe" required/>
      </div>

      <div class="btn-group">
        <button type="submit" class="btn btn-vert"> Se connecter</button>
        <a href="inscription.php" class="btn btn-jaune"> S'inscrire</a>
      </div>
    </form>

    <!-- Bloc identifiants de démonstration -->
    <div class="demo-box">
      <p class="demo-titre">Identifiants de démonstration :</p>
      <p class="role">Admin :</p>
      <p class="identifiant">admin@plateforme.com &nbsp;/&nbsp; password</p>
    </div>

  </div>
</div>

<footer>&copy; <?php echo date('Y'); ?> — Ma Plateforme &nbsp;|&nbsp; Tous droits réservés</footer>
</body>
</html>