<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../config/database.php';

if (!is_logged_in()) {
        header('Location: /SOA/login.php');
        exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $student_number = trim($_POST['student_number'] ?? '');
        $first_name = trim($_POST['first_name'] ?? '');
        $last_name = trim($_POST['last_name'] ?? '');
        $grade_level = trim($_POST['grade_level'] ?? '');
        $monthly_tuition = floatval($_POST['monthly_tuition'] ?? 0);

        $guardian_name = trim($_POST['guardian_name'] ?? '');
        $guardian_phone = trim($_POST['guardian_phone'] ?? '');
        $guardian_email = trim($_POST['guardian_email'] ?? '');

        if ($first_name === '' || $last_name === '') {
                $errors[] = 'First and last name are required.';
        }

        if (empty($errors)) {
                try {
                        $pdo->beginTransaction();

                        // Get the monthly tuition for the selected grade
                        $tuition_stmt = $pdo->prepare("SELECT monthly_tuition FROM grade_tuition WHERE grade_level = ? AND school_year = '2025-2026'");
                        $tuition_stmt->execute([$grade_level]);
                        $monthly_tuition = $tuition_stmt->fetchColumn() ?: 0;

                        $stmt = $pdo->prepare('INSERT INTO students (student_number, first_name, last_name, grade_level, monthly_tuition, status, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())');
                        $stmt->execute([$student_number, $first_name, $last_name, $grade_level, $monthly_tuition, 'active']);
                        $student_id = $pdo->lastInsertId();

                        if ($guardian_name !== '') {
                                $stmt = $pdo->prepare('INSERT INTO guardians (student_id, name, relationship, phone, email, is_primary, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())');
                                $stmt->execute([$student_id, $guardian_name, NULL, $guardian_phone, $guardian_email, 1]);
                        }

                        $pdo->commit();
                        header('Location: view.php?id=' . $student_id);
                        exit;
                } catch (Exception $e) {
                        $pdo->rollBack();
                        $errors[] = 'Error saving student: ' . $e->getMessage();
                }
        }
}
?>
<div class="ui-container">
    <div class="ui-card" style="max-width:720px;margin:20px auto">
        <h3>Add Student</h3>

        <?php if ($errors): ?>
            <ul style="color:red">
                <?php foreach ($errors as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="post">
            <div class="form-row">
                <div class="label">Student number</div>
                <input class="input" type="text" name="student_number" value="<?= htmlspecialchars($_POST['student_number'] ?? '') ?>">
            </div>

            <div class="form-row">
                <div class="label">First name</div>
                <input class="input" type="text" name="first_name" required value="<?= htmlspecialchars($_POST['first_name'] ?? '') ?>">
            </div>

            <div class="form-row">
                <div class="label">Last name</div>
                <input class="input" type="text" name="last_name" required value="<?= htmlspecialchars($_POST['last_name'] ?? '') ?>">
            </div>

            <?php
            // Fetch available grades and their tuition
            $stmt = $pdo->prepare("
                SELECT grade_level, annual_tuition, monthly_tuition 
                FROM grade_tuition 
                WHERE school_year = '2025-2026' 
                ORDER BY CAST(SUBSTRING(grade_level, 6) AS UNSIGNED)
            ");
            $stmt->execute();
            $grades = $stmt->fetchAll();
            ?>
            <div class="form-row">
                <div class="label">Grade Level</div>
                <select class="input" name="grade_level" id="grade_select" required onchange="updateTuition(this)">
                    <option value="">Select Grade</option>
                    <?php foreach ($grades as $g): ?>
                        <option value="<?= htmlspecialchars($g['grade_level']) ?>" 
                                data-monthly="<?= htmlspecialchars($g['monthly_tuition']) ?>"
                                data-annual="<?= htmlspecialchars($g['annual_tuition']) ?>"
                                <?= (isset($_POST['grade_level']) && $_POST['grade_level'] == $g['grade_level']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($g['grade_level']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-row">
                <div class="label">Tuition Rates</div>
                <div style="flex: 1;">
                    <div style="display: flex; gap: 1rem; margin-bottom: 0.5rem;">
                        <div style="flex: 1;">
                            <div class="small muted">Annual</div>
                            <input class="input" type="text" id="annual_tuition" readonly 
                                   value="₱<?= number_format($_POST['annual_tuition'] ?? 0, 2) ?>"
                                   style="background: var(--hover-bg); color: var(--muted);">
                        </div>
                        <div style="flex: 1;">
                            <div class="small muted">Monthly</div>
                            <input class="input" type="text" name="monthly_tuition" id="monthly_tuition" readonly 
                                   value="₱<?= number_format($_POST['monthly_tuition'] ?? 0, 2) ?>"
                                   style="background: var(--hover-bg); color: var(--muted);">
                        </div>
                    </div>
                    <div class="small muted" style="font-size: 0.8rem;">* Rates for School Year 2025-2026</div>
                </div>
            </div>

            <script>
            function updateTuition(select) {
                const option = select.options[select.selectedIndex];
                const monthlyTuition = parseFloat(option.getAttribute('data-monthly')) || 0;
                const annualTuition = parseFloat(option.getAttribute('data-annual')) || 0;
                
                document.getElementById('monthly_tuition').value = '₱' + monthlyTuition.toLocaleString('en-US', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
                
                document.getElementById('annual_tuition').value = '₱' + annualTuition.toLocaleString('en-US', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            }
            </script>

            <hr style="margin:12px 0;border:none;border-top:1px dashed var(--border-color)">
            <h4 style="margin:0 0 8px 0">Primary Guardian (optional)</h4>
            <div class="form-row">
                <div class="label">Guardian name</div>
                <input class="input" type="text" name="guardian_name" value="<?= htmlspecialchars($_POST['guardian_name'] ?? '') ?>">
            </div>
            <div class="form-row">
                <div class="label">Phone</div>
                <input class="input" type="text" name="guardian_phone" value="<?= htmlspecialchars($_POST['guardian_phone'] ?? '') ?>">
                <div style="width:16px"></div>
                <div class="label">Email</div>
                <input class="input" type="email" name="guardian_email" value="<?= htmlspecialchars($_POST['guardian_email'] ?? '') ?>">
            </div>

            <div style="margin-top:12px;display:flex;gap:8px;justify-content:flex-end">
                <a href="index.php" class="btn btn-ghost">Cancel</a>
                <button class="btn btn-primary" type="submit">Save</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php';
