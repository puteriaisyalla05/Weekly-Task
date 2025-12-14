<?php
include "config.php";

mysqli_query($conn, "DELETE FROM tasks");

header("Location: index.php");
?>
