<?php
session_start();
include 'functions.php';
cekRole(['admin']);
include '../config/db.php';
$id = $_GET['id'];

$conn->query("DELETE FROM users WHERE id=$id");
header("Location: user-list.php");