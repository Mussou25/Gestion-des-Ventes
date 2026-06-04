<?php
require_once 'includes/auth_check.php';
require_once 'config/db.php';
$page_title = "Effectuer une vente";

$erreur = '';


$clients  = $pdo->query("SELECT * FROM clients ORDER BY nom")->fetchAll();
$articles = $pdo->query("SELECT * FROM articles WHERE stock > 0 ORDER BY designation")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $client_id   = intval($_POST['client_id'] ?? 0);
    $article_ids = $_POST['article_id'] ?? [];
    $quantites   = $_POST['quantite'] ?? [];

    if (!$client_id) {
        $erreur = "Veuillez sélectionner un client.";
    } elseif (empty($article_ids)) {
        $erreur = "Veuillez ajouter au moins un article.";
    } else {
        try {
            $pdo->beginTransaction();

            $montant_total = 0;

         
            $lignes = [];
            foreach ($article_ids as $i => $art_id) {
                $art_id = intval($art_id);
                $qte    = intval($quantites[$i] ?? 1);
                if ($qte <= 0) continue;

                $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
                $stmt->execute([$art_id]);
                $article = $stmt->fetch();

                if (!$article) continue;
                if ($article['stock'] < $qte) {
                    throw new Exception("Stock insuffisant pour « {$article['designation']} » (stock disponible : {$article['stock']}).");
                }

                $sous_total    = $article['prix_unitaire'] * $qte;
                $montant_total += $sous_total;
                $lignes[]      = ['art_id' => $art_id, 'qte' => $qte, 'prix' => $article['prix_unitaire']];
            }

            if (empty($lignes)) throw new Exception("Aucun article valide sélectionné.");

          
            $stmt = $pdo->prepare("INSERT INTO ventes (client_id, utilisateur_id, montant_total) VALUES (?,?,?)");
            $stmt->execute([$client_id, $_SESSION['utilisateur_id'], $montant_total]);
            $vente_id = $pdo->lastInsertId();

          
            foreach ($lignes as $ligne) {
                $stmt = $pdo->prepare("INSERT INTO detail_ventes (vente_id, article_id, quantite, prix_unitaire) VALUES (?,?,?,?)");
                $stmt->execute([$vente_id, $ligne['art_id'], $ligne['qte'], $ligne['prix']]);

                $stmt = $pdo->prepare("UPDATE articles SET stock = stock - ? WHERE id = ?");
                $stmt->execute([$ligne['qte'], $ligne['art_id']]);
            }

            $pdo->commit();
            header("Location: ventes.php?msg=" . urlencode("Vente #$vente_id enregistrée avec succès !"));
            exit();

        } catch (Exception $e) {
            $pdo->rollBack();
            $erreur = $e->getMessage();
        }
    }
}
?>
<?php require_once 'includes/header.php'; ?>

<style>
  .vente-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
    align-items: start;
  }
  @media(max-width:700px) { .vente-grid { grid-template-columns: 1fr; } }

  .lignes-vente { margin-top: 20px; }
  .ligne-article {
    display: flex; gap: 10px; align-items: center;
    background: #f9fbe7; border: 1px solid #ddd;
    border-radius: 8px; padding: 10px 14px; margin-bottom: 10px;
  }
  .ligne-article select { flex: 2; }
  .ligne-article input  { flex: 1; width: 80px; }
  .btn-supprimer-ligne {
    background: #c62828; color: #fff; border: none;
    border-radius: 6px; padding: 6px 12px; cursor: pointer; font-size: 1rem;
  }
  #btn-ajouter-ligne {
    background: var(--vert-clair); color: #fff; border: none;
    border-radius: 8px; padding: 10px 18px; cursor: pointer;
    font-weight: bold; margin-top: 8px;
  }
</style>

<div class="page-header">
  <h2>🛒 Effectuer une Vente</h2>
  <div class="page-actions">
    <a href="ventes.php" class="btn btn-jaune">⬅ Retour liste</a>
    <a href="accueil.php" class="btn btn-noir"> Accueil</a>
    <a href="deconnexion.php" class="btn btn-rouge"> Déconnexion</a>
  </div>
</div>

<?php if ($erreur): ?>
  <div class="alert alert-erreur"> <?php echo htmlspecialchars($erreur); ?></div>
