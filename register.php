
<?php
include('admin/inc/essentials.php');
include('admin/inc/db_config.php');
include('admin/inc/links.php');
session_start();
if (isset($_POST['register'])) {

    $name = $_POST['full_name'];
    $phone = $_POST['phone_number'];
    $email = $_POST['email'];
    $dob = $_POST['date_of_birth'];
    $address = $_POST['address'];
    $pincode = $_POST['pincode'];
    $password = $_POST['password'];
    $hash = password_hash("$password", PASSWORD_BCRYPT);

    $query = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) >= 1) {
        session_destroy();
        echo "<script>alert('Account already exists!');</script>";
        redirect('index.php');
    } else {
        $sql = "INSERT INTO `users` (`full_name`, `phone`, `dob`, `password`, `email`, `address`,`pincode`) VALUES ('$name','$phone', '$dob','$hash', '$email', '$address', '$pincode')";
        $sql_run = mysqli_query($con, $sql);

        if ($sql_run) {
            session_destroy();
            echo "<script>alert('Account Created:D');</script>";
            redirect('  .php');
        } else {
            session_destroy();
            echo "<script>alert('Error, Server Down :(');</script>";
        }
    }
}

?>

<?php
/* session_start();
include('admin/db_config.php'); // Include your database connection file

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve form data
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone_number = $_POST['phone_number'];
    $address = $_POST['address'];
    $pincode = $_POST['pincode'];
    $date_of_birth = $_POST['date_of_birth'];
    $password = $_POST['password'];

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO users (full_name, email, phone, address, pincode, dob, password) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssisiss", $full_name, $email, $phone_number, $address, $pincode, $date_of_birth, $hashed_password);

    // Execute the statement
    if ($stmt->execute()) {
        $_SESSION['message'] = "Registration successful!";
        header("Location: login.php"); // Redirect to login page
    } else {
        $_SESSION['message'] = "Error: " . $stmt->error;
        header("Location: register.php");
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
}
?> 

*/
