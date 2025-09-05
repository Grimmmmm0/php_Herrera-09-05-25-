<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>BMI Result</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <div class="container">

<?php

if ($_SERVER['REQUEST_METHOD'] == "POST") {
   
    $weight = $_POST['weight'];
    $height = $_POST['height'];

   
    $bmi = $weight / ($height * $height);

   
    if ($bmi < 18.5) {
        $status = "Underweight";
        $status_class = "text-primary";  
    } elseif ($bmi >= 18.5 && $bmi <= 24.9) {
        $status = "Normal";
        $status_class = "text-success"; 
    } elseif ($bmi >= 25.0 && $bmi <= 29.9) {
        $status = "Overweight";
        $status_class = "text-warning";  
    } else {
        $status = "Obese";
        $status_class = "text-danger";
    }
} else {
    echo"<div class='alert alert-danger'>EKIS KA MAN</div>";
    exit;
}
?>
    <div class="card shadow mt-5">
      <div class="card-header text-center bg-success text-white" >
        BMI Result
      </div>
      <div class="card-body">

        
        <div class="mb-3">
            <label class="form-label">Your BMI:</label>
            <h3 class="text-center "<?php echo $status_class; ?>><?php echo number_format($bmi, 2); ?></h3>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Status:</label>
            <h5 class="text-center <?php echo $status_class; ?>"><?php echo $status; ?></h5>
        </div>

        <div class="btns mt-4 d-flex justify-content-end gap-2">
            <a href="index.php" class="btn btn-secondary">Back to Calculator</a>
            <button class="btn btn-outline-success" onclick="window.print()">Print BMI Result</button>
        </div>

      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
