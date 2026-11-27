
<?php

$servername = "localhost";
$username = "root";
$password = "";
$database = "employee_db";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['submit'])) {

    $emp_id = $_POST['emp_id'];
    $emp_name = $_POST['emp_name'];
    $designation = $_POST['designation'];
    $salary = $_POST['salary'];

    $check = $conn->prepare("SELECT Emp_id FROM employee_details WHERE Emp_id = ?");
    $check->bind_param("i", $emp_id);
    $check->execute();

    $result = $check->get_result();

    if ($result->num_rows > 0) {

        echo "<p style='color:red;' align='center'>
        Employee ID already exists!</p>";

    } else {

        $sql = "INSERT INTO employee_details
        (Emp_id, Emp_name, Designation, Salary)
        VALUES (?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issd", $emp_id, $emp_name, $designation, $salary);

        if ($stmt->execute()) {
            echo "<p style='color:green;' align='center'>
            Employee added successfully!</p>";
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    }

    $check->close();
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Employee Information</title>
</head>

<body>

<h2 align="center">EMPLOYEE INFORMATION</h2>

<form method="post" action="">

<table border="1" align="center" cellpadding="5" cellspacing="0">

<tr>
    <td>Employee ID:</td>
    <td><input type="number" name="emp_id" required></td>
</tr>

<tr>
    <td>Employee Name:</td>
    <td><input type="text" name="emp_name" required></td>
</tr>

<tr>
    <td>Designation:</td>
    <td><input type="text" name="designation" required></td>
</tr>

<tr>
    <td>Salary:</td>
    <td><input type="number" name="salary" required></td>
</tr>

<tr>
    <td colspan="2" align="center">
        <input type="submit" name="submit" value="Add Employee">
    </td>
</tr>

</table>

</form>

<br><br>

<h3 align="center">ALL EMPLOYEE DETAILS</h3>

<table border="1" align="center" cellpadding="5" cellspacing="0">

<tr>
    <th>Employee ID</th>
    <th>Employee Name</th>
    <th>Designation</th>
    <th>Salary</th>
</tr>

<?php

$result = $conn->query("SELECT * FROM employee_details");

if ($result && $result->num_rows > 0) {

    while ($row = $result->fetch_assoc()) {

        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['Emp_id']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Emp_name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Designation']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Salary']) . "</td>";
        echo "</tr>";

    }

} else {

    echo "<tr><td colspan='4' align='center'>No employees found</td></tr>";

}

$conn->close();

?>

</table>

</body>
</html>

