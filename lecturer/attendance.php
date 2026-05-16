<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'lecturer') {
    header("Location: ../index.html");
    exit;
}

$lecturerId = $_SESSION['user_id'];

$sql = "
    SELECT 
        s.session_id,
        s.created_at,
        s.expires_at,
        COUNT(a.id) AS attendance_count
    FROM sessions s
    LEFT JOIN attendance a ON s.session_id = a.session_id
    WHERE s.lecturer_id = ?
    GROUP BY s.id, s.session_id, s.created_at, s.expires_at
    ORDER BY s.id DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $lecturerId);
$stmt->execute();
$result = $stmt->get_result();

function sessionStatus($expiresAt) {
    return time() <= (int)$expiresAt ? "Live" : "Expired";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lecturer Attendance Records</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
    <header class="topbar">
        <div class="brand">
            <div class="brand-mark">N</div>
            <div>
                <h1>NUST Attendance</h1>
                <p>Attendance Records</p>
            </div>
        </div>

        <div class="topbar-right">
            <div class="user-chip">
                <span class="user-avatar">
                    <?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?>
                </span>
                <div>
                    <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong>
                    <small>Lecturer</small>
                </div>
            </div>

            <a href="../auth/logout.php" class="logout-btn">Logout</a>
        </div>
    </header>

    <main class="dashboard-shell">
        <section class="panel-card">
            <div class="panel-header">
                <div>
                    <p class="panel-kicker">Records</p>
                    <h3>Attendance Sessions</h3>
                </div>
                <a href="dashboard.php" class="secondary-btn">Back to Dashboard</a>
            </div>

            <div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Session ID</th>
                <th>Date Created</th>
                <th>Expires At</th>
                <th>Attendance Count</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['session_id']); ?></td>
                        <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                        <td><?php echo date("Y-m-d H:i:s", (int)$row['expires_at']); ?></td>
                        <td><?php echo (int)$row['attendance_count']; ?></td>
                        <td>
                            <?php if (sessionStatus($row['expires_at']) === "Live"): ?>
                                <span class="table-badge present">Live</span>
                            <?php else: ?>
                                <span class="table-badge absent">Expired</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a class="link-btn" href="session_details.php?session_id=<?php echo urlencode($row['session_id']); ?>">
                                View
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">No attendance sessions found yet.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
        </section>
    </main>
</body>
</html>