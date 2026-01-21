<?php
require "functions.php";

$filename = "tasks.txt";

echo "=== TASK TRACKER ===\n";

$tasks = collectTasks();

saveTasksToFile($tasks, $filename);

echo "\nTasks saved in file:\n";
$tasksFromFile = readTasksFromFile($filename);
showTasks($tasksFromFile);

updateTaskInFile($filename, 0, "Updated task");

echo "\nAfter update and delete:\n";
$remainingTasks = deleteTaskFromFile($filename, 1);
showTasks($remainingTasks);
