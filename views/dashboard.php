<?php
$totalStudents ??= 0;
$gradeCounts ??= [];
$averageAge ??= 0;
$recentStudents ??= [];
$totalGradeA ??= 0;

$maxGradeCount = !empty($gradeCounts) ? max($gradeCounts) : 0;
$pageTitle = 'Dashboard';

require __DIR__ . '/header.php';
?>
    <h2 class="dash-title">Welcome back 👋</h2>
    <p class="dash-subtitle">Here's what's happening with your student records today.</p>

    <div class="stats-grid">
        <div class="stat-card stat-blue">
            <div class="stat-icon">🎓</div>
            <div>
                <div class="stat-number"><?= $totalStudents ?></div>
                <div class="stat-label">Total Students</div>
            </div>
        </div>
        <div class="stat-card stat-green">
            <div class="stat-icon">🎂</div>
            <div>
                <div class="stat-number"><?= $averageAge ?></div>
                <div class="stat-label">Average Age</div>
            </div>
        </div>
        <div class="stat-card stat-purple">
            <div class="stat-icon">📚</div>
            <div>
                <div class="stat-number"><?= count($gradeCounts) ?></div>
                <div class="stat-label">Grades in Use</div>
            </div>
        </div>
    </div>

    <div class="dash-panels">
        <div class="panel">
            <h3>Students by Grade</h3>
            <?php if (empty($gradeCounts)): ?>
                <p class="empty-note">No data yet.</p>
            <?php else: ?>
                <div class="bar-chart">
                    <?php foreach ($gradeCounts as $grade => $count): ?>
                        <?php $percent = $maxGradeCount > 0 ? round(($count / $maxGradeCount) * 100) : 0; ?>
                        <div class="bar-row">
                            <div class="bar-label"><?= htmlspecialchars($grade) ?></div>
                            <div class="bar-track">
                                <div class="bar-fill" style="width: <?= $percent ?>%;"></div>
                            </div>
                            <div class="bar-count"><?= $count ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="panel">
            <div class="panel-header">
                <h3>Recently Added <span class="panel-badge">Grade A</span></h3>
                <?php if ($totalGradeA > 6): ?>
                    <a href="index.php?action=index&grade=A" class="see-all-link">See All (<?= $totalGradeA ?>) →</a>
                <?php endif; ?>
            </div>

            <?php if (empty($recentStudents)): ?>
                <p class="empty-note">No Grade A students yet.</p>
            <?php else: ?>
                <div class="recent-list">
                    <?php foreach ($recentStudents as $student): ?>
                        <a href="index.php?action=show&id=<?= $student['id'] ?>" class="recent-item">
                            <div class="recent-avatar"><?= strtoupper(substr($student['name'], 0, 1)) ?></div>
                            <div class="recent-info">
                                <div class="recent-name"><?= htmlspecialchars($student['name']) ?></div>
                                <div class="recent-meta">Age <?= htmlspecialchars($student['age']) ?> · Grade <?= htmlspecialchars($student['grade']) ?></div>
                            </div>
                            <div class="recent-arrow">→</div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <a href="index.php?action=index" class="add" style="margin-top: 10px;">View All Students →</a>
<?php require __DIR__ . '/footer.php'; ?>