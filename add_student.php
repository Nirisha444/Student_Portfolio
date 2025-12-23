<?php
require "include/header.php"; 

$message = "";

// Helper functions
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function cleanSkills($skillsInput) {
    $skills = explode(",", $skillsInput);
    return array_map('trim', $skills);
}

function saveStudent($name, $email, $skillsArray) {
    $line = $name . "," . $email . "," . implode("|", $skillsArray) . "\n";
    file_put_contents("students.txt", $line, FILE_APPEND); 
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $name = trim($_POST['name']); 
        $email = trim($_POST['email']);
        $skillsInput = trim($_POST['skills']);

        if (empty($name) || empty($email) || empty($skillsInput)) {
            throw new Exception("All fields are required.");
        }

        if (!validateEmail($email)) {
            throw new Exception("Invalid email format.");
        }

        $skillsArray = cleanSkills($skillsInput);
        saveStudent($name, $email, $skillsArray);

        $message = "Student added successfully!";
    } catch (Exception $e) {
        $message = $e->getMessage();
    }
}
?>
<h2>Add Student</h2>

<form method="post">
    Name: <input type="text" name="name"><br><br>
    Email: <input type="text" name="email"><br><br>
    Skills (comma separated): <input type="text" name="skills"><br><br>
    <button type="submit">Save</button>
</form>

<p><?php echo $message; ?></p>

<?php require "include/footer.php"; ?>

