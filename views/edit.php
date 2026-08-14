<?php
$error ??= null;
$student ??= ['id' => 0, 'name' => '', 'age' => '', 'grade' => ''];
$pageTitle = 'Edit Student';

require __DIR__ . '/header.php';
?>
    <h2>Edit Student</h2>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="index.php?action=edit&id=<?= $student['id'] ?>">
        <label>Name:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? $student['name']) ?>">

        <label>Age:</label>
        <input type="number" name="age" value="<?= htmlspecialchars($_POST['age'] ?? $student['age']) ?>">

        <label>Grade:</label>
        <input type="text" name="grade" value="<?= htmlspecialchars($_POST['grade'] ?? $student['grade']) ?>">

        <button type="submit">Update</button>
    </form>

    <p><a href="index.php?action=index">← Back to list</a></p>
<?php require __DIR__ . '/footer.php'; ?>