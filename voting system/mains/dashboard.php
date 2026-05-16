<?php
session_start();
$data = $_SESSION['data'];
if (!isset($_SESSION['data'])) {
    header('location: ../ ');
}

if ($_SESSION['status'] == 1) {
    $status = "<b class = 'text-success'>Voted</b>";

}else {
    $status = "<b class = 'text-danger'>Not Voted</b>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashing</title>
    <!--bootstrap link-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body class="bg-secondary text-light">
    <div class="container my-5">
        <h1><i>WELCOME.</i></h1>
        <p><b>You're One Step To Making A Choice.</b></p><br>
        <h2 class="text-center">VOTING SYSTEM.</h2><br>
        <a href="../" class="p-3"><button><i>Back</i></button></a>
        <a href="../mains/logout.php" class="p-3"><button><i>Sign Out</i></button></a><br>

        <!---Officers-->
        <div class="row my-5">
            <div class="col-md-7">
                <?php
                
                if (isset($_SESSION['officers'])) {
                    $officers = $_SESSION['officers'];
                    for ($i=0; $i < count($officers); $i++) {
                        ?> 
                        <div class="row">
                    <div class="col-md-4">
                        <img src="../uploads/<?php echo $officers[$i]['photo']?>" alt="Officer image" style = "max-width: 100px; max-height: 100px; object-fit:contain;">
                    </div>
                    <div class="col-md-8">
                        <strong class="h5 text-dark">Officer's Name:</strong>
                        <?php echo $officers[$i]['username']?><br>
                        <strong class="h5 text-dark">Votes:</strong><br>
                        <?php echo $officers[$i]['votes']?>
                    </div>
                </div>
                <!---to updated if officer is voted-->
                <form action="../actions/voting.php" method="post">
                    <input type="hidden" name = "officer_votes" value="<?php echo $officers[$i]['votes']?>"  >
                    <input type="hidden" name = "officer_id" value="<?php echo $officers[$i]['id']?>"  >
                    
                    <?php
                    if ($_SESSION['status'] == 1 ) {
                        ?>
                        <button class="bg-success disabled my-3 px-3 text-white">VOTED</button>
                        <?PHP 
                    }else {
                        ?>
                        <button class="bg-danger my-3 px-3 text-white" type="submit">Vote</button>
                        <?php
                    }
                    ?>

                </form>
                <hr>

                <?php
                    }
                }else {
                    ?>
                    <div class="container">
                        <p>No Officer Available</p>
                    </div>
                <?php
                }
                
                
                ?>
                
                
            </div>
            <div class="col-md-5">
                <!---Profile-->
                <img src="../uploads/<?php echo $data['photo']?>" alt="user image" style = "max-width: 100px; max-height: 100px; object-fit:contain;">
                <br><br>
                <strong class="h5 text-dark">Voter's Name:</strong>
                <?php echo $data['username']?>
                <br><br>
                <strong class="h5 text-dark">Email:</strong>
                <?php echo $data['email']?>
                <br><br>
                <strong class="h5 text-dark">status:</strong>
                <?php echo $status ?>
                <br><br>


            </div>
        </div>
    </div>
    

</body>
</html>