<?php

?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . ' — Ma Plateforme' : 'Ma Plateforme'; ?></title>
  <style>
    :root {
      --vert:        #2e7d32;
      --vert-clair:  #43a047;
      --vert-fonce:  #1b5e20;
      --jaune:       #f9a825;
      --jaune-clair: #fff176;
      --noir:        #1a1a1a;
      --blanc:       #ffffff;
      --gris-clair:  #f4f6f4;
      --gris:        #ccc;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: Arial, sans-serif;
      background: var(--gris-clair);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    header {
      background: var(--vert-fonce);
      border-bottom: 4px solid var(--jaune);
      padding: 10px 24px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      position: sticky;
      top: 0;
      z-index: 100;
      box-shadow: 0 2px 8px rgba(0,0,0,0.3);
    }

    .header-logo {
      width: 80px;
      height: 60px;
      background: rgba(255,255,255,0.12);
      border: 2px dashed var(--jaune);
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--jaune-clair);
      font-size: 10px;
      text-align: center;
      line-height: 1.3;
    }

    .header-title {
      text-align: center;
      flex: 1;
      padding: 0 16px;
    }

    .header-title h1 {
      color: var(--blanc);
      font-size: 1.3rem;
      font-weight: bold;
      letter-spacing: 1px;
      text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
    }

    .header-title span {
      color: var(--jaune);
      display: block;
      font-size: 0.78rem;
      margin-top: 2px;
    }
    main {
      flex: 1;
      padding: 32px 24px;
      max-width: 1100px;
      margin: 0 auto;
      width: 100%;
    }
    .btn {
      display: inline-block;
      padding: 10px 22px;
      border: none;
      border-radius: 6px;
      font-size: 0.95rem;
      font-weight: bold;
      cursor: pointer;
      text-decoration: none;
      text-align: center;
      transition: background 0.2s, transform 0.1s;
    }
    .btn:hover { transform: translateY(-1px); }

    .btn-vert      { background: var(--vert); color: var(--blanc); }
    .btn-vert:hover { background: var(--vert-clair); }

    .btn-jaune      { background: var(--jaune); color: var(--noir); }
    .btn-jaune:hover { background: #fbc02d; }

    .btn-noir      { background: var(--noir); color: var(--blanc); }
    .btn-noir:hover { background: #333; }

    .btn-rouge      { background: #c62828; color: var(--blanc); }
    .btn-rouge:hover { background: #b71c1c; }

    .btn-sm { padding: 6px 14px; font-size: 0.82rem; }
    .table-wrapper {
      overflow-x: auto;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: var(--blanc);
    }
    thead tr { background: var(--vert); color: var(--blanc); }
    th, td { padding: 12px 14px; text-align: left; border-bottom: 1px solid #e0e0e0; }
    tbody tr:nth-child(even) { background: #f1f8f1; }
    tbody tr:hover { background: var(--jaune-clair); }

    .form-group { margin-bottom: 16px; }
    .form-group label { display: block; margin-bottom: 5px; font-weight: bold; color: var(--vert-fonce); }
    .form-group input,
    .form-group select,
    .form-group textarea {
      width: 100%;
      padding: 10px;
      border: 1px solid var(--gris);
      border-radius: 6px;
      font-size: 0.95rem;
    }
    .form-group input:focus,
    .form-group select:focus { outline: none; border-color: var(--vert); box-shadow: 0 0 0 2px rgba(46,125,50,0.2); }
    .alert {
      padding: 12px 16px;
      border-radius: 6px;
      margin-bottom: 18px;
      font-weight: bold;
    }
    .alert-succes { background: #e8f5e9; color: var(--vert-fonce); border-left: 4px solid var(--vert); }
    .alert-erreur { background: #ffebee; color: #c62828; border-left: 4px solid #c62828; }
    .page-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 24px;
      flex-wrap: wrap;
      gap: 10px;
    }
    .page-header h2 {
      color: var(--vert-fonce);
      font-size: 1.4rem;
      border-left: 5px solid var(--jaune);
      padding-left: 12px;
    }
    .page-actions { display: flex; gap: 10px; flex-wrap: wrap; }
    .card {
      background: var(--blanc);
      border-radius: 10px;
      padding: 28px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      max-width: 600px;
      margin: 0 auto;
    }
    .card h2 { color: var(--vert-fonce); margin-bottom: 20px; text-align: center; }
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
    <h1>BIENVENUE SUR MA PLATEFORME</h1>
    <?php if (isset($_SESSION['utilisateur_nom'])): ?>
      <span>Connecté : <?php echo htmlspecialchars($_SESSION['utilisateur_prenom'] . ' ' . $_SESSION['utilisateur_nom']); ?></span>
    <?php endif; ?>
  </div>
  <div class="header-logo">
    <img src="images/logo_droit.jpg" alt="Logo droit">
  </div>
</header>

<main>
