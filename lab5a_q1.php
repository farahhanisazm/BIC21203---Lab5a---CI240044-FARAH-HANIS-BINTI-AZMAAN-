
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 5a - Question 1</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fce4ec;
            margin: 0;
            padding: 50px 20px;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #222222;
            text-align: center;
        }

        p {
            color: #777777;
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th {
            background-color: #222222;
            color: #ffc0cb;
            padding: 15px;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #e8c4ce;
        }

        td:first-child {
            background-color: #f8bbd0;
            font-weight: bold;
            width: 35%;
        }

        td:last-child {
            background-color: #fff5f8;
        }
    </style>
</head>

<body>

    <?php
        $name = "Farah Hanis Binti Azaman";
        $matricNumber = "CI240044";
        $course = "Web Development";
        $yearOfStudy = "Year 3";
        $address = "Kolej Kediaman Taman Universiti";
    ?>

    <div class="container">

        <h1>Student Information</h1>

        <table>
            <tr>
                <th>Details</th>
                <th>Information</th>
            </tr>

            <tr>
                <td>Name</td>
                <td><?php echo $name; ?></td>
            </tr>

            <tr>
                <td>Matric Number</td>
                <td><?php echo $matricNumber; ?></td>
            </tr>

            <tr>
                <td>Course</td>
                <td><?php echo $course; ?></td>
            </tr>

            <tr>
                <td>Year of Study</td>
                <td><?php echo $yearOfStudy; ?></td>
            </tr>

            <tr>
                <td>Address</td>
                <td><?php echo $address; ?></td>
            </tr>
        </table>

    </div>

</body>
</html>
