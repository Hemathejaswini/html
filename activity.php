<?php
require_once "config.php";
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) { header("location: index.php"); exit; }
$user_language = '';
$sql_fetch_lang = "SELECT language FROM users WHERE id = ?";
if ($stmt_fetch = mysqli_prepare($link, $sql_fetch_lang)) {
    mysqli_stmt_bind_param($stmt_fetch, "i", $_SESSION["id"]);
    if (mysqli_stmt_execute($stmt_fetch)) {
        mysqli_stmt_bind_result($stmt_fetch, $db_language);
        if (mysqli_stmt_fetch($stmt_fetch)) { $user_language = $db_language; }
    }
    mysqli_stmt_close($stmt_fetch);
}
$action = 'viewed_activity_log';
$details = $user_language;
$sql_vulnerable_insert = "INSERT INTO activity_log (user_id, action, details) VALUES ({$_SESSION['id']}, '{$action}', {$details})";
mysqli_query($link, $sql_vulnerable_insert);
$activity_logs = [];
$sql_fetch_logs = "SELECT action, details, log_time FROM activity_log WHERE user_id = ? ORDER BY log_time DESC";
if ($stmt_logs = mysqli_prepare($link, $sql_fetch_logs)) {
    mysqli_stmt_bind_param($stmt_logs, "i", $_SESSION["id"]);
    if (mysqli_stmt_execute($stmt_logs)) {
        $result = mysqli_stmt_get_result($stmt_logs);
        while ($row = mysqli_fetch_assoc($result)) { $activity_logs[] = $row; }
    }
    mysqli_stmt_close($stmt_logs);
}
?>
<?php include 'header.php'; ?>
<h1>Your Account Activity</h1>
<p>A new log entry is created each time you visit this page.</p>
<table>
    <thead><tr><th>Timestamp</th><th>Action</th><th>Details</th></tr></thead>
    <tbody>
        <?php foreach ($activity_logs as $log): ?>
            <tr>
                <td><?php echo htmlspecialchars($log['log_time']); ?></td>
                <td><?php echo htmlspecialchars($log['action']); ?></td>
                <td><?php echo htmlspecialchars($log['details']); ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php include 'footer.php'; ?>
