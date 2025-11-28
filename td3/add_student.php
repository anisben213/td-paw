<?php
// Simple add_student.php that reads POST, validates, and writes to students.json
function respond($msg){
  echo '<p>' . htmlspecialchars($msg) . '</p>';
  echo '<p><a href="add_student_form.html">Back</a></p>';
  exit;
}
if($_SERVER['REQUEST_METHOD'] === 'GET'){
  header('Location: add_student_form.html'); exit;
}
$id = trim($_POST['student_id'] ?? '');
$name = trim($_POST['name'] ?? '');
$group = trim($_POST['group'] ?? '');
if($id === '' || !ctype_digit($id)) respond('Student ID required and must be numbers only.');
if($name === '' || !preg_match('/^[\p{L} \-]+$/u', $name)) respond('Name required and must contain letters only.');
// load existing
$file = 'students.json';
$students = [];
if(file_exists($file)) {
  $students = json_decode(file_get_contents($file), true) ?: [];
}
$students[] = ['student_id'=>$id,'name'=>$name,'group'=>$group];
file_put_contents($file, json_encode($students, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
respond('Student added successfully.');
?>
