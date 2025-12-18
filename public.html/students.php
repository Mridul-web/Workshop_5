<?php
require_once "includes/header.php";

$studentsFile = "students.txt";
$students = [];

if (file_exists($studentsFile)) {
    $lines = file($studentsFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        $parts = explode("|", $line);

        if (count($parts) === 3) {
            $students[] = [
                "name" => trim($parts[0]),
                "email" => trim($parts[1]),
                "skills" => trim($parts[2])
            ];
        }
    }
}
?>

<h2>Student List</h2>

<?php if (empty($students)): ?>
    <p>No students found.</p>
<?php else: ?>
    <table border="1" cellpadding="8">
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Skills</th>
        </tr>

        <?php foreach ($students as $student): ?>
            <tr>
                <td><?php echo htmlspecialchars($student["name"]); ?></td>
                <td><?php echo htmlspecialchars($student["email"]); ?></td>
                <td><?php echo htmlspecialchars($student["skills"]); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<?php
require_once "includes/footer.php";
?>
