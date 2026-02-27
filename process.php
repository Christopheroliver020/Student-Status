<?php
session_start();
require_once("Student.php");

if (!isset($_SESSION['students'])) {
    $_SESSION['students'] = [];
}

// Add student
if (isset($_POST['submit'])) {
    $student = new Student(
        $_POST['id'],
        $_POST['firstname'],
        $_POST['lastname'],
        $_POST['course'],
        $_POST['grade']
    );

    $_SESSION['students'][$_POST['id']] = $student;

    header("Location: index.php");
    exit();
}

// Delete student
if (isset($_GET['delete'])) {
    unset($_SESSION['students'][$_GET['delete']]);

    header("Location: index.php");
    exit();
}