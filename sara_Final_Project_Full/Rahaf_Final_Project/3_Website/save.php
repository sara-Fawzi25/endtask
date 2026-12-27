<?php
// save.php: receives the Trainee Form and saves it in MySQL

// Go to the Course Page and show a message (#sent or #error)
function goBack($message) {
  header("Location: course.html#" . $message);
  exit;
}

// 1. Read the eight fields from the form
$fields = ["firstname", "surname", "birth", "phone", "email", "course", "enroll", "code"];
$data = [];
foreach ($fields as $field) {
  $data[$field] = trim($_POST[$field] ?? "");
  if ($data[$field] === "") goBack("error"); // every field is required
}

// 2. Check the email and the telephone number
if (!filter_var($data["email"], FILTER_VALIDATE_EMAIL)) goBack("error");
if (!preg_match("/^([0-9] *){10,14}$/", $data["phone"])) goBack("error");

// 3. Save the trainee. The :names keep the query safe from SQL injection
try {
  require "db.php";
  $sql = "INSERT INTO trainees (firstname, surname, date_of_birth, telephone, email, course, enroll_date, course_code)
          VALUES (:firstname, :surname, :birth, :phone, :email, :course, :enroll, :code)";
  $db->prepare($sql)->execute($data);
} catch (PDOException $e) {
  goBack("error");
}

goBack("sent");
