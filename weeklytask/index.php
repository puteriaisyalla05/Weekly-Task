<?php
include "config.php";

$days = ["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"];

$tasks = [];
$q = mysqli_query($conn, "SELECT * FROM tasks ORDER BY time ASC");

while ($row = mysqli_fetch_assoc($q)) {
    $tasks[$row['day']][] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Home</title>
<link rel="stylesheet" href="assets/indexstyle.css">
</head>
<body>

<div class="header">
    <h1>Your Task</h1>
    <a href="delete_all.php" class="remove-all">REMOVE ALL</a>
</div>

<div class="days-container">
<?php foreach ($days as $day): ?>
    <div class="day-column">
        <h3><?= $day ?></h3>

        <?php if (!empty($tasks[$day])): ?>
            <?php foreach ($tasks[$day] as $t): ?>
                <div class="task-card <?= strtolower($t['priority']) ?> <?= $t['is_done'] ? 'done' : '' ?>">
                    
                    <div class="complete-checkbox">
                        <input type="checkbox" id="task_<?= $t['id'] ?>" 
                               data-task-id="<?= $t['id'] ?>"
                               <?= $t['is_done'] ? 'checked' : '' ?>
                               onchange="toggleTaskStatus(this)">
                        <label for="task_<?= $t['id'] ?>" class="check-icon">✓</label> 
                    </div>

                    <div class="priority badge"><?= strtoupper($t['priority']) ?></div>
                    <p class="title"><?= $t['title'] ?></p>
                    <p class="desc"><?= $t['description'] ?></p>
                    <p class="time"><?= $t['time'] ?></p>

                    <div class="menu">
                        <button class="menu-btn">•••</button>
                        <div class="menu-popup">
                            <a href="edit.php?id=<?= $t['id'] ?>">Edit</a>
                            <a href="delete.php?id=<?= $t['id'] ?>" class="del">Delete</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>


        <a class="add-btn" href="edit.php?day=<?= $day ?>">Add New Task</a>

    </div>
<?php endforeach; ?>
</div>

<script src="assets/script.js"></script>
</body>
</html>