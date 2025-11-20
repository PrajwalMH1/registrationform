<?php
// Basic server-side sanitization and display for demonstration.
// IMPORTANT: For production, use stronger validation and CSRF protections.
function h($s){ return htmlspecialchars(trim($s ?? ''), ENT_QUOTES, 'UTF-8'); }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo '<div class="card"><strong>Error:</strong> Only POST allowed.</div>';
  exit;
}

$first = h($_POST['first_name'] ?? '');
$last = h($_POST['last_name'] ?? '');
$email = h($_POST['email'] ?? '');
$phone = h($_POST['phone'] ?? '');
$gender = h($_POST['gender'] ?? '');
$course = h($_POST['course'] ?? '');
$dob = h($_POST['dob'] ?? '');
$address = nl2br(h($_POST['address'] ?? ''));

// Simple server-side validation
$errors = [];
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email address.';
if (empty($first) || empty($last)) $errors[] = 'First name and last name are required.';

if (!empty($errors)) {
  echo '<div class="card"><strong>Validation error(s):</strong><ul>';
  foreach ($errors as $err) echo '<li>'.h($err).'</li>';
  echo '</ul></div>';
  exit;
}

// Display formatted result
echo '<div class="card">';
echo '<h2>Application received</h2>';
echo '<div class="kv"><div class="k">Name</div><div class="v">'.$first.' '.$last.'</div></div>';
echo '<div class="kv"><div class="k">Email</div><div class="v"><a href="mailto:'.$email.'">'.$email.'</a></div></div>';
if ($phone) echo '<div class="kv"><div class="k">Phone</div><div class="v">'.$phone.'</div></div>';
if ($gender) echo '<div class="kv"><div class="k">Gender</div><div class="v">'.$gender.'</div></div>';
if ($course) echo '<div class="kv"><div class="k">Course</div><div class="v">'.$course.'</div></div>';
if ($dob) echo '<div class="kv"><div class="k">Date of birth</div><div class="v">'.$dob.'</div></div>';
if ($address) echo '<div class="kv"><div class="k">Address</div><div class="v">'.$address.'</div></div>';
echo '<p style="margin-top:12px;font-size:0.9rem;color:#2d4d6b">Thank you — this data was processed by process.php and returned as formatted HTML.</p>';
echo '</div>';
