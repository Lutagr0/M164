include 'config.php';

$stmt = $pdo->query("SELECT * FROM members");
$members = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="de">
<head>
<meta charset="UTF-8" />
<title>Mitglieder Übersicht</title>
<link rel="stylesheet" href="style.css" />
</head>
<body>
<h1>Mitglieder</h1>
<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Telefon</th>
<th>Aktionen</th>
</tr>
<?php foreach ($members as $member): ?>
<tr>
<td><?= htmlspecialchars($member['id']) ?></td>
<td><?= htmlspecialchars($member['firstName']) ?> <?= htmlspecialchars($member['lastName']) ?></td>
<td><?= htmlspecialchars($member['email']) ?></td>
<td><?= htmlspecialchars($member['phone']) ?></td>
<td>
<a href="edit.php?id=<?= $member['id'] ?>">Bearbeiten</a> |
<a href="delete.php?id=<?= $member['id'] ?>">Löschen</a>
</td>
</tr>
<?php endforeach; ?>
</table>

<h2>Neues Mitglied hinzufügen</h2>
<form action="create.php" method="POST">
<input type="text" name="firstName" placeholder="Vorname" required />
<input type="text" name="lastName" placeholder="Nachname" required />
<input type="email" name="email" placeholder="Email" required />
<input type="text" name="phone" placeholder="Telefon" />
<button type="submit">Hinzufügen</button>
</form>
</body>
</html>