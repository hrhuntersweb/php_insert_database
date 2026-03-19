<?php 
    include "db.php";

    $sql = "SELECT * FROM users";

    $result = $conn->query($sql);

    $users = $result->fetch_all(MYSQLI_ASSOC);
?>

<html>
    <head>
        <title>users</title> 
    </head>
    <body>
        <table>
            <tr>
                <th>id</th>
                <th>name</th>
                <th>surname</th>
                <th>age</th>
                <th>email</th>
                <th>status</th>
            </tr>

            <?php foreach($users as $user){ ?>
                <tr>
                    <td><?= $user['id']; ?></td>
                    <td><?= $user['name']; ?></td>
                    <td><?= $user['surname']; ?></td>
                    <td><?= $user['age']; ?></td>
                    <td><?= $user['email']; ?></td>
                    <td><?= $user['status']; ?></td>
                </tr>
            <?php } ?>
        </table>
    </body>
</html>