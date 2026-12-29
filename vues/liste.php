<h1 class="text-3xl font-bold">Les tâches</h1>

<div class="my-6 grid grid-cols-3 gap-3">
  <?php foreach (ETATS as $nom): ?>
    <p class="rounded-xl bg-teal-50 p-4"><strong class="block text-4xl"><?= $resume[$nom] ?? 0 ?></strong><?= e($nom) ?></p>
  <?php endforeach; ?>
</div>

<form method="get" class="mb-6 flex flex-wrap gap-3">
  <input name="texte" value="<?= e($texte) ?>" placeholder="Chercher un titre" class="grow rounded-lg border border-stone-400 px-3 py-2.5">
  <select name="etat" class="rounded-lg border border-stone-400 px-3 py-2.5">
    <option value="">Tous les états</option>
    <?php foreach (ETATS as $nom): ?>
      <option <?= $etat === $nom ? 'selected' : '' ?>><?= e($nom) ?></option>
    <?php endforeach; ?>
  </select>
  <button class="rounded-lg bg-teal-800 px-5 py-2.5 font-semibold text-white hover:bg-teal-900">Chercher</button>
</form>


<table class="w-full text-left">
  <tr class="border-b-2 border-stone-900">
    <th class="py-3">Titre</th><th>Date limite</th><th>État</th><th>Projet</th><th>Action</th>
  </tr>
  <?php foreach ($lignes as $ligne): ?>
  <tr class="border-b border-stone-200">
    <td class="py-3 font-semibold"><?= htmlspecialchars($ligne['titre']) ?></td>
    <td><?= htmlspecialchars($ligne['date_limite']) ?></td>
    <td><?= htmlspecialchars($ligne['etat']) ?></td>
    <td><?= htmlspecialchars($ligne['projet']) ?></td>
    <td class="text-right">
        <a href="modifier.php?id=<?= $ligne['id'] ?>" class="underline">Modifier</a>
        <form method="post" action="supprimer.php" class="ml-3 inline">
            <input type="hidden" name="id" value="<?= $ligne['id'] ?>">
            <button class="text-red-700 underline">Supprimer</button>
        </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
<p class="mt-4 text-stone-600"><?= count($lignes) ?> ligne(s)</p>