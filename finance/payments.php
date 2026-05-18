<?php
// finance/payments.php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

checkLogin();
checkRole(['finance']);

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['pay'])) {
    $student_id = intval($_POST['student_id']);
    $amount = floatval($_POST['amount']);
    $month = $_POST['month'];
    $year = $_POST['year'];
    $payment_month = $month . ' ' . $year;
    $date = date('Y-m-d');

    // Check if student is free
    $check_free = $conn->query("SELECT is_free FROM students WHERE id = $student_id")->fetch_assoc();
    if ($check_free['is_free']) {
        $error = "This student is marked as FREE. Payment not required.";
    } else {
        if ($amount > 0) {
            $stmt = $conn->prepare("INSERT INTO payments (student_id, amount, month, payment_date) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("idss", $student_id, $amount, $payment_month, $date);
            if ($stmt->execute()) {
                $success = "Payment of $$amount recorded for $payment_month.";
            } else {
                $error = "Error recording payment.";
            }
            $stmt->close();
        } else {
            $error = "Invalid amount.";
        }
    }
}

$pageTitle = "Record Payment";
require_once '../includes/header.php';

// Fetch Students
$students = $conn->query("SELECT id, name, student_id_number, is_free FROM students ORDER BY name");
?>

<h2>Record Fee Payment</h2>

<?php if ($success): ?> <div class="alert alert-success"><?php echo $success; ?></div> <?php endif; ?>
<?php if ($error): ?> <div class="alert alert-danger"><?php echo $error; ?></div> <?php endif; ?>

<div class="card" style="max-width: 600px;">
    <form action="payments.php" method="POST">
        <div class="form-group">
            <label>Student</label>
            <select name="student_id" required id="studentSelect">
                <option value="">-- Select Student --</option>
                <?php while ($s = $students->fetch_assoc()): ?>
                    <option value="<?php echo $s['id']; ?>" data-free="<?php echo $s['is_free']; ?>">
                        <?php echo htmlspecialchars($s['name']) . " (" . $s['student_id_number'] . ")"; ?>
                        <?php if ($s['is_free']) echo " - [FREE]"; ?>
                    </option>
                <?php endwhile; ?>
            </select>
            <small id="freeMsg" style="color: red; display: none;">This student is exempted from fees.</small>
        </div>

        <div class="form-group">
            <label>Amount ($)</label>
            <input type="number" name="amount" step="0.01" required>
        </div>

        <div class="form-group">
            <label>For Month</label>
            <div style="display: flex; gap: 10px;">
                <select name="month" required style="flex: 1;">
                    <?php
                    $months = ['January','February','March','April','May','June','July','August','September','October','November','December'];
                    foreach ($months as $m) {
                        $sel = ($m == date('F')) ? 'selected' : '';
                        echo "<option value='$m' $sel>$m</option>";
                    }
                    ?>
                </select>
                <select name="year" required style="width: 100px;">
                    <?php
                    $current_year = date('Y');
                    for ($y = $current_year - 1; $y <= $current_year + 1; $y++) {
                        $sel = ($y == $current_year) ? 'selected' : '';
                        echo "<option value='$y' $sel>$y</option>";
                    }
                    ?>
                </select>
            </div>
        </div>

        <button type="submit" name="pay" class="btn">Record Payment</button>
    </form>
</div>

<script>
document.getElementById('studentSelect').addEventListener('change', function() {
    var option = this.options[this.selectedIndex];
    var isFree = option.getAttribute('data-free') == '1';
    var msg = document.getElementById('freeMsg');
    if (isFree) {
        msg.style.display = 'block';
    } else {
        msg.style.display = 'none';
    }
});
</script>

<?php require_once '../includes/footer.php'; ?>
