<?php
declare(strict_types=1);

require_once __DIR__ . '/api/config.php';

$pdo = databaseConnection();
$clicks = $pdo->query(
    'SELECT button_name, click_count, last_clicked_at FROM button_clicks ORDER BY button_name ASC'
)->fetchAll();
$messages = $pdo->query(
    'SELECT id, nom, email, telephone, sujet, message, created_at FROM messages ORDER BY created_at DESC, id DESC'
)->fetchAll();
$subjectLabels = [
    'web' => 'Développement web',
    'mobile' => 'Application mobile',
    'ia' => 'Intelligence artificielle',
    'autre' => 'Autre demande',
];

function escapeHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>Administration - Nexora</title>
  <link rel="icon" href="images/logo.svg" type="image/svg+xml">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="admin-page">
    <div class="container">
      <header class="admin-header">
        <div>
          <h1>Administration Nexora</h1>
          <p>Messages reçus et statistiques des boutons d’action.</p>
        </div>
        <a class="btn btn-primary" href="index.html">Retour au site</a>
      </header>

      <section class="admin-section" aria-labelledby="titre-statistiques">
        <h2 id="titre-statistiques">Statistiques des clics</h2>
        <?php if ($clicks === []): ?>
          <p class="admin-empty">Aucune statistique disponible.</p>
        <?php else: ?>
          <div class="admin-stats">
            <?php foreach ($clicks as $click): ?>
              <article class="admin-stat">
                <strong><?= (int) $click['click_count'] ?></strong>
                <span><?= escapeHtml((string) $click['button_name']) ?></span>
              </article>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </section>

      <section class="admin-section" aria-labelledby="titre-messages">
        <h2 id="titre-messages">Messages reçus</h2>
        <?php if ($messages === []): ?>
          <p class="admin-empty">Aucun message reçu pour le moment.</p>
        <?php else: ?>
          <div class="admin-table-wrap">
            <table class="admin-table">
              <thead>
                <tr>
                  <th scope="col">Date</th>
                  <th scope="col">Nom</th>
                  <th scope="col">E-mail</th>
                  <th scope="col">Téléphone</th>
                  <th scope="col">Sujet</th>
                  <th scope="col">Message</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($messages as $row): ?>
                  <tr>
                    <td><?= escapeHtml((string) $row['created_at']) ?></td>
                    <td><?= escapeHtml((string) $row['nom']) ?></td>
                    <td><?= escapeHtml((string) $row['email']) ?></td>
                    <td><?= escapeHtml((string) ($row['telephone'] ?? '')) ?></td>
                    <td><?= escapeHtml($subjectLabels[(string) $row['sujet']] ?? (string) $row['sujet']) ?></td>
                    <td class="message-cell"><?= escapeHtml((string) $row['message']) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </section>
    </div>
  </main>
</body>
</html>
