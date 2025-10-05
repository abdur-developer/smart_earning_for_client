<?php
    $name = "Who you?";
    if(isset($_REQUEST['name'])){
        $name = $_REQUEST['name'];

    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ban account</title>
    <link rel="stylesheet" href="bootstrap.min.css">
    <style>

    </style>
</head>
<body>
    <div class="container">
        <div class="d-flex justify-content-center mt-5">
            <div class="card mt-5">
                <div class="card-body">
                    <h4 class="card-title text-danger">Account Ban - <?= $name ?></h4>
                    <p class="card-text">
                        Your account was BANNED from admin. <br/>
                        The ban isn't PERMANENT and can be appealed..! 
                    </p>
                    <a href="helpline.php" class="card-link"><button class="btn btn-success">Continue</button></a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>