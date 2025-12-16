<?php
$pdo = new PDO('sqlite:onetest.db'); // This line Creates/Opens the database connection.

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
// This line sets the error mode to exception.


/*               //TABLE CREATION with sample data

              $pdo->exec("CREATE TABLE IF NOT EXISTS users (
              key_id INTEGER PRIMARY KEY AUTOINCREMENT,
              username TEXT NOT NULL,
              email TEXT NOT NULL
              )");
              $stmt = $pdo->prepare("INSERT INTO users (username, email) VALUES (?, ?)");
             // $stmt->execute(["Sample", "sample@email.com"]); // This line inserts a new row into the table.
*/

$stmt = $pdo->query('SELECT * FROM users');
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Data</title>
</head>

<body>
    <h1>Database</h1>
    <section>
        <p>This file will edit, and delete database entries.</p>
        <p>Needed:</p>
        <ul>
            <li>Edit Data</li>
            <li>Delete Data</li>
            <li><del>do not accept empty data</del> -> 12/10/2025</li>
            <li><del>do not accept invalid email</del> -> 12/10/2025</li>
            <li>do not accept duplicate emails</li>
            <li><del>When the page refreshes no data should be submitted, only the submit button should work</del>
                -> 12/10/2025</li>
            <li>:) Data visualization</li>
        </ul>
    </section>


    <hr>

    <section>
        <form action="" method="post">
            <input type="text" name="name" placeholder="Name">
            <input type="text" name="email" placeholder="Email">
            <input type="submit" value="Submit">
        </form>
        <?php

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $username = htmlspecialchars($_POST['name']);

            if (empty($username)) {
                die("Name is required.<br />
        Invalid name DATA <br />
        <input type=\"button\" value=\"Go Back\" onclick=\"history.back();\">");

            }

            $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);

            if (!$email) {
                die("Invalid email format.<br />
        Invalid email DATA <br />
        <input type=\"button\" value=\"Go Back\" onclick=\"history.back();\"> ");
            }
            $stmt = $pdo->prepare("INSERT INTO users (username, email) VALUES (?, ?)");
            $stmt->execute([$username, $email]);

            /*  When you submit a form, the browser sends a POST request. If you just finish the script there,
            the browser stays on that "POST result".
            If you hit refresh, the browser thinks, "Oh, you want to do that POST action again?"and resubmits the data.
            To stop this, you need to tell the browser: "I got your data! Now, go load this page fresh (as a GET request)." */
            header("Location: index.php");
            exit();
        }



        echo '<div class="users-grid">';
        foreach ($users as $user) {
            echo '<div class="user-card">';
            echo '<div class="user-row"><span class="label">ID</span><span class="value">' . $user['key_id'] . '</span></div>';
            echo '<div class="user-row"><span class="label">Username</span><span class="value">' . $user['username'] . '</span></div>';
            echo '<div class="user-row"><span class="label">Email</span><span class="value">' . $user['email'] . '</span></div>';
            echo '<div class="user-actions"><button class="btn-edit">&#9998;</button><button class="btn-delete">&#10005;</button></div>';
            echo '</div>';
        }
        echo '</div>';
        ?>
    </section>
</body>

</html>