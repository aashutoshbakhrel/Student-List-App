<?php
require 'db.php';
$stmt = $conn->query("SELECT * FROM students");
$students = $stmt->fetchAll();
?>

<h2>Student List</h2>
<a href="add_student.php">Add New Student</a><br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Actions</th>
    </tr>

    <?php foreach ($students as $student): ?>
    <tr>
        <td><?= $student['id'] ?></td>
        <td><?= $student['name'] ?></td>
        <td><?= $student['email'] ?></td>
        <td><?= $student['course'] ?></td>
        <td>
            <a href="edit_student.php?id=<?= $student['id'] ?>">Edit</a> |
            <a href="delete_student.php?id=<?= $student['id'] ?>"
               onclick="return confirm('Are you sure?')">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
