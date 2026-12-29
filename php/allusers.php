<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Displaying all USers</title>
</head>
<body>
    <table>
        <thead>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Role</th>
        </thead>
        <tfoot>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Role</th>
        </tfoot>
        <tbody>
    <?php
    $sql="SELECT * FROM user ORDER BY id DESC";
    include("connection.php");
    $query=mysqli_query($conn, $sql) or die(mysqli_error($conn));
    $numrecord=mysqli_num_rows($query);
    //displaying the data
    while($row=mysqli_fetch_array($query)){
        echo "<tr>";
        echo "<td>". $row['id']. "</td> ";
        echo "<td>". $row['username']. "</td> ";
        echo "<td>".$row['email']. "</td> ";
        echo "<td>".$row['role']. " </td>";
        echo "</tr>";
    }
    ?>
     <tbody>
</table>
    
</body>
</html>