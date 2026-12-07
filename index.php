<?php
session_start();

if (isset($_POST['clear'])) {
    session_unset();
    session_destroy();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

if (isset($_POST['name'])) {
    $_SESSION['name'] = trim($_POST['name']);
}

$name = $_SESSION['name'] ?? '';


if ($name !== '') {
    echo 'Welcome ' . htmlspecialchars($name) . ". It's nice to see you!";
} else {
    echo '<form method="POST">

        <label for="name">Enter name:</label> <br>
        <input type="text" name="name" id="name">
        <input type="submit">
        </form>';
}

echo '<form method="POST"><button id="clear" name="clear">Clear</button></form>';

?>

