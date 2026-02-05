<?php
session_start();

if (!isset($_SESSION["todos"]) || !is_array($_SESSION['todos'])) {
    $_SESSION['todos'] = [];
}

if (isset($_POST['save'])) {
    $index = $_POST['index'];
    $task = trim($_POST['task']);

    if ($task !== '') {
        $_SESSION['todos'][$index] = $task;
    }
    
    unset($_SESSION['edit_index']);
}


if (isset($_POST['add'])) {
    $task = trim($_POST['task']);

    if ($task !== '') {
        $_SESSION['todos'][] = $task;
    }
}

if (isset($_POST['edit'])) {
    $_SESSION['edit_index'] = $_POST['index'];
}

if (isset($_POST['cancel'])) {
    unset($_SESSION['edit_index']);
}


if (isset($_POST['delete'])) {
    $index = $_POST['index'];
    unset($_SESSION['todos'][$index]);
    $_SESSION['todos'] = array_values($_SESSION['todos']);
}

// var_dump($_SESSION['todos']);
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>TO-DO List</h1>

        <form method="post">
            <input type="text" name="task" placeholder="Add Your Taks here">
            <button name="add" type="submit">Add</button>
        </form>

    <ul>
        <?php foreach ($_SESSION['todos'] as $index => $todo):?>
            <li>
                <?php if (isset($_SESSION['edit_index']) && $_SESSION['edit_index'] == $index):?>

                    <form method="post" style="display:inline;">
                        <input type="text" name="task" value="<?= htmlspecialchars($todo) ?>">
                        <input type="hidden" name="index" value="<?= $index ?>">    
                        <button name="save" type="submit">Save</button>
                    </form>

                    <form method="post" style="display:inline;">
                        <input type="hidden" name="index" value="<?= $index ?>">    
                        <button name="cancel" type="submit">cancel</button>
                    </form>
                    
                    
                <?php else: ?>

                    <?= htmlspecialchars($todo) ?>
                    
                    <form method="post" style="display:inline;">
                        <input type="hidden" name="index" value="<?= $index ?>">    
                        <button name="edit" type="submit">Edit</button>
                    </form>
                <?php endif ?>

                <form method="post" style="display:inline;">
                    <input type="hidden" name="index" value="<?= $index ?>">
                    <button name="delete" type="submit">Delete</button>
                </form>

            </li>
        <?php endforeach; ?>
    </ul>   
</body>
</html>