<?php
// take_attendance.php - loads students.json and saves today's attendance file
$file = 'students.json';
if(!file_exists($file)) {
  echo 'No students.json found. Use add_student.php to add students.'; exit;
}
$students = json_decode(file_get_contents($file), true);
if($_SERVER['REQUEST_METHOD'] === 'GET'){
  echo '<form method="post">';
  foreach($students as $s){
    echo '<div>' . htmlspecialchars($s['student_id']) . ' - ' . htmlspecialchars($s['name']) . 
         ' <label><input type="radio" name="s'.htmlspecialchars($s['student_id']).'" value="present" checked>Present</label>' .
         ' <label><input type="radio" name="s'.htmlspecialchars($s['student_id']).'" value="absent">Absent</label></div>';
  }
  echo '<button type="submit">Save attendance</button></form>';
  exit;
}
$today = date('Y-m-d');
$outFile = "attendance_{$today}.json";
if(file_exists($outFile)){ echo 'Attendance for today has already been taken.'; exit; }
$attendance = [];
foreach($students as $s){
  $key = 's' . $s['student_id'];
  $status = $_POST[$key] ?? 'absent';
  $attendance[] = ['student_id'=>$s['student_id'],'status'=>$status];
}
file_put_contents($outFile, json_encode($attendance, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
echo 'Attendance saved to ' . htmlspecialchars($outFile);
?>
