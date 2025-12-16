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

            // --- THE ENGINE: Handle Request ---
            if (isset($_POST['delete_id'])) {
                $id = $_POST['delete_id'];
                $stmt = $pdo->prepare("DELETE FROM users WHERE key_id = ?");
                $stmt->execute([$id]);

                header("Location: index.php");
                exit();
            }

            // --- THE ENGINE: Handle Edit Request ---
            if (isset($_POST['edit_id'])) {
                $id = $_POST['edit_id'];
                $username = htmlspecialchars($_POST['edit_name']);
                $email = filter_var($_POST['edit_email'], FILTER_VALIDATE_EMAIL);

                if ($username && $email) {
                    $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ? WHERE key_id = ?");
                    $stmt->execute([$username, $email, $id]);

                    header("Location: index.php");
                    exit();
                } else {
                    // Simple error handling for lecture purposes
                    echo "<script>alert('Invalid Date provided for update');</script>";
                }
            }
            // ---------------------------------------
        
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
            echo '<div class="user-actions"><button class="btn-edit" onclick="openEditModal(' . $user['key_id'] . ', \'' . htmlspecialchars($user['username']) . '\', \'' . htmlspecialchars($user['email']) . '\')">&#9998;</button><button class="btn-delete" onclick="openDeleteModal(' . $user['key_id'] . ')">&#10005;</button></div>';
            echo '</div>';
        }
        echo '</div>';
        ?>
    </section>
    </section>

    <!-- The Modal Stage -->
    <div id="edit-modal" class="modal-overlay">
        <div class="modal-content">
            <h2>Edit User</h2>
            <form method="POST" action="">
                <!-- Hidden input to store the ID matches the PHP logic -->
                <input type="hidden" name="edit_id" id="edit-id">

                <div style="margin-bottom: 1rem;">
                    <label for="edit-name" class="label">Username</label>
                    <input type="text" name="edit_name" id="edit-name" required style="width: 100%;">
                </div>

                <div style="margin-bottom: 2rem;">
                    <label for="edit-email" class="label">Email</label>
                    <input type="text" name="edit_email" id="edit-email" required style="width: 100%;">
                </div>

                <div class="user-actions" style="margin-top: 0; border: none; padding: 0;">
                    <button type="button" class="btn-delete" onclick="closeEditModal()">Cancel</button>
                    <button type="submit" class="btn-edit">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <!-- The Delete Modal Stage -->
    <div id="delete-modal" class="modal-overlay">
        <div class="modal-content">
            <h2 style="color: var(--error);">Delete Data?</h2>
            <p style="text-align: center; color: var(--text-secondary); margin-bottom: 2rem;">This action cannot be
                undone.</p>
            <form method="POST" action="">
                <input type="hidden" name="delete_id" id="delete-id">
                <div class="user-actions" style="margin-top: 0; border: none; padding: 0;">
                    <button type="button" class="btn-edit" onclick="closeDeleteModal()">Cancel</button>
                    <button type="submit" class="btn-delete">Yes, Delete</button>
                </div>
            </form>
        </div>
    </div>

    <!-- The Javascript Brain -->
    <script>
        // --- EDIT MODAL FUNCTIONS ---
        function openEditModal(id, currentName, currentEmail) {
            const modal = document.getElementById('edit-modal');

            // 1. Populate data
            document.getElementById('edit-id').value = id;
            document.getElementById('edit-name').value = currentName;
            document.getElementById('edit-email').value = currentEmail;

            // 2. Show modal (add class for animation)
            modal.style.display = 'flex';
            // Small delay to allow display:flex to apply before opacity transition
            setTimeout(() => {
                modal.classList.add('active');
            }, 10);
        }

        function closeEditModal() {
            const modal = document.getElementById('edit-modal');
            modal.classList.remove('active');

            // Wait for animation to finish before hiding
            setTimeout(() => {
                modal.style.display = 'none';
            }, 300);
        }

        // Close if clicked outside
        document.getElementById('edit-modal').addEventListener('mousedown', function (e) {
            if (e.target === this) {
                closeEditModal();
            }
        });

        // --- DELETE MODAL FUNCTIONS ---
        function openDeleteModal(id) {
            const modal = document.getElementById('delete-modal');
            document.getElementById('delete-id').value = id;
            modal.style.display = 'flex';
            setTimeout(() => { modal.classList.add('active'); }, 10);
        }

        function closeDeleteModal() {
            const modal = document.getElementById('delete-modal');
            modal.classList.remove('active');
            setTimeout(() => { modal.style.display = 'none'; }, 300);
        }

        document.getElementById('delete-modal').addEventListener('mousedown', function (e) {
            if (e.target === this) {
                closeDeleteModal();
            }
        });

        // --- SCROLL PERSISTENCE ---
        // 1. When the page loads, check if we have a saved position
        document.addEventListener("DOMContentLoaded", function(event) { 
            var scrollpos = sessionStorage.getItem('scrollpos');
            if (scrollpos) {
                window.scrollTo(0, scrollpos);
                sessionStorage.removeItem('scrollpos'); // Clear it so it doesn't stick forever
            }
        });

        // 2. Before the page refreshes (like submitting a form), save the position
        window.onbeforeunload = function(e) {
            sessionStorage.setItem('scrollpos', window.scrollY);
        };
    </script>
</body>

</html>