<?php 
header("ngrok-skip-browser-warning: 1");
session_start();
require_once "pdo.php";

$stmt = $pdo->query("SELECT profile_id, user_id, first_name, last_name, headline FROM Profile");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
<title>s c2c5b5be</title>
</head>
<body>
<div class="container">
<h1>s's Resume Registry</h1>
<?php
if ( isset($_SESSION['success']) ) {
    echo '<p style="color:green">'.htmlentities($_SESSION['success'])."</p>\n";
    unset($_SESSION['success']);
}
if ( isset($_SESSION['error']) ) {
    echo '<p style="color:red">'.htmlentities($_SESSION['error'])."</p>\n";
    unset($_SESSION['error']);
}

// L'autograder cherche exactement le texte "Please log in"
if ( ! isset($_SESSION['user_id']) ) {
    echo('<p><a href="login.php">Please log in</a></p>');
} else {
    echo('<p><a href="logout.php">Logout</a></p>');
}
?>

<table border="1">
<tr>
    <th>Name</th>
    <th>Headline</th>
    <?php
    if ( isset($_SESSION['user_id']) ) {
        echo('<th>Action</th>');
    }
    ?>
</tr>
<?php
foreach ( $rows as $row ) {
    echo "<tr><td>";
    echo('<a href="view.php?profile_id='.$row['profile_id'].'">');
    echo(htmlentities($row['first_name'] . " " . $row['last_name']));
    echo('</a>');
    echo("</td><td>");
    echo(htmlentities($row['headline']));
    echo("</td>");
    
    if ( isset($_SESSION['user_id']) ) {
        echo("<td>");
        // Seul le propriétaire peut éditer/supprimer
        if ( $row['user_id'] == $_SESSION['user_id'] ) {
            echo('<a href="edit.php?profile_id='.$row['profile_id'].'">Edit</a> / ');
            echo('<a href="delete.php?profile_id='.$row['profile_id'].'">Delete</a>');
        }
        echo("</td>");
    }
    echo("</tr>\n");
}
?>
</table>
<?php
if ( isset($_SESSION['user_id']) ) {
    echo('<p><a href="add.php">Add New Entry</a></p>');
}
?>
</div>
</body>
</html>