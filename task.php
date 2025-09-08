<?php
$filename = 'tasks.json';


function get_tasks() {
    global $filename;
    if (!file_exists($filename)) file_put_contents($filename, '[]');
    return json_decode(file_get_contents($filename), true);
}

function save_tasks($tasks) {
    global $filename;
    file_put_contents($filename, json_encode($tasks, JSON_PRETTY_PRINT));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tasks = get_tasks();

    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add' && !empty(trim($_POST['task']))) {
            $task = htmlspecialchars(trim($_POST['task']));
            $tasks[] = ['text' => $task, 'completed' => false];
        } elseif ($_POST['action'] == 'delete' && isset($_POST['index'])) {
            unset($tasks[$_POST['index']]);
            $tasks = array_values($tasks); 
        } elseif ($_POST['action'] == 'toggle' && isset($_POST['index'])) {
            $tasks[$_POST['index']]['completed'] = !$tasks[$_POST['index']]['completed'];
        }
    }

    save_tasks($tasks);
    header('Location: task.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Simple To-Do App</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>📝 To-Do List</h1>
        <form method="post">
            <input type="hidden" name="action" value="add">
            <input type="text" name="task" placeholder="Enter a new task..." required>
            <button type="submit">Add</button>
        </form>

        <ul id="task-list">
            <?php foreach (get_tasks() as $index => $task): ?>
                <li class="<?= $task['completed'] ? 'completed' : '' ?>">
                    <form method="post" style="display:inline;">
                        <input type="hidden" name="action" value="toggle">
                        <input type="hidden" name="index" value="<?= $index ?>">
                        <label><input type="checkbox" onchange="this.form.submit()" <?= $task['completed'] ? 'checked' : '' ?>> 
                            <span><?= $task['text'] ?></span>
                        </label>
                    </form>
                    <form method="post" style="display:inline;">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="index" value="<?= $index ?>">
                        <button type="submit" class="delete-btn">Delete</button>
                    </form>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</body>
</html>