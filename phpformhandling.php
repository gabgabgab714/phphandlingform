<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>PHP Form Handling</title>
<style>
body { font-family: Arial; background: #f4f4f4; margin: 20px; }
h1 { text-align: center; }
form, .exercise {
background: #fff; padding: 15px; margin: 15px auto; width: 80%;
border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}
h3 { color: #333; border-bottom: 1px solid #ddd; }
input[type=text], input[type=number] {
padding: 5px; width: 150px; margin-right: 5px;
}
</style>
</head>
<body>
<h1>PHP Form Handling Exercises</h1>

<!-- 1. Introduce Yourself -->
<div class="exercise">
<h3>1. Introduce Yourself</h3>
<form method="post">
Name: <input type="text" name="name">
Age: <input type="number" name="age">
Color: <input type="text" name="color">
<input type="submit" name="intro" value="Submit">
</form>
<?php
if (isset($_POST['intro'])) {
$n = $_POST['name']; $a = $_POST['age']; $c = $_POST['color'];
echo "<p>Hi, I'm $n, I am $a years old, and my favorite color is $c.</p>";
}
?>
</div>

<!-- 2. Simple Math -->
<div class="exercise">
<h3>2. Simple Math</h3>
<form method="post">
A: <input type="number" name="a"> B: <input type="number" name="b">
<input type="submit" name="math" value="Calculate">
</form>
<?php
if (isset($_POST['math'])) {
$a=$_POST['a']; $b=$_POST['b'];
echo "<p>Sum: ".($a+$b)."<br>Diff: ".($a-$b)."<br>Prod: ".($a*$b)."<br>Quot: ".($a/$b)."</p>";
}
?>
</div>

<!-- 3. Area and Perimeter -->
<div class="exercise">
<h3>3. Rectangle</h3>
<form method="post">
Length: <input type="number" name="l"> Width: <input type="number" name="w">
<input type="submit" name="rect" value="Solve">
</form>
<?php
if (isset($_POST['rect'])) {
$l=$_POST['l']; $w=$_POST['w'];
echo "<p>Area: ".($l*$w)."<br>Perimeter: ".(2*($l+$w))."</p>";
}
?>
</div>

<!-- 4. Temp Converter -->
<div class="exercise">
<h3>4. Temperature</h3>
<form method="post">
Celsius: <input type="number" name="c">
<input type="submit" name="temp" value="Convert">
</form>
<?php
if (isset($_POST['temp'])) {
$c=$_POST['c']; $f=($c*9/5)+32;
echo "<p>$c °C = $f °F</p>";
}
?>
</div>

<!-- 5. Swap -->
<div class="exercise">
<h3>5. Swap Variables</h3>
<form method="post">
X: <input type="number" name="x"> Y: <input type="number" name="y">
<input type="submit" name="swap" value="Swap">
</form>
<?php
if (isset($_POST['swap'])) {
$x=$_POST['x']; $y=$_POST['y'];
$t=$x; $x=$y; $y=$t;
echo "<p>After swapping: x=$x, y=$y</p>";
}
?>
</div>

<!-- 6. Salary -->
<div class="exercise">
<h3>6. Salary Calculator</h3>
<form method="post">
Basic: <input type="number" name="b"> Allowance: <input type="number" name="a"> Deduction: <input type="number" name="d">
<input type="submit" name="sal" value="Compute">
</form>
<?php
if (isset($_POST['sal'])) {
echo "<p>Net Salary: ₱".($_POST['b']+$_POST['a']-$_POST['d'])."</p>";
}
?>
</div>

<!-- 7. BMI -->
<div class="exercise">
<h3>7. BMI Calculator</h3>
<form method="post">
Weight(kg): <input type="number" step="0.1" name="w">
Height(m): <input type="number" step="0.01" name="h">
<input type="submit" name="bmi" value="Check">
</form>
<?php
if (isset($_POST['bmi'])) {
$b=$_POST['w']/($_POST['h']*$_POST['h']);
echo "<p>BMI: ".round($b,2)."</p>";
}
?>
</div>

<!-- 8. String -->
<div class="exercise">
<h3>8. String Manipulation</h3>
<form method="post">
Sentence: <input type="text" name="s">
<input type="submit" name="str" value="Analyze">
</form>
<?php
if (isset($_POST['str'])) {
$s=$_POST['s'];
echo "<p>Chars: ".strlen($s)."<br>Words: ".str_word_count($s)."<br>Upper: ".strtoupper($s)."</p>";
}
?>
</div>

<!-- 9. Bank -->
<div class="exercise">
<h3>9. Bank Account</h3>
<form method="post">
Bal: <input type="number" name="bal"> Dep: <input type="number" name="dep"> Wdr: <input type="number" name="wdr">
<input type="submit" name="bank" value="Compute">
</form>
<?php
if (isset($_POST['bank'])) {
echo "<p>Final Bal: ₱".($_POST['bal']+$_POST['dep']-$_POST['wdr'])."</p>";
}
?>
</div>

<!-- 10. Grade -->
<div class="exercise">
<h3>10. Grading System</h3>
<form method="post">
Math: <input type="number" name="m"> Eng: <input type="number" name="e"> Sci: <input type="number" name="s">
<input type="submit" name="grade" value="Average">
</form>
<?php
if (isset($_POST['grade'])) {
$avg=($_POST['m']+$_POST['e']+$_POST['s'])/3;
$g=($avg>=90?"A":($avg>=80?"B":($avg>=70?"C":($avg>=60?"D":"F"))));
echo "<p>Average: ".round($avg,2)." Grade: $g</p>";
}
?>
</div>

<!-- 11. Currency -->
<div class="exercise">
<h3>11. Currency Converter</h3>
<form method="post">
PHP: <input type="number" name="p">
<input type="submit" name="curr" value="Convert">
</form>
<?php
if (isset($_POST['curr'])) {
$p=$_POST['p'];
echo "<p>₱$p = $".round($p*0.018,2)." USD<br>₱$p = €".round($p*0.017,2)." EUR</p>";
}
?>
</div>

<!-- 12. Travel Cost -->
<div class="exercise">
<h3>12. Travel Cost</h3>
<form method="post">
Dist(km): <input type="number" name="dist"> Fuel(km/L): <input type="number" name="fuel"> Price: <input type="number" name="price">
<input type="submit" name="travel" value="Estimate">
</form>
<?php
if (isset($_POST['travel'])) {
$lit=$_POST['dist']/$_POST['fuel'];
echo "<p>Cost: ₱".round($lit*$_POST['price'],2)."</p>";
}
?>
</div>
</body>
</html>