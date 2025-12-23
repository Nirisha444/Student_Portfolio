<?php
require "include/header.php";

$message = "";

function uploadPortfolioFile($file) {
    $uploadDir = "uploads/";
    
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $fileName = basename($file['name']);
    $targetFile = $uploadDir . $fileName;

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception("File upload error.");
    }

    if (!move_uploaded_file($file['tmp_name'], $targetFile)) {
        throw new Exception("Failed to save uploaded file.");
    }

    return $fileName;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        if (!isset($_FILES['portfolio']) || $_FILES['portfolio']['name'] == "") {
            throw new Exception("No file uploaded.");
        }

        $fileName = uploadPortfolioFile($_FILES['portfolio']);
        $message = "File uploaded successfully: " . $fileName;
    } catch (Exception $e) {
        $message = $e->getMessage();
    }
}
?>

<h2>Upload Portfolio</h2>

<form method="post" enctype="multipart/form-data">
    Select File:
    <input type="file" name="portfolio"><br><br>
    <button type="submit">Upload</button>
</form>

<p><?php echo $message; ?></p>

<?php require "include/footer.php"; ?>
