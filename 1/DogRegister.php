<!DOCTYPE html>
<html>

<head>
    <title>Dog Register</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php
    $conn = new mysqli("localhost", "root", "", "psa6");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    if (isset($_POST['save'])) {
        $name = $_POST['name'];
        $breed = $_POST['breed'];
        $age = $_POST['age'];
        $address = $_POST['address'];
        $color = $_POST['color'];
        $height = $_POST['height'];
        $weight = $_POST['weight'];

        $sql = "INSERT INTO dogs (d_name, d_breed, d_age, d_add, d_color, d_height, d_weight)
            VALUES ('$name','$breed','$age','$address','$color','$height','$weight')";

        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Saved successfully!');</script>";
        } else {
            echo "Error: " . $conn->error;
        }
    }
    ?>

    <div class="container">
        <h2>Dog Information</h2>

        <form method="POST">
            Name:
            <input type="text" name="name" required>

            Breed:
            <input type="text" name="breed">

            Age:
            <input type="text" name="age">

            Address:
            <input type="text" name="address">

            Color:
            <input type="text" name="color">

            Height:
            <input type="text" name="height">

            Weight:
            <input type="text" name="weight">

            <button name="save">Save</button>
        </form>
        <a href="DogView.php" class="link-btn">View Dogs</a>

    </div>

</body>

</html>