<?php
$search ??= ($_GET['search'] ?? '');
$gradeFilter ??= ($_GET['grade'] ?? '');
$modalType ??= null;
$modalError ??= null;
$modalId ??= 0;
$modalValues ??= ['name' => '', 'age' => '', 'grade' => ''];
$pageTitle = 'Student Records';

require __DIR__ . '/header.php';
?>
    <h2>Student Records</h2>
    <button type="button" class="add" onclick="openCreateModal()">+ Add New Student</button>

    <?php if ($search !== '' || $gradeFilter !== ''): ?>
        <p class="search-info">
            Showing results
            <?php if ($search !== ''): ?> for "<?= htmlspecialchars($search) ?>"<?php endif; ?>
            <?php if ($gradeFilter !== ''): ?> · Grade <?= htmlspecialchars($gradeFilter) ?><?php endif; ?>
            — <a href="index.php?action=index">Clear filters</a>
        </p>
    <?php endif; ?>

    <table>
        <tr>
            <th>ID</th><th>Name</th><th>Age</th><th>Grade</th><th>Actions</th>
        </tr>
        <?php if (empty($students)): ?>
            <tr><td colspan="5">No students found.</td></tr>
        <?php else: ?>
            <?php foreach ($students as $student): ?>
                <tr>
                    <td><?= htmlspecialchars($student['id']) ?></td>
                    <td><?= htmlspecialchars($student['name']) ?></td>
                    <td><?= htmlspecialchars($student['age']) ?></td>
                    <td><?= htmlspecialchars($student['grade']) ?></td>
                    <td>
                        <a href="index.php?action=show&id=<?= $student['id'] ?>" class="button view">View</a>
                        <button type="button" class="button edit"
                            onclick="openEditModal(<?= (int) $student['id'] ?>, <?= json_encode($student['name']) ?>, <?= json_encode($student['age']) ?>, <?= json_encode($student['grade']) ?>)">
                            Edit
                        </button>
                        <a href="index.php?action=delete&id=<?= $student['id'] ?>" class="button delete" onclick="return confirm('Delete this student?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>

    <!-- Modal (shared for Add and Edit) -->
    <div id="studentModal" class="modal-overlay" style="display: none;">
        <div class="modal-box">
            <div class="modal-header">
                <h3 id="modalTitle">Add New Student</h3>
                <button type="button" class="modal-close" onclick="closeModal()">&times;</button>
            </div>

            <p class="error" id="modalError" style="display: none;"></p>

            <form method="POST" id="modalForm" action="index.php?action=create">
                <label>Name:</label>
                <input type="text" name="name" id="modalName">

                <label>Age:</label>
                <input type="number" name="age" id="modalAge">

                <label>Grade:</label>
                <input type="text" name="grade" id="modalGrade">

                <button type="submit">Save</button>
            </form>
        </div>
    </div>

    <script>
        const modal      = document.getElementById('studentModal');
        const modalTitle = document.getElementById('modalTitle');
        const modalForm  = document.getElementById('modalForm');
        const modalError = document.getElementById('modalError');
        const modalName  = document.getElementById('modalName');
        const modalAge   = document.getElementById('modalAge');
        const modalGrade = document.getElementById('modalGrade');

        function openCreateModal() {
            modalTitle.textContent = 'Add New Student';
            modalForm.action = 'index.php?action=create';
            modalName.value = '';
            modalAge.value = '';
            modalGrade.value = '';
            modalError.style.display = 'none';
            modal.style.display = 'flex';
        }

        function openEditModal(id, name, age, grade) {
            modalTitle.textContent = 'Edit Student';
            modalForm.action = 'index.php?action=edit&id=' + id;
            modalName.value = name;
            modalAge.value = age;
            modalGrade.value = grade;
            modalError.style.display = 'none';
            modal.style.display = 'flex';
        }

        function closeModal() {
            modal.style.display = 'none';
        }

        function showModalError(message) {
            modalError.textContent = message;
            modalError.style.display = 'block';
        }

        // Close modal when clicking outside the box
        modal.addEventListener('click', function (e) {
            if (e.target === modal) {
                closeModal();
            }
        });

        // Reopen modal automatically if the server redirected back with an error
        <?php if ($modalType === 'create'): ?>
            openCreateModal();
            modalName.value = <?= json_encode($modalValues['name']) ?>;
            modalAge.value = <?= json_encode($modalValues['age']) ?>;
            modalGrade.value = <?= json_encode($modalValues['grade']) ?>;
            <?php if ($modalError): ?>
                showModalError(<?= json_encode($modalError) ?>);
            <?php endif; ?>
        <?php elseif ($modalType === 'edit'): ?>
            openEditModal(
                <?= (int) $modalId ?>,
                <?= json_encode($modalValues['name']) ?>,
                <?= json_encode($modalValues['age']) ?>,
                <?= json_encode($modalValues['grade']) ?>
            );
            <?php if ($modalError): ?>
                showModalError(<?= json_encode($modalError) ?>);
            <?php endif; ?>
        <?php endif; ?>
    </script>
<?php require __DIR__ . '/footer.php'; ?>