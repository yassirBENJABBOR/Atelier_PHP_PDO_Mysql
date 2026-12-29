<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Atelier Zellige</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="text-lg text-stone-900">
<header class="bg-teal-800 text-white">
  <nav class="mx-auto flex max-w-5xl flex-wrap items-center gap-6 px-5 py-4">
    <a href="index.php" class="mr-auto text-xl font-bold">Atelier Zellige</a>
    <a href="index.php" class="hover:underline">Liste</a>
    <a href="ajouter.php" class="hover:underline">Ajouter</a>
    <a href="stats.php" class="hover:underline">Statistiques</a>
  </nav>
</header>
<main class="mx-auto max-w-5xl px-5 py-8">

<?php $message = lire_message(); ?>
<?php if ($message): ?>
  <p class="mb-6 rounded-lg bg-green-100 px-5 py-3 font-semibold text-green-900"><?= e($message) ?></p>
<?php endif; ?>