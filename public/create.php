<?php
include "../config/db.php";

if (isset($_POST['submit'])) {

    $event_name = $_POST['event_name'];
    $event_date = $_POST['event_date'];
    $location   = $_POST['location'];
    $event_type = $_POST['event_type'];

    mysqli_query($conn,
        "INSERT INTO events (event_name, event_date, location, event_type)
         VALUES ('$event_name', '$event_date', '$location', '$event_type')"
    );

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Event</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h2>Add Event</h2>

<form method="POST">
    Event Name: <input type="text" name="event_name" required><br><br>
    Event Date: <input type="date" name="event_date" required><br><br>
    Location: <input type="text" name="location" required><br><br>
    Event Type: <input type="text" name="event_type" required><br><br>

    <button type="submit" name="submit">Save</button>
</form>

</body>
</html>
