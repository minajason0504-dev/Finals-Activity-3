<!DOCTYPE html>
<html>
<body>

<h2>Student Registration Form</h2>

<?php

$name = $email = $gender = $course = $message = "";
$hobbies = [];
    _METHOD"] == "POST") {

    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $message = htmlspecialchars($_POST["message"]);

    if(empty($name)) {
        $errors[] = "Name is required";
    }

    if(empty($email)) {
        $errors[] = "Email is required";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }

    if(empty($_POST["gender"])) {
        $errors[] = "Gender is required";
    } else {
        $gender = $_POST["gender"];
    }

    if(empty($_POST["course"])) {
        $errors[] = "Course is required";
    } else {
        $course = $_POST["course"];
    }

    if(empty($_POST["hobbies"])) {
        $errors[] = "At least one hobby is required";
    } else {
        $hobbies = $_POST["hobbies"];
    }

    if(empty($message)) {
        $errors[] = "Message is required";
    }

}
?>

<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">

    Name:
    <input type="text" name="name" value="<?php echo $name; ?>"><br><br>

    Email:
    <input type="text" name="email" value="<?php echo $email; ?>"><br><br>

    Gender:<br>
    <input type="radio" name="gender" value="Male"
    <?php if($gender == "Male") echo "checked"; ?>> Male<br>

    <input type="radio" name="gender" value="Female"
    <?php if($gender == "Female") echo "checked"; ?>> Female<br><br>

    Course:
    <select name="course">
        <option value="">--Select Course--</option>
        <option value="BSIT" <?php if($course=="BSIT") echo "selected"; ?>>BSIT</option>
        <option value="BSCS" <?php if($course=="BSCS") echo "selected"; ?>>BSCS</option>
        <option value="BSEd" <?php if($course=="BSEd") echo "selected"; ?>>BSEd</option>
        <option value="BSBA" <?php if($course=="BSBA") echo "selected"; ?>>BSBA</option>
    </select><br><br>

    Hobbies:<br>
    <input type="checkbox" name="hobbies[]" value="Reading"
    <?php if(in_array("Reading", $hobbies)) echo "checked"; ?>> Reading<br>

    <input type="checkbox" name="hobbies[]" value="Gaming"
    <?php if(in_array("Gaming", $hobbies)) echo "checked"; ?>> Gaming<br>

    <input type="checkbox" name="hobbies[]" value="Sports"
    <?php if(in_array("Sports", $hobbies)) echo "checked"; ?>> Sports<br>

    <input type="checkbox" name="hobbies[]" value="Music"
    <?php if(in_array("Music", $hobbies)) echo "checked"; ?>> Music<br><br>

    Message:<br>
    <textarea name="message"><?php echo $message; ?></textarea><br><br>

    <input type="submit" value="Submit">

</form>

<hr>

<?php

if($_SERVER["REQUEST_METHOD"] == "POST") {

    if(!empty($errors)) {
        echo "<h3 style='color:red;'>Errors:</h3>";
        foreach($errors as $error) {
            echo "• " . $error . "<br>";
        }
    } else {
        echo "<h3>Submitted Data:</h3>";

        echo "Name: $name <br>";
        echo "Email: $email <br>";
        echo "Gender: $gender <br>";
        echo "Course: $course <br>";

        echo "Hobbies: ";
        foreach($hobbies as $hobby) {
            echo $hobby . " ";
        }

        echo "<br>Message: " . nl2br($message);
    }
}
?>

</body>
</html>