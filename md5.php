<?php
if(isset($_POST['submit'])){
    $plain = $_POST['password'];
    $hashed = md5($plain);
    echo "<h3>Plain Password: $plain</h3>";
    echo "<h3>MD5 Hashed: $hashed</h3>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Password Generator</title>
</head>
<body>
    <h2>MD5 Password Generator</h2>
    <form method="post">
        <label>Enter Password:</label>
        <input type="text" name="password" required>
        <button type="submit" name="submit">Generate</button>
    </form>
</body>
</html>
