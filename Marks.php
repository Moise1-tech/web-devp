<style>
table {
    border-collapse: collapse;
    width: 100%;
    margin-top: 20px;
    font-family: Arial, sans-serif;
}
th  {
    background-color: #4CAF50;
    color: white;
    text-transform: uppercase;
    letter-spacing: 1px;
}
td {
padding: 10px;
}
</style>
<?php
$con = mysqli_connect('localhost', 'root', '', 'marksdb');
if (isset($con) && isset($_POST['save'])) {
    $name = mysqli_real_escape_string($con, $_POST["n"]);
    $roll = mysqli_real_escape_string($con, $_POST["r"]);
    $dep  = mysqli_real_escape_string($con, $_POST["d"]);
    $cat1 = mysqli_real_escape_string($con, $_POST["c1"]);
    $cat2 = mysqli_real_escape_string($con, $_POST["c2"]);
    $fat  = mysqli_real_escape_string($con, $_POST["f"]);

    $sql = "INSERT INTO recordsTB(STUDENT_NAMES, ROLL_NUMBER, DEPARTMENT, CAT1, CAT2, FAT)VALUES('$name', '$roll', '$dep', '$cat1', '$cat2', '$fat')";
if (mysqli_query($con, $sql)) {
        echo "Successfully inserted<br><br>";
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
if (isset($_POST['retrieve'])) {

    $sql = "SELECT * FROM recordsTB";
    $result = mysqli_query($con, $sql);

    echo "<table border='1' cellpadding='10'  bordercolor='black'>
            <tr>
                <th>Student Name</th>
                <th>Roll Number</th>
                <th>Department</th>
                <th>CAT1</th>
                <th>CAT2</th>
                <th>FAT</th>
            </tr>";

    if (mysqli_num_rows($result) > 0) {

        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['STUDENT_NAMES']}</td>
                    <td>{$row['ROLL_NUMBER']}</td>
                    <td>{$row['DEPARTMENT']}</td>
                    <td>{$row['CAT1']}</td>
                    <td>{$row['CAT2']}</td>
                    <td>{$row['FAT']}</td>
                  </tr>";
        }

    } else {
        echo "<tr><td colspan='7'>No records found</td></tr>";
    }

    echo "</table>";
}

mysqli_close($con);
?>