<!DOCTYPE html>
<html>
<head>
    <title>AI Waste Management System</title>
</head>
<body>

<h2>Upload Waste Image</h2>

<form action="predict.php" method="POST" enctype="multipart/form-data">
    <input type="file" name="waste_image" required>
    <br><br>
    <button type="submit">Predict Waste Type</button>
</form>

</body>
</html>
