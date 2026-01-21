<?php

$filename = "tasks.txt";

function saveTasksToFile($tasks, $filename) {
    file_put_contents($filename, implode(PHP_EOL, $tasks));
}

function readTasksFromFile($filename) {
    if (!file_exists($filename)) {
        return [];
    }
    return file($filename, FILE_IGNORE_NEW_LINES);
}

function collectTasks($tasks = []) {
    echo "Enter a task (type 'done' to finish): ";
    $input = trim(fgets(STDIN));

    if (strtolower($input) === "done") {
        return $tasks;
    }

    $tasks[] = $input;
    return collectTasks($tasks);
}

function showTasks($tasks, $index = 0) {
    if ($index >= count($tasks)) {
        return;
    }

    echo $index . " -> " . $tasks[$index] . PHP_EOL;
    showTasks($tasks, $index + 1);
}

function updateTaskInFile($filename, $index, $newTask) {
    $tasks = readTasksFromFile($filename);

    if (isset($tasks[$index])) {
        $tasks[$index] = $newTask;
        saveTasksToFile($tasks, $filename);
    }
}

function deleteTaskFromFile($filename, $index) {
    $tasks = readTasksFromFile($filename);

    if (isset($tasks[$index])) {
        unset($tasks[$index]);
        $tasks = array_values($tasks);
        saveTasksToFile($tasks, $filename);
    }

    return $tasks;
}
