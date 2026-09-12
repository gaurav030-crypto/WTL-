<?php

include "db.php";


if ($_SERVER["REQUEST_METHOD"] == "POST") {


    // GET FORM DATA

    $title = trim($_POST["title"]);

    $subject = trim($_POST["subject"]);

    $semester = $_POST["semester"];

    $year = $_POST["year"];

    $materialType = $_POST["materialType"];

    $uploadedBy = trim($_POST["uploadedBy"]);


    // GET FILE

    $file = $_FILES["file"];


    // VALIDATION

    $errors = [];


    if ($title == "") {

        $errors[] = "Title is required.";

    }


    if ($subject == "") {

        $errors[] = "Subject is required.";

    }


    if ($semester == "") {

        $errors[] = "Semester is required.";

    }
    if ($year == "") {

        $errors[] = "Year is required.";

    }
    if ($materialType == "") {

        $errors[] = "Material type is required.";

    }
    if ($uploadedBy == "") {

        $errors[] = "Uploaded by is required.";

    }


    // FILE VALIDATION

    if (
        !isset($file) ||
        $file["error"] != 0
    ) {

        $errors[] = "Please select a PDF file.";

    }


    else {


        $fileName =
            $file["name"];


        $extension =
            strtolower(
                pathinfo(
                    $fileName,
                    PATHINFO_EXTENSION
                )
            );


        if ($extension != "pdf") {

            $errors[] =
                "Only PDF files are allowed.";

        }

    }


    // IF ERRORS

    if (!empty($errors)) {


        foreach ($errors as $error) {

            echo "<p>$error</p>";

        }


        echo '<a href="index.php">
                Go Back
              </a>';

        exit;

    }


    /*
    =====================================
    CREATE UNIQUE FILE NAME
    =====================================
    */


    $timestamp = time();


    $safeTitle =
        preg_replace(
            "/[^a-zA-Z0-9_-]/",
            "_",
            $title
        );


    $newFileName =
        $safeTitle
        . "_"
        . $timestamp
        . ".pdf";


    $uploadDirectory =
        "uploads/";


    $filePath =
        $uploadDirectory
        . $newFileName;


    /*
    =====================================
    MOVE FILE TO SERVER
    =====================================
    */


    if (
        !move_uploaded_file(
            $file["tmp_name"],
            $filePath
        )
    ) {

        die("File upload failed.");

    }


    /*
    =====================================
    INSERT INTO DATABASE
    =====================================
    */


    $sql = "INSERT INTO materials
            (
                title,
                subject_name,
                semester,
                year,
                material_type,
                uploaded_by,
                file_path
            )
            VALUES
            (?, ?, ?, ?, ?, ?, ?)";


    $stmt =
        $conn->prepare($sql);


    $stmt->bind_param(
        "ssiisss",
        $title,
        $subject,
        $semester,
        $year,
        $materialType,
        $uploadedBy,
        $filePath
    );


    if ($stmt->execute()) {


        header(
            "Location: index.php?success=created"
        );

        exit;


    } else {


        echo "Database error: "
             . $conn->error;

    }

}

?>