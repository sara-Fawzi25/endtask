<?php
// trainees.php: Add, List and Delete trainees using the trainees.xml file
// XML task: the data lives in trainees.xml, this PHP file has the commands
// (we do not use ? placeholders and we do not use $_GET, only POST)

$file = "trainees.xml";

// Open the XML file, or start a new empty one if it is missing
function loadTrainees($file) {
  if (file_exists($file)) {
    return simplexml_load_file($file);
  }
  return new SimpleXMLElement("<trainees></trainees>");
}

// Write the XML object back to the file
function saveTrainees($xml, $file) {
  $xml->asXML($file);
}

// Make text safe to show on the page
function e($text) {
  return htmlspecialchars($text);
}

$xml = loadTrainees($file);
$message = "";

// ----- Add a trainee -----
if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["action"] ?? "") === "add") {
  $fields = ["firstname", "surname", "birth", "phone", "email", "course", "enroll", "code"];
  $data = [];
  $ok = true;
  foreach ($fields as $field) {
    $data[$field] = trim($_POST[$field] ?? "");
    if ($data[$field] === "") $ok = false; // every field is required
  }
  if (!$ok) {
    $message = "Please fill in every field.";
  } elseif (!filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
    $message = "Please enter a valid email.";
  } elseif (!preg_match("/^([0-9] *){10,14}$/", $data["phone"])) {
    $message = "The phone number must be 10 to 14 digits.";
  } else {
    // Add a new <trainee> element with the same field names as trainees.xml
    $trainee = $xml->addChild("trainee");
    $trainee->addChild("firstname", e($data["firstname"]));
    $trainee->addChild("surname", e($data["surname"]));
    $trainee->addChild("dateofbirth", e($data["birth"]));
    $trainee->addChild("telephone", e($data["phone"]));
    $trainee->addChild("email", e($data["email"]));
    $trainee->addChild("course", e($data["course"]));
    $trainee->addChild("enrolldate", e($data["enroll"]));
    $trainee->addChild("coursecode", e($data["code"]));
    saveTrainees($xml, $file);
    header("Location: trainees.php#list");
    exit;
  }
}

// ----- Delete a trainee -----
if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["action"] ?? "") === "delete") {
  $position = (int)($_POST["position"] ?? -1);
  if (isset($xml->trainee[$position])) {
    unset($xml->trainee[$position]);
    saveTrainees($xml, $file);
  }
  header("Location: trainees.php#list");
  exit;
}
?>
<!DOCTYPE html>
<!-- Student: Rahaf   ID: MD252031 -->
<!-- Trainees (XML) Page: add, list and delete trainees in trainees.xml -->
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AOU | Trainees (XML)</title>
  <link rel="icon" href="images/logo.svg">
  <!-- Link to the CSS file (colours and layout) -->
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <!-- Header: logo and centre name -->
  <header>
    <img src="images/logo.svg" alt="AOU logo" width="60" height="60">
    <h1>AOU</h1>
  </header>

  <!-- Main menu -->
  <nav aria-label="Main menu">
    <ul>
      <li><a href="index.html">Home</a></li>
      <li><a href="index.html#courses">Courses</a></li>
      <li><a href="course.html#form">Trainee Form</a></li>
      <li><a href="trainees.php">List / Delete Trainees</a></li>
      <li><a href="#contact">Contact Us</a></li>
    </ul>
  </nav>

  <main>
    <!-- Add Trainee form: saves straight into trainees.xml -->
    <section class="box" id="add">
      <h2>Add Trainee</h2>
      <?php if ($message) { ?>
        <p class="sent error" style="display:block"><?php echo e($message); ?></p>
      <?php } ?>
      <form class="form-grid" method="post" action="trainees.php#add">
        <input type="hidden" name="action" value="add">
        <div>
          <label for="firstname">Firstname</label>
          <input type="text" id="firstname" name="firstname" required>
        </div>
        <div>
          <label for="surname">Surname</label>
          <input type="text" id="surname" name="surname" required>
        </div>
        <div>
          <label for="birth">Date of Birth</label>
          <input type="date" id="birth" name="birth" min="1900-01-01" max="2026-12-31" required>
        </div>
        <div>
          <label for="phone">Telephone number</label>
          <input type="tel" id="phone" name="phone" pattern="([0-9] *){10,14}" placeholder="0966 50 000 0000" title="10 to 14 digits, spaces allowed" required>
        </div>
        <div>
          <label for="email">Email</label>
          <input type="email" id="email" name="email" placeholder="name@example.com" required>
        </div>
        <div>
          <label for="course">Course</label>
          <input type="text" id="course" name="course" list="courselist" placeholder="Java programming" required>
          <datalist id="courselist">
            <option value="Java programming">
            <option value="Database Theory">
            <option value="Website design">
            <option value="Presentation Skills">
          </datalist>
        </div>
        <div>
          <label for="enroll">Enroll date</label>
          <input type="date" id="enroll" name="enroll" required>
        </div>
        <div>
          <label for="code">Course Code</label>
          <select id="code" name="code" required>
            <option value="">Choose a code</option>
            <option>SD123</option>
            <option>BUS123</option>
            <option>ENG123</option>
          </select>
        </div>
        <div>
          <button type="submit" class="button main-button">Add Trainee</button>
          <button type="reset" class="button">Clear</button>
        </div>
      </form>
    </section>

    <!-- List and Delete: reads every <trainee> from trainees.xml -->
    <section class="box" id="list">
      <h2>Trainees</h2>
      <p>Number of trainees: <?php echo count($xml->trainee); ?></p>
      <div class="scroll">
        <table class="list">
          <tr><th>Name</th><th>Email</th><th>Course</th><th>Enroll date</th><th>Course Code</th><th>Delete</th></tr>
          <?php
          // We count the position ourselves: a foreach on XML gives the
          // tag name as the key ("trainee"), not a row number, so we
          // cannot rely on the loop key here.
          $position = 0;
          foreach ($xml->trainee as $t) {
          ?>
          <tr>
            <td><?php echo e($t->firstname . " " . $t->surname); ?></td>
            <td><?php echo e($t->email); ?></td>
            <td><?php echo e($t->course); ?></td>
            <td><?php echo e($t->enrolldate); ?></td>
            <td><?php echo e($t->coursecode); ?></td>
            <td>
              <!-- confirm() asks before deleting -->
              <form method="post" action="trainees.php#list" onsubmit="return confirm('Delete this trainee?')">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="position" value="<?php echo $position; ?>">
                <button type="submit" class="button">Delete</button>
              </form>
            </td>
          </tr>
          <?php $position++; } ?>
        </table>
      </div>
    </section>

    <!-- Link back to the Home Page -->
    <p class="back"><a class="button main-button" href="index.html">Back to Home</a></p>
  </main>

  <!-- Footer -->
  <footer id="contact">
    <p>Contact us: <a href="mailto:Aou@gmail.sa">Aou@gmail.sa</a></p>
    <!-- Social media links: change each href to your own account -->
    <!-- WhatsApp format: https://wa.me/9665XXXXXXXX -->
    <ul class="social">
      <li><a href="https://x.com/" target="_blank" rel="noopener">Twitter</a></li>
      <li><a href="https://www.tiktok.com/" target="_blank" rel="noopener">TikTok</a></li>
      <li><a href="https://www.whatsapp.com/" target="_blank" rel="noopener">WhatsApp</a></li>
      <li><a href="https://www.facebook.com/" target="_blank" rel="noopener">Facebook</a></li>
    </ul>
  </footer>
</body>
</html>
