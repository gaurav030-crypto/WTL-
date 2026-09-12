<?php

include "db.php";


/*
=========================================
CHECK ID
=========================================
*/


if (!isset($_GET["id"])) {

    header("Location: index.php");

    exit;

}


$id =
    intval($_GET["id"]);


/*
=========================================
GET FILE PATH
=========================================
*/


$sql =
    "SELECT file_path
     FROM materials
     WHERE id = ?";


$stmt =
    $conn->prepare($sql);


$stmt->bind_param(
    "i",
    $id
);


$stmt->execute();


$result =
    $stmt->get_result();


$material =
    $result->fetch_assoc();


if (!$material) {

    header("Location: index.php");

    exit;

}


/*
=========================================
DELETE DATABASE ROW
=========================================
*/


$sql =
    "DELETE FROM materials
     WHERE id = ?";


$stmt =
    $conn->prepare($sql);


$stmt->bind_param(
    "i",
    $id
);


if ($stmt->execute()) {


    /*
    =====================================
    DELETE PHYSICAL FILE
    =====================================
    */


    if (
        file_exists(
            $material["file_path"]
        )
    ) {

        unlink(
            $material["file_path"]
        );

    }


    /*
    =====================================
    REDIRECT
    =====================================
    */


    header(
        "Location: index.php?success=deleted"
    );

    exit;


} else {


    echo "Delete failed.";

}

?>