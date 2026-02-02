<?php
session_start();

//--SESSION LIMIT--//

// $session_timeout = 60;

// if (isset($_SESSION['LAST_ACTIVITY'])) {
//     if (time() - $_SESSION['LAST_ACTIVITY'] > $session_timeout) {
//         session_unset();
//         session_destroy();
//         session_start();
//     }
// }

// $_SESSION['LAST_ACTIVITY'] = time();



if (!isset($_SESSION['tasks'])) {
    $_SESSION['tasks'] = [];
}

if (isset($_POST['delete'])) {
    $index = $_POST ['delete'];

    unset($_SESSION['tasks'][$index]);
    $_SESSION['tasks'] = array_values($_SESSION['tasks']);


    header("Location: index.php");
    exit;
}

if (isset($_POST['task']) && $_POST['task'] !== '') {
    $_SESSION['tasks'][] = $_POST['task'];

    

    header("Location: index.php");
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>To-do List</h1>

    <form method="post">
        <input type="text" name="task" placeholder="Place a task here">
        <button type="submit">Add</button>
    </form>

    <ul>
        <?php foreach ($_SESSION['tasks'] as $index => $task): ?>
             <li>
                <?= htmlspecialchars($task) ?>

                <form method="post" style="display:inline;">
                    <input type="hidden" name="delete" value="<?= $index ?>">
                    <button type="submit">delete</button>
                </form>
             </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>