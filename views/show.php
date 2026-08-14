<?php
$student ??= ['id' => 0, 'name' => '', 'age' => '', 'grade' => ''];
$pageTitle = 'Student Details';

require __DIR__ . '/header.php';
?>
    <h2>Student Details</h2>

    <table class="detail-table">
        <tr><th>ID</th><td><?= htmlspecialchars($student['id']) ?></td></tr>
        <tr><th>Name</th><td><?= htmlspecialchars($student['name']) ?></td></tr>
        <tr><th>Age</th><td><?= htmlspecialchars($student['age']) ?></td></tr>
        <tr><th>Grade</th><td><?= htmlspecialchars($student['grade']) ?></td></tr>
    </table>

    <div class="detail-actions">
        <a href="index.php?action=edit&id=<?= $student['id'] ?>" class="button edit">Edit</a>
        <a href="index.php?action=delete&id=<?= $student['id'] ?>" class="button delete" onclick="return confirm('Delete this student?')">Delete</a>
        <a href="index.php?action=index" class="button back">← Back to list</a>
    </div>
<?php require __DIR__ . '/footer.php'; ?>