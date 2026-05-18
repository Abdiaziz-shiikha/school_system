<?php
// finance/reports.php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

checkLogin();
checkRole(['finance']);

$pageTitle = "Finance Reports";
require_once '../includes/header.php';

$month_filter = isset($_GET['month']) ? $_GET['month'] : date('F Y');

// Reconstruct month/year logic for filter
$filter_month = isset($_GET['f_month']) ? $_GET['f_month'] : date('F');
$filter_year = isset($_GET['f_year']) ? $_GET['f_year'] : date('Y');
$full_month_filter = $filter_month . ' ' . $filter_year;

?>

<h2>Payment Reports</h2>

<div class="card" style="margin-bottom: 20px;">
    <form method="GET" action="reports.php" style="display: flex; gap: 10px; align-items: center;">
        <label>Filter Month:</label>
        <select name="f_month">
            <?php
            $months = ['January','February','March','April','May','June','July','August','September','October','November','December'];
            foreach ($months as $m) {
                $sel = ($m == $filter_month) ? 'selected' : '';
                echo "<option value='$m' $sel>$m</option>";
            }
            ?>
        </select>
        <select name="f_year">
            <?php
            $current_year = date('Y');
            for ($y = $current_year - 1; $y <= $current_year + 1; $y++) {
                $sel = ($y == $filter_year) ? 'selected' : '';
                echo "<option value='$y' $sel>$y</option>";
            }
            ?>
        </select>
        <button type="submit" class="btn" style="padding: 5px 15px;">Filter</button>
    </form>
</div>

<h3>Payments for <?php echo htmlspecialchars($full_month_filter); ?></h3>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Date</th>
            <th>Student</th>
            <th>Class</th>
            <th>Amount</th>
            <th>Month Paid For</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $stmt = $conn->prepare("
            SELECT p.*, s.name, s.student_id_number, c.class_name 
            FROM payments p 
            JOIN students s ON p.student_id = s.id 
            LEFT JOIN classes c ON s.class_id = c.id 
            WHERE p.month = ? 
            ORDER BY p.payment_date DESC
        ");
        $stmt->bind_param("s", $full_month_filter);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $total = 0;

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()):
                $total += $row['amount'];
            ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['payment_date']; ?></td>
                <td><?php echo htmlspecialchars($row['name']); ?> (<?php echo $row['student_id_number']; ?>)</td>
                <td><?php echo htmlspecialchars($row['class_name']); ?></td>
                <td>$<?php echo number_format($row['amount'], 2); ?></td>
                <td><?php echo htmlspecialchars($row['month']); ?></td>
            </tr>
            <?php endwhile; 
        } else {
            echo "<tr><td colspan='6'>No payments found for this month.</td></tr>";
        }
        $stmt->close();
        ?>
    </tbody>
    <tfoot>
        <tr style="background-color: #f1f2f6; font-weight: bold;">
            <td colspan="4" style="text-align: right;">TOTAL:</td>
            <td colspan="2">$<?php echo number_format($total, 2); ?></td>
        </tr>
    </tfoot>
</table>

<?php require_once '../includes/footer.php'; ?>
