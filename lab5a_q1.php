<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 5a Q1</title>
</head>
<body>
    <?php 
        $name = "WONG JIE LIM";
        $matricNo = "AI240152";
        $course = "Bachelor of Computer Science (Multimedia Computing)";
        $year = "3";
        $address = "No. 437 Jalan Muhibbah New Kopisan 31600 Gopeng Perak";
    ?>

    <h2>Student Details</h2>

    <table border="1" cellpadding="8">
        <tr>
            <th>Details</th>
            <th>Information</th>
        </th>
        <tr>
            <td>Name</td>
            <td><?php echo "$name"; ?></td> 
        </tr>
        <tr>
            <td>Matric Number</td>
            <td><?php echo "$matricNo"; ?></td>
        </tr>
        <tr>
            <td>Course</td>
            <td><?php echo "$course"; ?></td>
        </tr>
        <tr>
            <td>Year of study</td>
            <td><?php echo "$year"; ?></td>
        </tr>
        <tr>
            <td>Address</td>
            <td><?php echo "$address"; ?></td>
        </tr>
    </table>
</body>
</html>
