<html>
 <body>

<h2>STUDENT DETAILS FORM</h2>

<form method="POST" action="">
<table border="1">

<tr> <td>NAME :</td> <td>
<input type="text" name="name" required></td> </tr>

<tr> <td>EMAIL ID:</td> 
<td><input type="email" name="email" required></td> </tr>

<tr> <td>ADDRESS:</td> <td
><input type="text" name="address" required></td> </tr>

<tr> <td>DOB:</td> <td>
<input type="date" name="dob" required></td> </tr>

<tr> <td colspan="2" align="center">
<input type="submit" name="submit" value="SUBMIT"> </td> </tr>

</table>
</form>

<?php if (isset($_REQUEST['submit']))
{ 
echo "<h2>STUDENT DETAILS FORM</h2>"; 
echo "Name: ".$_REQUEST['name']."<br>"; 
echo "Email: ".$_REQUEST['email']."<br>"; 
echo "Address: ".$_REQUEST['address']."<br>"; 
echo "DOB: ".$_REQUEST['dob']."<br>"; 
} 

?>

</body> 
</html>

