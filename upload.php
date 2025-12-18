<?php
require_once "includes/header.php";
require_once "includes/functions.php";

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    try {
        if (!isset($_FILES["portfolio"])) { // portfolio is defined below in the input field.
            throw new Exception("No file uploaded.");
        }

        $newFileName = uploadPortfolioFile($_FILES["portfolio"]);
        $message = "Portfolio uploaded successfully. File name: " . $newFileName;

    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>

<h2>Upload Portfolio</h2>

<?php if (!empty($message)): ?>
    <p style="color: green;"><?php echo htmlspecialchars($message); ?></p>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <p style="color: red;"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
    <label>Select Portfolio File (PDF, JPG, PNG | Max 2MB):</label><br><br>

    <input type="file" name="portfolio" required><br><br>

    <button type="submit">Upload File</button>
</form>

<?php
require_once "includes/footer.php";
?>
