<!DOCTYPE html>
<html>
<head>
    <title>Interest Calculator</title>
</head>
<body>
    <h1>Simple & Compound Interest Calculator</h1>
    <form method="post">
        <label for="principal">Principal Amount:</label>
        <input type="number" name="principal" id="principal" step="0.01" required><br><br>

        <label for="rate">Rate of Interest (% per year):</label>
        <input type="number" name="rate" id="rate" step="0.01" required><br><br>

        <label for="time">Time Period (years):</label>
        <input type="number" name="time" id="time" step="0.01" required><br><br>

        <input type="submit" name="simple" value="Calculate Simple Interest">
        <input type="submit" name="compound" value="Calculate Compound Interest">
    </form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $principal = floatval($_POST['principal']);
    $rate = floatval($_POST['rate']);
    $time = floatval($_POST['time']);

    if (isset($_POST['simple'])) {
        // Simple Interest calculation
        $interest = ($principal * $rate * $time) / 100;
        $total = $principal + $interest;
        echo "<p><strong>Simple Interest:</strong> " . number_format($interest, 2) . "</p>";
        echo "<p><strong>Total Amount:</strong> " . number_format($total, 2) . "</p>";
    }

    if (isset($_POST['compound'])) {
        // Compound Interest calculation (compounded annually)
        $amount = $principal * pow((1 + $rate / 100), $time);
        $interest = $amount - $principal;
        echo "<p><strong>Compound Interest:</strong> " . number_format($interest, 2) . "</p>";
        echo "<p><strong>Total Amount:</strong> " . number_format($amount, 2) . "</p>";
    }
}
?>
</body>
</html>
