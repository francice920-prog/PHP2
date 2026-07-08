<!DOCTYPE html><html><body><h2>Modifier une classe</h2>
<?php if(isset($error)) echo "<p>$error</p>"; ?>
<form method="post">
<input value="<?= htmlspecialchars($classe['idclasse']) ?>" readonly><br>
<input name="niveau" value="<?= htmlspecialchars($classe['niveau']) ?>"><br>
<button type="submit">Modifier</button>
</form></body></html>