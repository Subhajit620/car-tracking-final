<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost","root","","car");
if ($conn->connect_error) die("DB Error");

$user_id = $_SESSION['user_id'];
$msg = "";

$stmt = $conn->prepare("SELECT * FROM owners WHERE id=?");
$stmt->bind_param("i",$user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (isset($_POST['update'])) {

    $full_name = $_POST['full_name'];
    $email     = $_POST['email'];
    $phone     = $_POST['phone'];
    $dob       = $_POST['dob'];
    $gender    = $_POST['gender'];
    $aadhaar   = $_POST['aadhaar'];
    $address   = $_POST['address'];

    $password = !empty($_POST['password'])
        ? password_hash($_POST['password'], PASSWORD_DEFAULT)
        : $user['password'];

    if (!empty($_FILES['owner_image']['name'])) {
        $img = time().'_'.$_FILES['owner_image']['name'];
        move_uploaded_file($_FILES['owner_image']['tmp_name'], "uploads/".$img);
    } else {
        $img = $user['owner_image'];
    }

    $stmt = $conn->prepare("
        UPDATE owners SET
        full_name=?, email=?, phone=?, dob=?, gender=?, aadhaar=?,
        address=?, password=?, owner_image=? WHERE id=?
    ");
    $stmt->bind_param(
        "sssssssssi",
        $full_name,$email,$phone,$dob,$gender,$aadhaar,
        $address,$password,$img,$user_id
    );
    $stmt->execute();

    $msg = "Profile updated successfully!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Profile</title>
<link rel="stylesheet" href="owner_profile_edit.css">
</head>
<body>

<div class="container">

    <!-- LOGO ON TOP -->
    <div class="logo-container">
       <img src="car_img/carlogo.png" class="form-logo" alt="Logo">
    </div>

    <h2>Edit Profile</h2>

    <?php if($msg): ?><div class="popup"><?= $msg ?></div><?php endif; ?>

    <form method="POST" enctype="multipart/form-data" autocomplete="off">

        <!-- Hidden fields to prevent browser autofill -->
        <input type="text" style="display:none">
        <input type="password" style="display:none">

        <div class="field">
            <input type="text" name="full_name" placeholder=" " required>
            <label>Full Name</label>
        </div>

        <div class="field">
            <input type="email" name="email" placeholder=" " required>
            <label>Email</label>
        </div>

        <div class="field">
            <input type="tel" name="phone" pattern="[0-9]{10}" placeholder=" " required>
            <label>Phone</label>
        </div>

        <div class="field">
            <input type="date" name="dob" placeholder=" " required>
            <label>DOB</label>
        </div>

        <div class="field">
            <select name="gender" required>
                <option value=""></option>
                <option>Male</option>
                <option>Female</option>
                <option>Other</option>
            </select>
            <label>Gender</label>
        </div>

        <div class="field">
            <input type="text" name="aadhaar" maxlength="12" placeholder=" " required>
            <label>Aadhaar</label>
        </div>

        <div class="field full">
            <textarea name="address" placeholder=" " required></textarea>
            <label>Address</label>
        </div>

        <div class="field">
            <input type="password" name="password" placeholder=" ">
            <label>New Password (optional)</label>
        </div>

        <div class="field">
            <input type="file" name="owner_image">
            <label>Profile Image</label>
        </div>

        <button name="update">Update</button>
    </form>
</div>

<script>
const popup = document.querySelector('.popup');
if(popup){
    setTimeout(()=>{ popup.style.display='none'; }, 2500);
}
</script>

</body>
</html>