<?php endif; ?>

<form method="POST" id="formVente">

  <div class="vente-grid">

  
    <div class="card" style="max-width:100%;">
      <h2 style="text-align:left; font-size:1.1rem; margin-bottom:16px;">👤 Client</h2>
      <div class="form-group">
        <label>Sélectionner le client *</label>
        <select name="client_id" required>
          <option value="">-- Choisir un client --</option>
          <?php foreach ($clients as $c): ?>
            <option value="<?php echo $c['id']; ?>"
              <?php echo (isset($_POST['client_id']) && $_POST['client_id'] == $c['id']) ? 'selected' : ''; ?>>
              <?php echo htmlspecialchars($c['nom'] . ' ' . $c['prenom']); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <p style="font-size:0.85rem; color:#777;">
        Client non listé ? <a href="ajouter_client.php" target="_blank" style="color:var(--vert);">Ajouter un client</a>
      </p>
    </div>

   
    <div class="card" style="max-width:100%; background:#f1f8e9;">
      <h2 style="text-align:left; font-size:1.1rem; margin-bottom:16px;"> Vendeur</h2>
      <p><strong><?php echo htmlspecialchars($_SESSION['utilisateur_prenom'] . ' ' . $_SESSION['utilisateur_nom']); ?></strong></p>
      <p style="color:#555; font-size:0.9rem;"><?php echo htmlspecialchars($_SESSION['utilisateur_email']); ?></p>
      <p style="color:#555; font-size:0.9rem; margin-top:8px;"> <?php echo date('d/m/Y à H:i'); ?></p>
    </div>

  </div>

 
  <div class="card" style="max-width:100%; margin-top:24px;">
    <h2 style="text-align:left; font-size:1.1rem; margin-bottom:16px;"> Articles commandés</h2>

    <div class="lignes-vente" id="lignes-container">
     
      <div class="ligne-article">
        <select name="article_id[]" required>
          <option value="">-- Choisir un article --</option>
          <?php foreach ($articles as $a): ?>
            <option value="<?php echo $a['id']; ?>" data-prix="<?php echo $a['prix_unitaire']; ?>">
              <?php echo htmlspecialchars($a['designation']); ?> 
              (<?php echo number_format($a['prix_unitaire'], 0, ',', ' '); ?> FCFA — stock: <?php echo $a['stock']; ?>)
            </option>
          <?php endforeach; ?>
        </select>
        <input type="number" name="quantite[]" value="1" min="1" placeholder="Qté" required/>
        <button type="button" class="btn-supprimer-ligne" onclick="supprimerLigne(this)"></button>
      </div>
    </div>

    <button type="button" id="btn-ajouter-ligne"> Ajouter un article</button>
  </div>

  <div style="display:flex; gap:14px; margin-top:24px; max-width:500px;">
    <button type="submit" class="btn btn-vert" style="flex:2;"> Valider la vente</button>
    <a href="ventes.php" class="btn btn-noir" style="flex:1;">Annuler</a>
  </div>

</form>

<script>

const articlesOptions = `<?php foreach ($articles as $a): ?><option value="<?php echo $a['id']; ?>" data-prix="<?php echo $a['prix_unitaire']; ?>"><?php echo htmlspecialchars($a['designation']); ?> (<?php echo number_format($a['prix_unitaire'], 0, ',', ' '); ?> FCFA — stock: <?php echo $a['stock']; ?>)</option><?php endforeach; ?>`;

document.getElementById('btn-ajouter-ligne').addEventListener('click', function () {
  const container = document.getElementById('lignes-container');
  const div = document.createElement('div');
  div.className = 'ligne-article';
  div.innerHTML = `
    <select name="article_id[]" required>
      <option value="">-- Choisir un article --</option>
      ${articlesOptions}
    </select>
    <input type="number" name="quantite[]" value="1" min="1" placeholder="Qté" required/>
    <button type="button" class="btn-supprimer-ligne" onclick="supprimerLigne(this)"></button>
  `;
  container.appendChild(div);
});

function supprimerLigne(btn) {
  const lignes = document.querySelectorAll('.ligne-article');
  if (lignes.length <= 1) { alert("Il faut au moins un article."); return; }
  btn.closest('.ligne-article').remove();
}
</script>

<?php require_once 'includes/footer.php'; ?>
