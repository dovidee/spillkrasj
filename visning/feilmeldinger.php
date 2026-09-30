<?php
// Viser $feil (liste med tekster) i en rosa boks over skjemaet.
// Siden kan sette $feilKlasse for ekstra klasser, f.eks. marg under boksen.
// Beskjeder om at noe gikk bra vises som varsel i stedet, se visning/toast.php.
?>
<?php if (!empty($feil)): ?>
  <ul class="feilboks space-y-1 <?= escape(isset($feilKlasse) ? $feilKlasse : '') ?>" role="alert">
    <?php foreach ($feil as $f): ?>
      <li class="flex gap-2">
        <i class="fa-solid fa-triangle-exclamation mt-0.5" aria-hidden="true"></i>
        <span><?= escape($f) ?></span>
      </li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
