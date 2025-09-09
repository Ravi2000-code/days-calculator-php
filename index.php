<?php
$ageInDays = "";
$message = "";

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $userName   = $_POST['userName'];
    $birthYear  = $_POST['birthYear'];
    $currentYear = $_POST['currentYear'];

    if (!empty($userName) && !empty($birthYear) && !empty($currentYear)) {
        // Calculate days lived (approx, ignoring leap years)
        $ageInDays = (($currentYear - $birthYear) * 365);

        $message = $userName . " has been on earth for " . $ageInDays . " days 🤣🚀🔥";
    } else {
        $message = "⚠️ Please fill all fields!";
    }
}
?>

<!Doctype html>
<html>
<head>
    <meta charset="UTF-8" />
    <title>Days Calculator with PHP</title>
    <script src="bootstrap/js/jquery-3.4.0.js"></script>
    <script src="bootstrap/js/popper.min.js"></script>
    <script src="bootstrap/js/bootstrap.js"></script>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.css" />
    <style>
        body {
            background: #f8f9fa;
            font-family: Arial, sans-serif;
        }
        .main-container {
            margin-top: 80px;
        }
        .result-card {
            text-align: center;
            border-radius: 15px;
            box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
            padding: 20px;
            background: #fff;
        }
        .result-card h2 {
            font-size: 28px;
            font-weight: bold;
            color: #333;
        }
        .form-container {
            margin-top: 30px;
            padding: 20px;
            border-radius: 15px;
            background: #fff;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.05);
        }
        .btn-primary {
            width: 100%;
            border-radius: 10px;
            font-size: 18px;
            padding: 10px;
        }
        label {
            font-weight: 600;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container main-container">
        <div class="result-card">
            <h2>
                <?php echo $message; ?>
            </h2>
        </div>

        <div class="form-container">
            <form action="index.php" method="POST">
                <div class="form-group">
                    <label>Enter Name</label>
                    <input type="text" class="form-control" placeholder="Enter Name" name="userName">
                </div>
                <div class="form-group">
                    <label>Input Year of Birth</label>
                    <input type="text" class="form-control" placeholder="Enter Year of Birth" name="birthYear">
                </div>
                <div class="form-group">
                    <label>Enter Current Year</label>
                    <input type="text" class="form-control" placeholder="Enter Current Year" name="currentYear">
                </div>
                <button type="submit" class="btn btn-primary" name="submit">Calculate</button>
            </form>
        </div>
    </div>
</body>
</html>
