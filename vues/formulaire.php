<form method="post" class="mt-6 max-w-xl space-y-4" novalidate>
  <label class="block font-semibold">Titre
    <input name="titre" value="<?= e($valeurs['titre'] ?? '') ?>" class="mt-1.5 block w-full rounded-lg border border-stone-400 px-3 py-2.5 font-normal">
    <span class="text-red-700"><?= e($erreurs['titre'] ?? '') ?></span>
  </label>

  <label class="block font-semibold">Date limite
    <input type="date" name="date_limite" value="<?= e($valeurs['date_limite'] ?? '') ?>" class="mt-1.5 block w-full rounded-lg border border-stone-400 px-3 py-2.5 font-normal">
    <span class="text-red-700"><?= e($erreurs['date_limite'] ?? '') ?></span>
  </label>

  <label class="block font-semibold">État
    <select name="etat" class="mt-1.5 block w-full rounded-lg border border-stone-400 px-3 py-2.5 font-normal">
      <?php foreach (ETATS as $nom): ?>
        <option <?= ($valeurs['etat'] ?? '') === $nom ? 'selected' : '' ?>><?= e($nom) ?></option>
      <?php endforeach; ?>
    </select>
    <span class="text-red-700"><?= e($erreurs['etat'] ?? '') ?></span>
  </label>

  <label class="block font-semibold">Projet
    <select name="projet_id" class="mt-1.5 block w-full rounded-lg border border-stone-400 px-3 py-2.5 font-normal">
      <option value="">Choisir</option>
      <?php foreach ($projets as $projet): ?>
        <option value="<?= $projet['id'] ?>" <?= ($valeurs['projet_id'] ?? '') == $projet['id'] ? 'selected' : '' ?>><?= e($projet['nom']) ?></option>
      <?php endforeach; ?>
    </select>
    <span class="text-red-700"><?= e($erreurs['projet_id'] ?? '') ?></span>
  </label>

  <button class="rounded-lg bg-teal-800 px-5 py-2.5 font-semibold text-white hover:bg-teal-900">Enregistrer</button>
</form>