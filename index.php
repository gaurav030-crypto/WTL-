<?php

include "db.php";


// READ DATA FROM DATABASE

$sql = "SELECT * FROM materials ORDER BY id DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Study Material Management</title>

</head>


<body>


<!-- =====================================
     TOP BAR
===================================== -->

<header>

    <h1>Study Material Management</h1>

</header>

<hr>


<!-- =====================================
     SUCCESS MESSAGE
===================================== -->

<?php

if (isset($_GET["success"])) {

    if ($_GET["success"] == "created") {

        echo "<p>
                Material uploaded successfully!
              </p>";

    }

    if ($_GET["success"] == "updated") {

        echo "<p>
                Material updated successfully!
              </p>";

    }

    if ($_GET["success"] == "deleted") {

        echo "<p>
                Material deleted successfully!
              </p>";

    }

}

?>


<!-- =====================================
     UPLOAD MATERIAL
===================================== -->

<section>

    <h2>Upload Material</h2>


    <form
        action="upload.php"
        method="POST"
        enctype="multipart/form-data">


        <!-- TITLE -->

        <label for="title">
            Title:
        </label>

        <input
            type="text"
            id="title"
            name="title"
            required>

        <br><br>


        <!-- SUBJECT -->

        <label for="subject">
            Subject Name:
        </label>

        <input
            type="text"
            id="subject"
            name="subject"
            required>

        <br><br>


        <!-- SEMESTER -->

        <label for="semester">
            Semester:
        </label>

        <select
            id="semester"
            name="semester"
            required>

            <option value="">
                Select Semester
            </option>

            <option value="1">
                Semester 1
            </option>

            <option value="2">
                Semester 2
            </option>

            <option value="3">
                Semester 3
            </option>

            <option value="4">
                Semester 4
            </option>

            <option value="5">
                Semester 5
            </option>

            <option value="6">
                Semester 6
            </option>

            <option value="7">
                Semester 7
            </option>

            <option value="8">
                Semester 8
            </option>

        </select>

        <br><br>

        <label for="year">
            Year:
        </label>
        <select
            id="year"
            name="year"
            required>
            <option value="">
                Select Year
            </option>
            <option value="1">
                1st Year
            </option>
            <option value="2">
                2nd Year
            </option>
            <option value="3">
                3rd Year
            </option>
            <option value="4">
                4th Year
            </option>
        </select>
        <br><br>
        <!-- MATERIAL TYPE -->

        <label for="materialType">
            Material Type:
        </label>

        <select
            id="materialType"
            name="materialType"
            required>

            <option value="">
                Select Material Type
            </option>

            <option value="Notes">
                Notes
            </option>

            <option value="Assignment">
                Assignment
            </option>

            <option value="Question Paper">
                Question Paper
            </option>

            <option value="Reference">
                Reference Material
            </option>

            <option value="Other">
                Other
            </option>

        </select>

        <br><br>


        <!-- UPLOADED BY -->

        <label for="uploadedBy">
            Uploaded By:
        </label>

        <input
            type="text"
            id="uploadedBy"
            name="uploadedBy"
            required>

        <br><br>


        <!-- FILE -->

        <label for="file">
            File:
        </label>

        <input
            type="file"
            id="file"
            name="file"
            accept=".pdf"
            required>

        <br><br>


        <!-- SUBMIT -->

        <button type="submit">
            Upload Material
        </button>

    </form>

</section>


<hr>


<!-- =====================================
     MATERIAL TABLE
===================================== -->

<section>

    <h2>Uploaded Materials</h2>


    <table border="1">

        <thead>

            <tr>

                <th>Title</th>

                <th>Subject</th>

                <th>Semester</th>

                <th>Year</th>

                <th>Type</th>

                <th>Uploaded By</th>

                <th>File</th>

                <th>Action</th>

            </tr>

        </thead>


        <tbody>


        <?php

        if ($result->num_rows > 0) {


            while ($row = $result->fetch_assoc()) {

        ?>


            <tr>


                <!-- TITLE -->

                <td>

                    <?php

                    echo htmlspecialchars(
                        $row["title"]
                    );

                    ?>

                </td>


                <!-- SUBJECT -->

                <td>

                    <?php

                    echo htmlspecialchars(
                        $row["subject_name"]
                    );

                    ?>

                </td>


                <!-- SEMESTER -->

                <td>

                    <?php

                    echo $row["semester"];

                    ?>

                </td>


                <!-- YEAR -->

                <td>

                    <?php

                    echo $row["year"];

                    ?>

                </td>


                <!-- TYPE -->

                <td>

                    <?php

                    echo htmlspecialchars(
                        $row["material_type"]
                    );

                    ?>

                </td>


                <!-- UPLOADED BY -->

                <td>

                    <?php

                    echo htmlspecialchars(
                        $row["uploaded_by"]
                    );

                    ?>

                </td>


                <!-- FILE -->

                <td>

                    <a
                        href="<?php
                        echo htmlspecialchars(
                            $row["file_path"]
                        );
                        ?>"
                        target="_blank">

                        View PDF

                    </a>

                </td>


                <!-- ACTION -->

                <td>

                    <a
                        href="update.php?id=<?php
                        echo $row["id"];
                        ?>">

                        Edit

                    </a>


                    |


                    <a
                        href="delete.php?id=<?php
                        echo $row["id"];
                        ?>"
                        onclick="return confirm(
                            'Are you sure you want to delete this material?'
                        );">

                        Delete

                    </a>

                </td>


            </tr>


        <?php

            }


        } else {

        ?>


            <tr>

                <td colspan="8">

                    No materials found.

                </td>

            </tr>


        <?php

        }

        ?>


        </tbody>

    </table>

</section>


</body>

</html>