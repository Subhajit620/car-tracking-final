<?php
session_start();

/* DATABASE CONNECTION */
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "car";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: ".$conn->connect_error); }

$error = '';

if(isset($_POST['register'])){
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $aadhaar = $_POST['aadhaar'];
    $address = $_POST['address'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Handle profile image upload
    if(isset($_FILES['owner_image']) && $_FILES['owner_image']['name'] != ''){
        $filename = time() . "_" . $_FILES['owner_image']['name'];
        $target = "uploads/" . $filename;
        move_uploaded_file($_FILES['owner_image']['tmp_name'], $target);
        $owner_image = $target;
    } else {
        $owner_image = 'uploads/user.png'; // default image
    }

    // Check if email exists
    $stmt = $conn->prepare("SELECT id FROM owners WHERE email=?");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $stmt->store_result();

    if($stmt->num_rows > 0){
        $error = "Email already registered!";
    } else {
        $stmt = $conn->prepare("INSERT INTO owners (full_name,email,phone,dob,gender,aadhaar,address,password,owner_image,registration_datetime) VALUES (?,?,?,?,?,?,?,?,?,NOW())");
        $stmt->bind_param("sssssssss",$full_name,$email,$phone,$dob,$gender,$aadhaar,$address,$password,$owner_image);

        if($stmt->execute()){
            $user_id = $conn->insert_id;
            $_SESSION['user_id'] = $user_id;
            $_SESSION['user_name'] = $full_name;
            $_SESSION['user_photo'] = $owner_image; // store uploaded pic path

            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Registration failed! Try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Owner Registration</title>
<style>
body { font-family: Arial; background:#f5f6fa; }
form { background:#fff; padding:20px; width:400px; margin:50px auto; border-radius:10px; box-shadow:0 0 10px #ccc; }
input, select, textarea { width:100%; padding:10px; margin:5px 0; border-radius:5px; border:1px solid #ccc; }
button { padding:10px 20px; border:none; border-radius:5px; background:#3498db; color:#fff; cursor:pointer; }
p.error { color:red; text-align:center; }
</style>
</head>
<body>
<form method="post" enctype="multipart/form-data">
    <h2>Owner Registration</h2>
    <input type="text" name="full_name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="phone" placeholder="Phone" required>
    <input type="date" name="dob" required>
    <select name="gender" required>
        <option value="">Select Gender</option>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
    </select>
    <input type="text" name="aadhaar" placeholder="Aadhaar Number" required>
    <textarea name="address" placeholder="Address" required></textarea>
    <input type="password" name="password" placeholder="Password" required>
    <input type="file" name="owner_image" accept="image/*">
    <button type="submit" name="register">Register</button>
    <?php if($error) echo "<p class='error'>$error</p>"; ?>
</form>
</body>
</html>
