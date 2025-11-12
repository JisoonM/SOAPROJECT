<?php
require_once __DIR__ . '/../../includes/header.php';

if (!is_logged_in()) {
    header('Location: /SOA/login.php');
    exit;
}

require_once __DIR__ . '/../../config/database.php';

// Fetch students for dropdown
$stmt = $pdo->query("SELECT id, CONCAT(first_name, ' ', last_name) as name FROM students WHERE status = 'active' ORDER BY last_name, first_name");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Determine selected student (preselect if passed via GET)
$selected_student_id = isset($_GET['student_id']) ? (int)$_GET['student_id'] : (isset($_POST['student_id']) ? (int)$_POST['student_id'] : null);

// Fetch primary guardian for selected student (if any)
$primaryGuardian = null;
if ($selected_student_id) {
    $gstmt = $pdo->prepare("SELECT id, name, phone, email FROM guardians WHERE student_id = ? AND is_primary = 1 LIMIT 1");
    $gstmt->execute([$selected_student_id]);
    $primaryGuardian = $gstmt->fetch(PDO::FETCH_ASSOC);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $pdo->prepare("INSERT INTO payments (student_id, guardian_id, guardian_name, guardian_phone, guardian_email, amount, method, receipt_number, payment_date, is_advance, created_at)
            VALUES (:student_id, :guardian_id, :guardian_name, :guardian_phone, :guardian_email, :amount, :method, :receipt_number, :payment_date, :is_advance, NOW())
        ");
        
        // Start transaction to ensure data consistency
        $pdo->beginTransaction();
        
        try {
            // 1. Record the payment
            // Determine guardian info to save with payment (either from form hidden input or lookup)
            $guardian_id = !empty($_POST['guardian_id']) ? (int)$_POST['guardian_id'] : null;
            $guardian_name = null;
            $guardian_phone = null;
            $guardian_email = null;
            if ($guardian_id) {
                // Try to fetch guardian snapshot
                $gq = $pdo->prepare('SELECT name, phone, email FROM guardians WHERE id = ?');
                $gq->execute([$guardian_id]);
                $grow = $gq->fetch(PDO::FETCH_ASSOC);
                if ($grow) {
                    $guardian_name = $grow['name'];
                    $guardian_phone = $grow['phone'];
                    $guardian_email = $grow['email'];
                }
            } elseif (!empty($_POST['student_id'])) {
                // fallback: try to get primary guardian by student
                $gq = $pdo->prepare('SELECT id, name, phone, email FROM guardians WHERE student_id = ? AND is_primary = 1 LIMIT 1');
                $gq->execute([$_POST['student_id']]);
                $grow = $gq->fetch(PDO::FETCH_ASSOC);
                if ($grow) {
                    $guardian_id = $grow['id'];
                    $guardian_name = $grow['name'];
                    $guardian_phone = $grow['phone'];
                    $guardian_email = $grow['email'];
                }
            }

            $isAdvance = isset($_POST['is_advance']) && $_POST['is_advance'] === '1';
            
            $stmt->execute([
                'student_id' => $_POST['student_id'],
                'guardian_id' => $guardian_id,
                'guardian_name' => $guardian_name,
                'guardian_phone' => $guardian_phone,
                'guardian_email' => $guardian_email,
                'amount' => $_POST['amount'],
                'method' => $_POST['method'],
                'receipt_number' => $_POST['receipt_number'],
                'payment_date' => $_POST['payment_date'],
                'is_advance' => $isAdvance
            ]);

            // 2. Get student's monthly tuition
            $stmt = $pdo->prepare("SELECT monthly_tuition FROM students WHERE id = ?");
            $stmt->execute([$_POST['student_id']]);
            $student_tuition = $stmt->fetchColumn();

            // 3. Update or create SOA record for the current month/year
            $payment_date = new DateTime($_POST['payment_date']);
            $month = $payment_date->format('n');
            $year = $payment_date->format('Y');

            // Check if SOA record exists for this period
            $stmt = $pdo->prepare("
                SELECT id, current_balance 
                FROM soa_records 
                WHERE student_id = ? AND period_month = ? AND period_year = ?
            ");
            $stmt->execute([$_POST['student_id'], $month, $year]);
            $soa_record = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($soa_record) {
                // If this is an advance payment and there's no outstanding balance,
                // we'll apply it to future months
                if ($isAdvance && $soa_record['current_balance'] <= 0) {
                    // Find or create next month's record to apply the advance payment
                    $nextMonth = $month == 12 ? 1 : $month + 1;
                    $nextYear = $month == 12 ? $year + 1 : $year;
                    
                    // Check if next month's record exists
                    $stmt = $pdo->prepare("
                        SELECT id, current_balance 
                        FROM soa_records 
                        WHERE student_id = ? AND period_month = ? AND period_year = ?
                    ");
                    $stmt->execute([$_POST['student_id'], $nextMonth, $nextYear]);
                    $next_soa_record = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    if ($next_soa_record) {
                        // Apply to next month's balance
                        $stmt = $pdo->prepare("
                            UPDATE soa_records 
                            SET payments_made = payments_made + :payment,
                                current_balance = current_balance - :payment
                            WHERE id = :soa_id
                        ");
                        $stmt->execute([
                            'payment' => $_POST['amount'],
                            'soa_id' => $next_soa_record['id']
                        ]);
                    } else {
                        // Create next month's record with advance payment
                        $stmt = $pdo->prepare("
                            INSERT INTO soa_records 
                            (student_id, period_month, period_year, previous_balance,
                             tuition_charge, payments_made, current_balance) 
                            VALUES (?, ?, ?, ?, ?, ?, ?)
                        ");
                        $stmt->execute([
                            $_POST['student_id'],
                            $nextMonth,
                            $nextYear,
                            0, // no previous balance since we're advancing
                            $student_tuition,
                            $_POST['amount'],
                            $student_tuition - $_POST['amount']
                        ]);
                    }
                } else {
                    // Regular payment or there's still balance to pay
                    $stmt = $pdo->prepare("
                        UPDATE soa_records 
                        SET payments_made = payments_made + :payment,
                            current_balance = current_balance - :payment
                        WHERE id = :soa_id
                    ");
                    $stmt->execute([
                        'payment' => $_POST['amount'],
                        'soa_id' => $soa_record['id']
                    ]);
                }
            } else {
                // Get previous balance
                $stmt = $pdo->prepare("
                    SELECT current_balance 
                    FROM soa_records 
                    WHERE student_id = ? 
                    AND (period_year < ? OR (period_year = ? AND period_month < ?))
                    ORDER BY period_year DESC, period_month DESC 
                    LIMIT 1
                ");
                $stmt->execute([$_POST['student_id'], $year, $year, $month]);
                $prev_balance = $stmt->fetchColumn() ?: 0;

                // Create new SOA record
                $stmt = $pdo->prepare("
                    INSERT INTO soa_records 
                    (student_id, period_month, period_year, previous_balance, 
                     tuition_charge, payments_made, current_balance) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $_POST['student_id'],
                    $month,
                    $year,
                    $prev_balance,
                    $student_tuition,
                    $_POST['amount'],
                    $prev_balance + $student_tuition - $_POST['amount']
                ]);
            }

            $pdo->commit();
            
            // Redirect to generate SOA
            header('Location: /SOA/modules/soa/generate.php?student_id=' . $_POST['student_id'] . '&month=' . $month . '&year=' . $year);
            exit;

        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Error recording payment: " . $e->getMessage();
        }
    } catch (PDOException $e) {
        $error = "Error recording payment. Please try again.";
    }
}
?>

<div class="dashboard-container">
    <div style="max-width: 600px; margin: 0 auto;">
        <h1>Record Payment</h1>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" class="card-dark" style="padding: 1.5rem; border-radius: 0.5rem;">
            <div style="margin-bottom: 1rem;">
                <label for="student_id" style="display: block; margin-bottom: 0.5rem;">Student</label>
                <select name="student_id" id="student_id" required style="width: 100%; padding: 0.5rem; border-radius: 0.375rem; border: 1px solid var(--border-color);">
                    <option value="">Select Student</option>
                    <?php foreach ($students as $student): ?>
                        <option value="<?= $student['id'] ?>" <?= ($selected_student_id && $selected_student_id == $student['id']) ? 'selected' : '' ?>><?= htmlspecialchars($student['name']) ?></option>
                    <?php endforeach; ?>
                </select>

                <div id="guardian-block" style="margin-top:10px; display: <?= $primaryGuardian ? 'block' : 'none' ?>;">
                    <input type="hidden" name="guardian_id" id="guardian_id" value="<?= $primaryGuardian['id'] ?? '' ?>">
                    <div style="font-size:0.95rem;color:var(--muted)"><strong>Primary guardian:</strong> <span id="guardian-name"><?= htmlspecialchars($primaryGuardian['name'] ?? '') ?></span></div>
                    <div style="font-size:0.85rem;color:var(--muted)" id="guardian-contact"><?= isset($primaryGuardian['phone']) ? htmlspecialchars($primaryGuardian['phone']) : '' ?> <?= (isset($primaryGuardian['email']) && $primaryGuardian['email']) ? '&middot; ' . htmlspecialchars($primaryGuardian['email']) : '' ?></div>
                </div>
            </div>

            <div style="margin-bottom: 1rem;">
                <label for="amount" style="display: block; margin-bottom: 0.5rem;">Amount</label>
                <input type="number" name="amount" id="amount" step="0.01" required 
                       style="width: 100%; padding: 0.5rem; border-radius: 0.375rem; border: 1px solid var(--border-color);">
            </div>

            <div style="margin-bottom: 1rem;">
                <label for="method" style="display: block; margin-bottom: 0.5rem;">Payment Method</label>
                <select name="method" id="method" required style="width: 100%; padding: 0.5rem; border-radius: 0.375rem; border: 1px solid var(--border-color);">
                    <option value="cash">Cash</option>
                    <option value="bank">Bank Transfer</option>
                    <option value="check">Check</option>
                </select>
            </div>

            <div style="margin-bottom: 1rem;">
                <label for="receipt_number" style="display: block; margin-bottom: 0.5rem;">Receipt Number</label>
                <input type="text" name="receipt_number" id="receipt_number" required 
                       style="width: 100%; padding: 0.5rem; border-radius: 0.375rem; border: 1px solid var(--border-color);">
            </div>

            <div style="margin-bottom: 1rem;">
                <div style="margin-bottom: 1rem;">
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                        <input type="checkbox" name="is_advance" value="1" id="is_advance" 
                               style="width: 1rem; height: 1rem;">
                        <span>Mark as Advance Payment</span>
                    </label>
                    <p class="muted small" style="margin-top: 0.25rem;">
                        Check this if you want to pay for future months. The payment will be applied to upcoming tuition fees.
                    </p>
                </div>

                <label for="payment_date" style="display: block; margin-bottom: 0.5rem;">Payment Date</label>
                <input type="date" name="payment_date" id="payment_date" required 
                       style="width: 100%; padding: 0.5rem; border-radius: 0.375rem; border: 1px solid var(--border-color);"
            </div>

            <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                <a href="/SOA/modules/payments/index.php" class="btn-ghost">Cancel</a>
                <button type="submit" class="btn btn-cta btn-start">Record Payment</button>
            </div>
        </form>
    </div>
</div>

<script>
// When student selection changes, fetch primary guardian via AJAX and update guardian block
document.addEventListener('DOMContentLoaded', function(){
    var studentSelect = document.getElementById('student_id');
    var guardianBlock = document.getElementById('guardian-block');
    var guardianName = document.getElementById('guardian-name');
    var guardianContact = document.getElementById('guardian-contact');
    var guardianIdInput = document.getElementById('guardian_id');

    if (!studentSelect) return;

    studentSelect.addEventListener('change', function(){
        var sid = this.value;
        if (!sid) {
            guardianBlock.style.display = 'none';
            guardianName.textContent = '';
            guardianContact.textContent = '';
            guardianIdInput.value = '';
            return;
        }

        var xhr = new XMLHttpRequest();
        xhr.open('GET', '/SOA/ajax/get_guardian.php?student_id=' + encodeURIComponent(sid));
        xhr.onreadystatechange = function(){
            if (xhr.readyState === 4) {
                try {
                    var res = JSON.parse(xhr.responseText);
                    if (res.success && res.guardian) {
                        guardianBlock.style.display = 'block';
                        guardianName.textContent = res.guardian.name || '';
                        guardianContact.textContent = (res.guardian.phone || '') + (res.guardian.email ? ' · ' + res.guardian.email : '');
                        guardianIdInput.value = res.guardian.id || '';
                    } else {
                        guardianBlock.style.display = 'none';
                        guardianName.textContent = '';
                        guardianContact.textContent = '';
                        guardianIdInput.value = '';
                    }
                } catch (e) {
                    guardianBlock.style.display = 'none';
                    guardianName.textContent = '';
                    guardianContact.textContent = '';
                    guardianIdInput.value = '';
                }
            }
        };
        xhr.send();
    });
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>