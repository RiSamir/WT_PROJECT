<?php
// app/views/layouts/admin_header.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="/assets/css/admin.css">
</head>
<body>
  <header>
    <h2>Admin Dashboard</h2>
    <nav>
      <a href="/admin.php?page=addTeacher">Teacher Add</a>
      <a href="/admin.php?page=updateTeacher">Teacher Update</a>
      <a href="/admin.php?page=deleteTeacher">Teacher Delete</a>
      <a href="/admin.php?page=updateStudent">Student Update</a>
      <a href="/admin.php?page=deleteStudent">Student Delete</a>
      <a href="/admin.php?page=profile">Profile</a>
      <a href="/index.php?page=logout">Logout</a>
    </nav>
  </header>
  <div class="container">