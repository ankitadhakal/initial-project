<?php

function get_all_jobs($connection) {
    $sql = "SELECT * FROM jobs ORDER BY id DESC";
    return mysqli_query($connection, $sql);
}

?>