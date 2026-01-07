<?php
include "../config/db.php";

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM events WHERE event_id=$id");
$data = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $name = $_POST['event_name'];
    $date = $_POST['event_date'];
    $location = $_POST['location'];
    $type = $_POST['event_type'];

    mysqli_query($conn,
        "UPDATE events SET
         event_name='$name',
         event_date='$date',
         location='$location',
         event_type='$type'
         WHERE event_id=$id"
    );

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Event</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h2>Update Event</h2>

<form method="post">
    Event Name: <input type="text" name="event_name" value="<?php echo $data['event_name']; ?>" required><br><br>
    Event Date: <input type="date" name="event_date" value="<?php echo $data['event_date']; ?>" required><br><br>
    Location: <input type="text" name="location" value="<?php echo $data['location']; ?>" required><br><br>
    Event Type: <input type="text" name="event_type" value="<?php echo $data['event_type']; ?>" required><br><br>

    <button type="submit" name="update">Update</button>
</form>

</body>
</html>
