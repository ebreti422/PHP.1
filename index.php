<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
$students = [
    ["S101", "Ada Lovelace", 3.9],
    ["S102", "Linus Torvalds", 3.2],
    ["S103", "Grace Hopper", 3.7],
    ["S104", "Margaret Hamilton", 3.8],
];

$avgGpa = 0; // TODO: compute average GPA in PHP
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Student Roster</title></head>
<body>
  <h2>Student Roster</h2>
  <table border="1" cellpadding="6">
    <thead>
      <tr><th>ID</th><th>Name</th><th>GPA</th></tr>
    </thead>
    <tbody>
      <?php
      $totalGpa = 0;
      $studentCount = count($students);
      foreach ($students as $student) {
          echo "<tr>";
          echo "<td>" . htmlspecialchars($student[0]) . "</td>";
          echo "<td>" . htmlspecialchars($student[1]) . "</td>";
          echo "<td>" . htmlspecialchars($student[2]) . "</td>";
          echo "</tr>";
          $totalGpa += $student[2];
      }
      $avgGpa = $totalGpa / $studentCount;
      ?>
      <tr>
          <td colspan="2"><strong>Average GPA</strong></td>
          <td><?= number_format($avgGpa, 2) ?></td>
      </tr>
    </tbody>
  </table>
</body>
</html>
</body>
</html>