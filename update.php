<?php

include "db.php";


// CHECK ID

if (!isset($_GET["id"])) {

    header("Location: index.php");

    exit;

}


$id = intval($_GET["id"]);


/*
=========================================
UPDATE DATA
=========================================
*/


if ($_SERVER["REQUEST_METHOD"] == "POST") {


    $title =
        trim($_POST["title"]);


    $subject =
        trim($_POST["subject"]);


    $semester =
        $_POST["semester"];


    $year =
        $_POST["year"];


    $materialType =
        $_POST["materialType"];


    $uploadedBy =
        trim($_POST["uploadedBy"]);


    /*
    =====================================
    VALIDATION
    =====================================
    */


    if (
        $title == "" ||
        $subject == "" ||
        $semester == "" ||
        $year == "" ||
        $materialType == "" ||
        $uploadedBy == ""
    ) {

        die("All fields are required.");

    }


    /*
    =====================================
    UPDATE DATABASE
    =====================================
    */


    $sql = "UPDATE materials
            SET
                title = ?,
                subject_name = ?,
                semester = ?,
                year = ?,
                material_type = ?,
                uploaded_by = ?
            WHERE id = ?";


    $stmt =
        $conn->prepare($sql);


    $stmt->bind_param(
        "ssiissi",
        $title,
        $subject,
        $semester,
        $year,
        $materialType,
        $uploadedBy,
        $id
    );


    if ($stmt->execute()) {


        header(
            "Location: index.php?success=updated"
        );

        exit;


    } else {

        echo "Update failed.";

    }

}


/*
=========================================
GET EXISTING MATERIAL
=========================================
*/


$sql =
    "SELECT *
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

    die("Material not found.");

}

?>


<!DOCTYPE html>

<html lang="en">


<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Edit Material</title>

</head>


<body>


<h1>Edit Material</h1>


<form method="POST">


    <!-- TITLE -->

    <label>

        Title:

    </label>

    <input
        type="text"
        name="title"
        value="<?php
        echo htmlspecialchars(
            $material["title"]
        );
        ?>"
        required>

    <br><br>


    <!-- SUBJECT -->

    <label>

        Subject Name:

    </label>

    <input
        type="text"
        name="subject"
        value="<?php
        echo htmlspecialchars(
            $material["subject_name"]
        );
        ?>"
        required>

    <br><br>


    <!-- SEMESTER -->

    <label>

        Semester:

    </label>


    <select
        name="semester"
        required>


        <option value="">
            Select Semester
        </option>


        <?php


        for (
            $i = 1;
            $i <= 8;
            $i++
        ) {


            $selected =
                (
                    $material["semester"]
                    == $i
                )
                ? "selected"
                : "";


            echo "

                <option
                    value='$i'
                    $selected>

                    Semester $i

                </option>

            ";

        }


        ?>

    </select>

    <br><br>
    <label>
        Year:
    </label>
    <select
        name="year"
        required>
        <option value="">
            Select Year
        </option>

        <?php
        for (
            $i = 1;
            $i <= 4;
            $i++
        ) {
            $selected =
                (
                    $material["year"]
                    == $i
                )
                ? "selected"
                : "";
            echo "
                <option
                    value='$i'
                    $selected>
                    $i
                    " .
                    (
                        $i == 1
                        ? "st"
                        : (
                            $i == 2
                            ? "nd"
                            : (
                                $i == 3
                                ? "rd"
                                : "th"
                            )
                        )
                    )
                    . " Year
                </option>
            ";
        }
        ?>
    </select>
    <br><br>
    <!-- MATERIAL TYPE -->

    <label>

        Material Type:

    </label>


    <select
        name="materialType"
        required>


        <?php


        $types = [

            "Notes",

            "Assignment",

            "Question Paper",

            "Reference",

            "Other"

        ];


        foreach (
            $types as $type
        ) {


            $selected =
                (
                    $material["material_type"]
                    == $type
                )
                ? "selected"
                : "";


            echo "

                <option
                    value='" .
                    htmlspecialchars($type)
                    . "'
                    $selected>

                    " .
                    htmlspecialchars($type)
                    . "

                </option>

            ";

        }


        ?>

    </select>

    <br><br>


    <!-- UPLOADED BY -->

    <label>

        Uploaded By:

    </label>


    <input
        type="text"
        name="uploadedBy"
        value="<?php
        echo htmlspecialchars(
            $material["uploaded_by"]
        );
        ?>"
        required>

    <br><br>


    <!-- CURRENT FILE -->

    <p>

        Current File:

        <?php

        echo htmlspecialchars(
            $material["file_path"]
        );

        ?>

    </p>


    <!-- BUTTONS -->

    <button type="submit">

        Save Changes

    </button>


    <a href="index.php">

        Cancel

    </a>


</form>


</body>

</html>