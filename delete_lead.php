<?php

include "db.php";

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $query = "DELETE FROM brochure_leads WHERE id='$id'";

    $result = mysqli_query($conn, $query);

    if ($result) {

        header("Location: admin.php");
        exit();
    } else {

        echo "Delete Failed: " . mysqli_error($conn);
    }
} else {

    echo "Invalid Request";
}
