<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../config/database.php';

if (!is_logged_in()) {
    header('Location: /SOA/login.php');
    exit;
}

$current_year = '2025-2026';
$message = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();

        foreach ($_POST['tuition'] as $grade => $rates) {
            $annual = floatval($rates['annual']);
            $monthly = $annual / 12; // Calculate monthly rate

            $stmt = $pdo->prepare("
                INSERT INTO grade_tuition (grade_level, annual_tuition, monthly_tuition, school_year)
                VALUES (?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE 
                    annual_tuition = VALUES(annual_tuition),
                    monthly_tuition = VALUES(monthly_tuition)
            ");
            
            $stmt->execute([$grade, $annual, $monthly, $current_year]);
        }

        $pdo->commit();
        $message = 'Tuition rates updated successfully.';
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = 'Error updating tuition rates: ' . $e->getMessage();
    }
}

// Fetch current tuition rates
$stmt = $pdo->prepare("
    SELECT * FROM grade_tuition 
    WHERE school_year = ? 
    ORDER BY CAST(SUBSTRING(grade_level, 6) AS UNSIGNED)
");
$stmt->execute([$current_year]);
$tuition_rates = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="dashboard-container">
    <div style="max-width: 1000px; margin: 0 auto;">
        <h1>Grade Tuition Management</h1>
        <p class="muted">School Year: <?= htmlspecialchars($current_year) ?></p>

        <?php if ($message): ?>
            <div class="alert alert-success" style="background: #dcfce7; color: #166534; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-error" style="background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="post" class="card-dark" style="padding: 1.5rem; border-radius: 0.5rem;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr>
                        <th style="text-align: left; padding: 12px;">Grade Level</th>
                        <th style="text-align: left; padding: 12px;">Annual Tuition (₱)</th>
                        <th style="text-align: left; padding: 12px;">Monthly Rate (₱)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tuition_rates as $rate): ?>
                        <tr style="border-top: 1px solid var(--border-color);">
                            <td style="padding: 12px;">
                                <?= htmlspecialchars($rate['grade_level']) ?>
                            </td>
                            <td style="padding: 12px;">
                                <input type="number" 
                                       name="tuition[<?= htmlspecialchars($rate['grade_level']) ?>][annual]" 
                                       value="<?= htmlspecialchars($rate['annual_tuition']) ?>"
                                       step="0.01"
                                       class="input"
                                       style="width: 150px;"
                                       onchange="updateMonthly(this)">
                            </td>
                            <td style="padding: 12px;">
                                <span class="monthly-rate">₱<?= number_format($rate['monthly_tuition'], 2) ?></span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div style="margin-top: 1.5rem; display: flex; justify-content: flex-end; gap: 1rem;">
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
function updateMonthly(input) {
    const annual = parseFloat(input.value) || 0;
    const monthly = (annual / 12).toFixed(2);
    const monthlySpan = input.parentElement.nextElementSibling.querySelector('.monthly-rate');
    monthlySpan.textContent = '₱' + Number(monthly).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
}
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>