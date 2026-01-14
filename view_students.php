<?php
// Database configuration
$host = 'localhost';
$db   = 'school_db';
$user = 'root';
$pass = '123456'; 
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    // 1. Establish Connection
    $pdo = new PDO($dsn, $user, $pass, $options);

    // 2. Retrieve Records
    $stmt = $pdo->query("SELECT id, name, email, course FROM students");
    $students = $stmt->fetchAll();

} catch (\PDOException $e) {
    // Handle connection or query errors
    die("Database Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Records</title>
    <style>
        table { width: 80%; border-collapse: collapse; margin: 20px auto; font-family: sans-serif; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f4f4f4; }
        tr:nth-child(even) { background-color: #fafafa; }
        .no-records { text-align: center; color: #666; font-style: italic; }
    </style>
</head>
<body>

<h2 style="text-align: center;">Student Enrollment List</h2>

<?php if (count($students) > 0): ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email Address</th>
                <th>Course</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['course']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p class="no-records">No student records found in the database.</p>
<?php endif; ?>

</body>
</html>