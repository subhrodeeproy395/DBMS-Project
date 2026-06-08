<?php 
include('db_connect.php'); 

$message = "";
$msg_class = "";

// Handle Insertions
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action_type']) && $_POST['action_type'] == 'add_project') {
        $title = mysqli_real_escape_string($conn, $_POST['project_title']);
        $pi = mysqli_real_escape_string($conn, $_POST['principal_investigator']);
        $agency = mysqli_real_escape_string($conn, $_POST['funding_agency']);
        $amount = mysqli_real_escape_string($conn, $_POST['sanctioned_amount']);

        $query = "INSERT INTO research_projects (project_title, principal_investigator, funding_agency, sanctioned_amount) 
                  VALUES ('$title', '$pi', '$agency', '$amount')";
        if (mysqli_query($conn, $query)) { $message = "Project Registered successfully!"; $msg_class = "success"; }
    }
    
    if (isset($_POST['action_type']) && $_POST['action_type'] == 'add_expense') {
        $proj_id = mysqli_real_escape_string($conn, $_POST['project_id']);
        $head = mysqli_real_escape_string($conn, $_POST['expense_head']);
        $spent = mysqli_real_escape_string($conn, $_POST['amount_spent']);
        $remarks = mysqli_real_escape_string($conn, $_POST['remarks']);

        $query = "INSERT INTO project_expenses (project_id, expense_head, amount_spent, remarks) 
                  VALUES ('$proj_id', '$head', '$spent', '$remarks')";
        if (mysqli_query($conn, $query)) { $message = "Expense Logged successfully!"; $msg_class = "success"; }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>R&D Cell Portal</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #f4f6f9; padding: 20px; color: #333; }
        .grid-container { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; max-width: 1100px; margin: 0 auto; }
        .full-width { grid-column: span 2; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        h2, h3 { color: #0056b3; margin-top: 0; border-bottom: 2px solid #0056b3; padding-bottom: 5px; }
        .form-group { margin-bottom: 12px; }
        label { display: block; margin-bottom: 4px; font-weight: bold; font-size: 13px; }
        input, select { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        button { width: 100%; padding: 10px; background-color: #0056b3; color: white; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; }
        button:hover { background-color: #004085; }
        .alert { padding: 10px; margin-bottom: 20px; border-radius: 4px; text-align: center; font-weight: bold; background-color: #d4edda; color: #155724; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 13px; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #0056b3; color: white; }
    </style>
</head>
<body>

<div style="max-width: 1100px; margin: 0 auto;">
    <h1 style="text-align: center; color: #222; margin-bottom: 20px;">R&D Cell Grants & Expenses Audit</h1>
    <?php if (!empty($message)): ?><div class="alert"><?php echo $message; ?></div><?php endif; ?>
</div>

<div class="grid-container">

    <div class="card">
        <h3>1. Register Research Grant</h3>
        <form action="" method="POST">
            <input type="hidden" name="action_type" value="add_project">
            <div class="form-group"><label>Project Title Nomencalture *</label><input type="text" name="project_title" required></div>
            <div class="form-group"><label>Principal Investigator (Faculty) *</label><input type="text" name="principal_investigator" required></div>
            <div class="form-group"><label>Funding Agency Name *</label><input type="text" name="funding_agency" required></div>
            <div class="form-group"><label>Total Sanctioned Budget (INR) *</label><input type="number" step="0.01" name="sanctioned_amount" required></div>
            <button type="submit">Sanction Project Funds</button>
        </form>
    </div>

    <div class="card">
        <h3>2. Log Project Expenditure</h3>
        <form action="" method="POST">
            <input type="hidden" name="action_type" value="add_expense">
            <div class="form-group">
                <label>Select Project Relation *</label>
                <select name="project_id" required>
                    <?php 
                    $p_res = mysqli_query($conn, "SELECT id, project_title FROM research_projects");
                    while($p_row = mysqli_fetch_assoc($p_res)) { echo "<option value='".$p_row['id']."'>ID ".$p_row['id']." - ".$p_row['project_title']."</option>"; }
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label>Expense Category *</label>
                <select name="expense_head">
                    <option value="Capital Equipment Infrastructure">Capital Equipment Infrastructure</option>
                    <option value="Field Work & Travel Contingency">Field Work & Travel Contingency</option>
                    <option value="Consumables & Lab Supplies">Consumables & Lab Supplies</option>
                </select>
            </div>
            <div class="form-group"><label>Amount Spent (INR) *</label><input type="number" step="0.01" name="amount_spent" required></div>
            <div class="form-group"><label>Voucher Notes / Item Description</label><input type="text" name="remarks"></div>
            <button type="submit">Commit Ledger Expense</button>
        </form>
    </div>

    <div class="card full-width">
        <h2>Institutional Grants Directory (Master Table)</h2>
        <table>
            <tr><th>Project ID</th><th>Project Title</th><th>Principal Investigator</th><th>Funding Agency</th><th>Sanctioned Grant Value</th></tr>
            <?php 
            $res = mysqli_query($conn, "SELECT * FROM research_projects ORDER BY id DESC");
            while($row = mysqli_fetch_assoc($res)) {
                echo "<tr><td>{$row['id']}</td><td>" . htmlspecialchars($row['project_title']) . "</td><td>" . htmlspecialchars($row['principal_investigator']) . "</td><td>" . htmlspecialchars($row['funding_agency']) . "</td><td>₹" . number_format($row['sanctioned_amount'], 2) . "</td></tr>";
            }
            ?>
        </table>
    </div>

    <div class="card full-width">
        <h2>R&D Financial Compliance Ledger (Transactional Expenditures)</h2>
        <table>
            <tr><th>Voucher ID</th><th>Charged Project ID</th><th>Account Head Category</th><th>Disbursed Value</th><th>Auditor Evaluation Notes</th></tr>
            <?php 
            $res = mysqli_query($conn, "SELECT * FROM project_expenses ORDER BY expense_id DESC");
            while($row = mysqli_fetch_assoc($res)) {
                echo "<tr><td>{$row['expense_id']}</td><td>ID {$row['project_id']}</td><td>{$row['expense_head']}</td><td>₹" . number_format($row['amount_spent'], 2) . "</td><td>" . htmlspecialchars($row['remarks']) . "</td></tr>";
            }
            ?>
        </table>
    </div>

</div>

</body>
</html>
