<?php
include "../config/db.php";
$result = mysqli_query($conn, "SELECT * FROM events");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Event Management System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h2>Event Records</h2>

<a href="create.php">Add New Event</a><br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Event Name</th>
        <th>Date</th>
        <th>Location</th>
        <th>Type</th>
        <th>Actions</th>
    </tr>

<?php
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['event_id']}</td>
            <td>{$row['event_name']}</td>
            <td>{$row['event_date']}</td>
            <td>{$row['location']}</td>
            <td>{$row['event_type']}</td>
            <td>
                <a href='update.php?id={$row['event_id']}'>Edit</a> |
                <a href='delete.php?id={$row['event_id']}'>Delete</a>
            </td>
          </tr>";
}
?>

</table>

</body>
</html>
