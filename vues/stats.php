<h1 class="text-3xl font-bold">Statistiques</h1>
<div class="mt-6 space-y-5">
  <?php foreach ($lignes as $ligne): ?>
    <div class="flex items-center gap-4">
      <span class="w-48"><?= e($ligne['nom']) ?></span>
      <span class="h-5 grow rounded-full bg-stone-100">
        <span class="block h-full rounded-full bg-teal-800" style="width: <?= $ligne['total'] / $max * 100 ?>%"></span>
      </span>
      <strong><?= $ligne['total'] ?></strong>
    </div>
  <?php endforeach; ?>
</div>