<?php require 'config.php'; $title = 'About & Contact';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && strlen(trim($_POST['message'])) >= 10) {
  q("INSERT INTO contacts(name,email,message) VALUES(?,?,?)", 'sss', trim($_POST['name']), trim($_POST['email']), trim($_POST['message']));
  flash('Thank you. We will reply within two working days.'); go('about.php');
}
include 'includes/header.php'; ?>
<div class="cols">
  <div><h2>About HireHub</h2>
    <p class="mute">HireHub is a job portal built on a simple idea: hiring should feel considered, not crowded. Employers post roles with clear details, and candidates apply with a résumé and a short note.</p><br>
    <p class="mute">Job seekers can search by keyword, city and job type, apply online and track the status of each application. Employers can publish, edit and remove listings, and shortlist or reject applicants from their dashboard.</p><br>
    <p class="mute">Office: Indore, Madhya Pradesh, India<br>Email: support@hirehub.com<br>Phone: +91 98765 43210</p></div>
  <div class="panel" style="margin:0"><h2>Contact us</h2>
    <form method="post" class="v" novalidate>
      <label>Name</label><input name="name"><span class="err"></span>
      <label>Email</label><input name="email" type="email"><span class="err"></span>
      <label>Message</label><textarea name="message"></textarea><span class="err"></span>
      <button class="btn">Send message</button>
    </form></div>
</div>
<?php include 'includes/footer.php'; ?>
