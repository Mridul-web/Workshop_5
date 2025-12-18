<?php
require_once "includes/header.php";
require_once "includes/functions.php";

$name = "";
$email = "";
$skills = "";
$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    try {
        // Get and trim input for any trailong white spaces
        $name = trim($_POST["name"]);
        $email = trim($_POST["email"]);
        $skills = trim($_POST["skills"]);

        // Basic validation if user has left the fields empty

        if (empty($name) || empty($email) || empty($skills)) {
            throw new Exception("Missing field, Please verify.");
        }

        // Custom functions used from function.php
        $formattedName = formatName($name);

        if (!validateEmail($email)) {
            throw new Exception("Invalid email address.");
        }

        $skillsArray = cleanSkills($skills);

        // Save to file

        saveStudent($formattedName, $email, $skillsArray);

        $message = "Student information is saved successfully.";

        // Clearing form after success
        $name = $email = $skills = "";

    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>

<h2>Add Student</h2>

<?php if (!empty($message)): ?>
    <p style="color: green;"><?php echo $message; ?></p>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <p style="color: red;"><?php echo $error; ?></p>
<?php endif; ?>

<form method="post" action="">
    <label>Name:</label><br>
    <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>"><br><br>

    <label>Email:</label><br>
    <input type="text" name="email" value="<?php echo htmlspecialchars($email); ?>"><br><br>

    <label>Skills (comma separated):</label><br>
    <input type="text" name="skills" value="<?php echo htmlspecialchars($skills); ?>"><br><br>

    <button type="submit">Save Student</button>
</form>

<?php
require_once "includes/footer.php";
?>