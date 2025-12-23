<?php
require "include/header.php";

if (!file_exists("students.txt")) {
    echo "No students found.";
    require "footer.php";
    exit;
}

$lines = file("students.txt");
?>

<h2>Student List</h2>

<?php foreach ($lines as $line): ?>
    <?php
        list($name, $email, $skills) = explode(",", trim($line));
        $skillsArray = explode("|", $skills);
    ?>
    <p>
        <strong>Name:</strong> <?php echo $name; ?><br>
        <strong>Email:</strong> <?php echo $email; ?><br>
        <strong>Skills:</strong>
        <ul>
            <?php foreach ($skillsArray as $skill): ?>
                <li><?php echo $skill; ?></li>
            <?php endforeach; ?>
        </ul>
    </p>
    <hr>
<?php endforeach; ?>

<?php require "include/footer.php"; ?>






