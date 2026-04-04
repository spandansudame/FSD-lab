<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'db.php';

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $dept = $_POST['department'];

    $sql = "INSERT INTO student(name,email,mobile,department)
            VALUES('$name','$email','$mobile','$dept')";
    $conn->query($sql);
}
?>

<h2>Add Student</h2>
<form method="POST">
Name: <input type="text" name="name"><br>
Email: <input type="text" name="email"><br>
Mobile: <input type="text" name="mobile"><br>
Department: <input type="text" name="department"><br>
<button name="submit">Add</button>
</form>

<hr>

<table border="1">
<tr>
<th>ID</th><th>Name</th><th>Email</th><th>Mobile</th><th>Dept</th><th>Action</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM student");

while($row = $result->fetch_assoc()){
    echo "<tr>
    <td>{$row['id']}</td>
    <td>{$row['name']}</td>
    <td>{$row['email']}</td>
    <td>{$row['mobile']}</td>
    <td>{$row['department']}</td>
    <td>
    <a href='edit.php?id={$row['id']}'>Edit</a>
    <a href='delete.php?id={$row['id']}'>Delete</a>
    </td>
    </tr>";
}
?>
</table>