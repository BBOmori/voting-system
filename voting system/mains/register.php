<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reg.Form</title>
    <!--bootstrap link-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body class="bg-dark text-white">
    <div>
        <H1>VOTING SYSTEM</H1>
        <h3><p><b>AN OPTION TO CHOOSE!!!</b></p></h3>
    </div><br>
    <form action="../actions/registration.php" method="post" enctype="multipart/form-data">
        <div class="p-3">
            <p><b>SIGN UP.</b></p>
            <div>
                <label for="">Username</label>
                <input type="text" name="username" placeholder="Enter iconic username" required>
            </div><br>
            <div>
                <label for="">Email</label>
                <input type="email" name="email" placeholder="Enter a functioning email" required>
            </div><br>
            <div>
                <label for="">Phone Number</label>
                <input type="text" name="phone_number" placeholder="Enter valid phone number" maxlength="11" minlength="11" required>
            </div><br>
            <div>
                <label for="">Password</label>
                <input type="password" name="password" placeholder="password" required>
            </div><br>
            <div>
                <label for="">Confirm Password</label>
                <input type="password" name="confirm_password" placeholder="password" required>
            </div><br>
            <div>
                <label for="">Photo</label>
                <input type="file" name="photo">
            </div><br>
            <div>
                <label for="form select">Sector</label>
                <select name="std">
                    <option value="officer">Officer</option>
                    <option value="voter">Voter</option>
                </select>
            </div><br>
            <button class="btn btn-dark" type = "submit">Sign Up</button>
        </div><br>
    </form>
    <p><i>Aleady have an account?<a href="../"> click here to SIGN IN</i></a></p>
</body>
</html>