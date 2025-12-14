<?php
include "config.php";

$id = isset($_GET['id']) ? $_GET['id'] : null;
$dayDefault = isset($_GET['day']) ? $_GET['day'] : "";

$title = "";
$desc = "";
$priority = "Low";
$day = $dayDefault;
$time = "12:00";

if ($id) {
    $q = mysqli_query($conn, "SELECT * FROM tasks WHERE id=$id");
    $data = mysqli_fetch_assoc($q);
    $title = $data['title'];
    $desc = $data['description'];
    $priority = $data['priority'];
    $day = $data['day'];
    $time = $data['time'];
}

if (isset($_POST['save'])) {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $priority = $_POST['priority'];
    $day = $_POST['day'];
    $time = $_POST['time'];

    if ($id) {
        mysqli_query($conn, "UPDATE tasks SET 
            title='$title',
            description='$desc',
            priority='$priority',
            day='$day',
            time='$time'
            WHERE id=$id
        ");
    } else {
        mysqli_query($conn, "INSERT INTO tasks(title,description,priority,day,time)
            VALUES('$title','$desc','$priority','$day','$time')");
    }

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add or Edit Task</title>
<link rel="stylesheet" href="assets/editstyle.css">
</head>
<body>

<div class="form-container">
    <h2><?= $id ? "Edit Task" : "Add New Task" ?></h2>

    <form method="POST">

        <label>Title</label>
        <input type="text" name="title" value="<?= $title ?>" required>

        <label>Description</label>
        <textarea name="description"><?= $desc ?></textarea>

        <label>Day</label>
        <select name="day" required>
            <?php
            $days = ["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"];
            foreach ($days as $d) {
                echo "<option ".($day==$d?"selected":"").">$d</option>";
            }
            ?>
        </select>

        <label>Priority</label>
        <select name="priority">
            <option <?= $priority=="Low"?"selected":"" ?>>Low</option>
            <option <?= $priority=="Medium"?"selected":"" ?>>Medium</option>
            <option <?= $priority=="High"?"selected":"" ?>>High</option>
        </select>

        <label>Time</label>
        <input type="time" name="time" value="<?= $time ?>">

        <button type="submit" name="save">SAVE</button>
        <a href="index.php" class="cancel-btn">CANCEL</a>
    </form>
</div>

</body>
</html>
