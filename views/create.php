<?php
$error ??= null;
$pageTitle = 'Add Student';

require __DIR__ . '/header.php';
?>
    <h2>Add New Student</h2>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="index.php?action=create">
        <label>Name:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">

        <label>Age:</label>
        <input type="number" name="age" value="<?= htmlspecialchars($_POST['age'] ?? '') ?>">

        <label>Grade:</label>
        <input type="text" name="grade" value="<?= htmlspecialchars($_POST['grade'] ?? '') ?>">

        <button type="submit">Save</button>
    </form>

    <p><a href="index.php?action=index">← Back to list</a></p>
<?php require __DIR__ . '/footer.php'; ?>