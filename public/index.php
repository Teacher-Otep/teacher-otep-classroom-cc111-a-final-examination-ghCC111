<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Operations</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .content, .homecontent {
            display: none;
        }
        #home {
            display: block;
        }
    </style>
</head>
<body>

<?php require "../includes/db.php"; ?>

<nav class="navbar">
    <img src="../images/aldwin-logo.svg" id="logo"></img>
    <button class="navbarbuttons" onclick="showSection('home')"> Home </button>
    <button class="navbarbuttons" onclick="showSection('create')"> Create </button>
    <button class="navbarbuttons" onclick="showSection('read')"> Read </button>
    <button class="navbarbuttons" onclick="showSection('update')"> Update </button>
    <button class="navbarbuttons" onclick="showSection('delete')"> Delete </button>
</nav>

<section id="home" class="homecontent"> 
    <h1 class="splash">Welcome to Student Management System</h1>
    <h2 class="splash">A Project in Integrative Programming Technologies</h2>
</section>

<section id="create" class="content">
    <h1 class="contenttitle"> Insert New Student </h1>

    <form action="../includes/insert.php" method="POST">
        <label class="label">Surname</label>
        <input type="text" name="surname" class="field" required><br/>

        <label class="label">Name</label>
        <input type="text" name="name" class="field" required><br/>

        <label class="label">Middle name</label>
        <input type="text" name="middlename" class="field"><br/>

        <label class="label">Address</label>
        <input type="text" name="address" class="field"><br/>

        <label class="label">Mobile Number</label>
        <input type="text" name="contact" class="field"><br/>

        <div id="btncontainer">
            <button type="button" id="clrbtn" class="btns">Clear Fields</button>
            <button type="submit" class="btns">Save</button>
        </div>

        <div id="success-toast" class="toast-hidden"></div>
    </form>   
</section>

<section id="read" class="content">
    <h1 class="contenttitle"> View Students </h1>

    <table border="1" cellpadding="10" cellspacing="0" width="80%">
        <tr>
            <th>ID</th>
            <th>Surname</th>
            <th>Name</th>
            <th>Middle Name</th>
            <th>Address</th>
            <th>Contact</th>
        </tr>

        <?php
        try {
            $stmt = $pdo->query("SELECT * FROM students");

            if ($stmt->rowCount() > 0) {
                while ($row = $stmt->fetch()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['surname']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['middlename']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['address']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['contact_number']) . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6'>No records found</td></tr>";
            }
        } catch (PDOException $e) {
            echo "<tr><td colspan='6'>Error: " . $e->getMessage() . "</td></tr>";
        }
        ?>
    </table>
</section>

<section id="update" class="content">
    <h1 class="contenttitle"> Update Student Records </h1>

    <form method="GET">
    <input type="hidden" name="section" value="update">
        <label class="label">Select Student ID</label>
        <select name="id" class="field" required>
            <option value="">-- Select ID --</option>

            <?php
            $selectedId = $_GET['id'] ?? '';

            $stmt = $pdo->query("SELECT id, surname, name FROM students");
            while ($row = $stmt->fetch()) {
                $selected = ($row['id'] == $selectedId) ? 'selected' : '';
                echo "<option value='{$row['id']}' $selected>
                        {$row['id']} - {$row['surname']}, {$row['name']}
                      </option>";
            }
            ?>
        </select>

        <button type="submit" class="btns">Load</button>
    </form>

    <br/>

    <?php
    if (!empty($selectedId)) {

        $stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
        $stmt->execute([$selectedId]);
        $student = $stmt->fetch();

        if ($student) {
    ?>

    <form action="../includes/update.php" method="POST">

        <input type="hidden" name="id" value="<?= $student['id']; ?>">

        <label class="label">Surname</label>
        <input type="text" name="surname" class="field"
            value="<?= htmlspecialchars($student['surname']); ?>" required><br/>

        <label class="label">Name</label>
        <input type="text" name="name" class="field"
            value="<?= htmlspecialchars($student['name']); ?>" required><br/>

        <label class="label">Middle Name</label>
        <input type="text" name="middlename" class="field"
            value="<?= htmlspecialchars($student['middlename']); ?>"><br/>

        <label class="label">Address</label>
        <input type="text" name="address" class="field"
            value="<?= htmlspecialchars($student['address']); ?>"><br/>

        <label class="label">Contact</label>
        <input type="text" name="contact" class="field"
            value="<?= htmlspecialchars($student['contact_number']); ?>"><br/>

        <button type="submit" class="btns">Update</button>
    </form>

    <?php
        } else {
            echo "<p>No student found.</p>";
        }
    }
    ?>
</section>

<section id="delete" class="content">
    <h1 class="contenttitle"> Remove Student Records </h1>

    <form action="../includes/delete.php" method="POST"
        onsubmit="return confirm('Are you sure you want to delete this student?');">

        <label class="label">Select Student ID</label>
        <select name="id" class="field" required>
            <option value="">-- Select ID --</option>

            <?php
            $stmt = $pdo->query("SELECT id, surname, name FROM students");
            while ($row = $stmt->fetch()) {
                echo "<option value='{$row['id']}'>
                        {$row['id']} - {$row['surname']}, {$row['name']}
                      </option>";
            }
            ?>
        </select>

        <br/><br/>
        <button type="submit" class="btns">Delete</button>
    </form>
</section>

<script src="script.js"></script>

</body>
</html>