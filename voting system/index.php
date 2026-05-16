<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Voting System</title>
    <!--bootstrap-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body class="bg-dark">
    <h1 class="text-info text-center p-3">VOTING SYSTEM.</h1>
    <div class="bg-info" >
        <h3>SIGN IN </h3>
        <p><b>YOUR NEXT STEP TO CHOOSE YOUR DEMONS</b></p><br>
        <div class="bg-info">
            <form action="./actions/login.php" method="POST">
                <div>
                    <label for="form-label"> Email</label>
                    <input type="email" class="form-control" name="email" placeholder="Enter User Email." required><br><br>
                </div>
                <div>
                    <label for="form-label">Password</label>
                    <input type="password" class="form-control" name="password" placeholder="Enter Users Password" required><br><br>
                </div>
                <div>
                    <label for="form-label">Sector</label>
                    <select name="std">
                        <option value="officer">Officer</option>
                        <option value="voter">Voter</option>
                    </select><br><br>
                </div>
                <div>
                    <button type="submit" class = "btn btn-primary">Sign In</button>
                </div>
            </form>
            <p><i>Don't have an account?<a href="./mains/register.php">Click here to SIGN UP</a></p>
        </div>
    </div>
    
</body>
</html>