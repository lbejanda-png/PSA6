<!DOCTYPE html>
<html>

<head>
    <title>Dog List</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php
    $conn = new mysqli("localhost", "root", "", "psa6");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

   $result = $conn->query("SELECT d_name, d_breed, d_age, d_add, d_color, d_height, d_weight FROM dogs");

    $count = 1;
    ?>

    <div class="container">
        <h2>All Dogs</h2>

        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<div class='box'>";
                echo "<b>Dog " . $count++ . "</b><br>";
                echo "Name: " . $row['d_name'] . "<br>";
                echo "Breed: " . $row['d_breed'] . "<br>";
                echo "Age: " . $row['d_age'] . "<br>";
                echo "Address: " . $row['d_add'] . "<br>";
                echo "Color: " . $row['d_color'] . "<br>";
                echo "Height: " . $row['d_height'] . "<br>";
                echo "Weight: " . $row['d_weight'] . "<br>";
                echo "</div>";
            }
        } else {
            echo "No records found.";
        }
        ?>
        <a href="DogRegister.php" class="link-btn">Back to Register</a>

    </div>

</body>

</html>