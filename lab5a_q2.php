
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 5a - Question 2</title>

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
            text-align: center;
            border-bottom: 1px solid #e8c4ce;
        }

        tr:nth-child(even) {
            background-color: #f8bbd0;
        }

        tr:nth-child(odd) {
            background-color: #fff5f8;
        }

        tr:hover td {
            background-color: #f48fb1;
        }
    </style>
</head>

<body>

    <?php
        $students = [
            [
                'name' => 'Alice',
                'program' => 'BIP',
                'age' => 21
            ],
            [
                'name' => 'Bob',
                'program' => 'BIS',
                'age' => 20
            ],
            [
                'name' => 'Raju',
                'program' => 'BIT',
                'age' => 22
            ]
        ];
    ?>

    <div class="container">

        <h1>Student List</h1>

        <table>
            <tr>
                <th>Name</th>
                <th>Program</th>
                <th>Age</th>
            </tr>

            <?php foreach ($students as $student) { ?>
                <tr>
                    <td><?php echo $student['name']; ?></td>
                    <td><?php echo $student['program']; ?></td>
                    <td><?php echo $student['age']; ?></td>
                </tr>
            <?php } ?>

        </table>

    </div>

</body>
</html>
