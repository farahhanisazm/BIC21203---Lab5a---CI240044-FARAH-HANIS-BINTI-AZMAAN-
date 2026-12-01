
<?php
    function calculateArea($length, $width) {
        return $length * $width;
    }

    $length = "";
    $width = "";
    $area = null;
    $error = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $length = $_POST["length"] ?? "";
        $width = $_POST["width"] ?? "";

        if (is_numeric($length) && is_numeric($width)
            && $length > 0 && $width > 0) {

            $area = calculateArea($length, $width);

        } else {
            $error = "Please enter valid positive numbers.";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 5a - Question 3</title>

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

        label {
            display: block;
            font-weight: bold;
            color: #222222;
            margin-top: 20px;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 2px solid #f8bbd0;
            border-radius: 8px;
            background-color: #fff5f8;
            font-size: 16px;
            box-sizing: border-box;
        }

        input:focus {
            outline: none;
            border-color: #ec407a;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        button {
            flex: 1;
            background-color: #222222;
            color: #ffc0cb;
            padding: 14px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background-color: #444444;
        }

        .reset {
            flex: 1;
            background-color: #f8bbd0;
            color: #222222;
            padding: 14px;
            border-radius: 8px;
            text-decoration: none;
            text-align: center;
            font-weight: bold;
        }

        .reset:hover {
            background-color: #f48fb1;
        }

        .result {
            background-color: #f8bbd0;
            color: #222222;
            padding: 20px;
            margin-top: 25px;
            border-radius: 10px;
            text-align: center;
        }

        .result h2 {
            margin-top: 0;
        }

        .error {
            background-color: #ffdddd;
            color: #b71c1c;
            padding: 15px;
            margin-top: 20px;
            border-radius: 8px;
            text-align: center;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1>Rectangle Area Calculator</h1>

        <form method="POST">

            <label for="length">Length (cm)</label>

            <input
                type="number"
                id="length"
                name="length"
                placeholder="Enter length"
                step="any"
                min="0"
                value="<?php echo htmlspecialchars($length); ?>"
                required
            >

            <label for="width">Width (cm)</label>

            <input
                type="number"
                id="width"
                name="width"
                placeholder="Enter width"
                step="any"
                min="0"
                value="<?php echo htmlspecialchars($width); ?>"
                required
            >

            <div class="buttons">

                <button type="submit">
                    Calculate Area
                </button>

                <a href="lab5a_q3.php" class="reset">
                    Reset
                </a>

            </div>

        </form>

        <?php if ($area !== null) { ?>

            <div class="result">

                <h2>Calculation Result</h2>

                <h2><?php echo $area; ?> cm²</h2>

                <strong>
                    The area of the rectangle is
                    <?php echo $area; ?> cm².
                </strong>

            </div>

        <?php } ?>

        <?php if ($error !== "") { ?>

            <div class="error">
                <?php echo $error; ?>
            </div>

        <?php } ?>

    </div>

</body>
</html>
