<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

if (!isset($_SESSION['student_logged_in'])) {
    header("Location: student_login.php");
    exit();
}

$studentName = $_SESSION['student_name'];
$studentId = $_SESSION['student_id'];

$latestTicket = null;
$position = null;
$ticketHistory = [];

$sql = "SELECT * FROM queue_tickets WHERE student_id = ? ORDER BY id DESC LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $studentId);
$stmt->execute();
$result = $stmt->get_result();
$latestTicket = $result->fetch_assoc();
$stmt->close();

if ($latestTicket && $latestTicket['status'] === 'waiting') {
    $ticketId = $latestTicket['id'];

    $posSql = "SELECT COUNT(*) AS position
               FROM queue_tickets
               WHERE service_type = ?
               AND status = 'waiting'
               AND id <= ?";
    $stmt = $conn->prepare($posSql);
    $stmt->bind_param("si", $latestTicket['service_type'], $ticketId);
    $stmt->execute();
    $posResult = $stmt->get_result();
    $positionRow = $posResult->fetch_assoc();
    $position = $positionRow['position'];
    $stmt->close();
}

$historySql = "SELECT * FROM queue_tickets WHERE student_id = ? ORDER BY id DESC";
$stmt = $conn->prepare($historySql);
$stmt->bind_param("s", $studentId);
$stmt->execute();
$historyResult = $stmt->get_result();

while ($row = $historyResult->fetch_assoc()) {
    $ticketHistory[] = $row;
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="top-bar">
            <div>
                <h1>Student Dashboard</h1>
                <p>Welcome, <?php echo htmlspecialchars($studentName); ?> (<?php echo htmlspecialchars($studentId); ?>)</p>
            </div>
            <a href="student_logout.php" class="btn danger">Logout</a>
        </div>

        <div class="card-grid modern-grid">
            <div class="feature-card">
                <div class="feature-icon">🎫</div>
                <h2>Take Ticket</h2>
                <p>Create a new virtual ticket for a university service.</p>
                <a href="take_ticket.php" class="btn">Take Ticket</a>
            </div>

            <div class="feature-card">
                <div class="feature-icon">📍</div>
                <h2>Check Full Status</h2>
                <p>Open the ticket status page and search your ticket.</p>
                <a href="ticket_status.php" class="btn secondary">Open Status Page</a>
            </div>
        </div>

        

        <div class="table-card">
            <h2>My Ticket History</h2>

            <?php if (!empty($ticketHistory)): ?>
                <table>
                    <tr>
                        <th>Ticket Number</th>
                        <th>Service</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>

                    <?php foreach ($ticketHistory as $ticket): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($ticket['ticket_number']); ?></td>
                            <td><?php echo htmlspecialchars($ticket['service_type']); ?></td>
                            <td><?php echo htmlspecialchars(ucfirst($ticket['status'])); ?></td>
                            <td><?php echo htmlspecialchars($ticket['created_at']); ?></td>
                            <td>
                                <a href="ticket_status.php?search=<?php echo urlencode($ticket['ticket_number']); ?>" class="mini-btn">
                                    View
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php else: ?>
                <p>No ticket history found.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>