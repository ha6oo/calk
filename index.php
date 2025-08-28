<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <form method="post" action= "main.php" >
       <input type="number" name="firstNumber" placeholder="enter number first" required><br>

       <label></label>
       <select name="operator" required>
        <option value="" >select operator</option>
        <option value="+" >add</option>
        <option value="-" >diff</option>
        <option value="*" >product</option>
        <option value="/" >div</option>
       </select><br>

       <input type="number" name="secondNumber" placeholder="enter number second" required><br>

        <button type="submit">calculate</button>
    </form>

</body>
</html>