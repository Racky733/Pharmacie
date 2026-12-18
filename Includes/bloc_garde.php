<?php
// Morceau de page réutilisé : affiche la pharmacie de garde ($garde doit exister avant)
?>
<div class="card border-success mb-4 shadow-sm">
  <div class="card-header bg-success text-white fw-bold">Pharmacie de garde cette semaine</div>
  <div class="card-body">
  <?php if ($garde): ?>
    <h4><?= htmlspecialchars($garde['nom']) ?></h4>
    <p class="mb-1">📍 <?= htmlspecialchars($garde['adresse']) ?></p>
    <p class="mb-1">📞 <?= htmlspecialchars($garde['fax']) ?></p>
    <p class="mb-0">👤 <?= htmlspecialchars($garde['prenom'] . ' ' . $garde['nom_proprio']) ?></p>
  <?php else: ?>
    <p class="mb-0">Aucune pharmacie de garde publiée pour le moment.</p>
  <?php endif; ?>
  </div>
</div>
