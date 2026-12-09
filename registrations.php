<?php
require 'database.php';

// INSERT with Validation
if (isset($_POST['register'])) {
    $name     = $_POST['participant_name'];
    $email    = $_POST['email'];
    $mobile   = $_POST['mobile'];
    $event_id = $_POST['event_id'];

    if ($name == "" || $email == "" || $mobile == "" || $event_id == "") {
        echo "Error: All fields are required!<br><br>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Error: Invalid email format!<br><br>";
    } elseif (!is_numeric($mobile) || strlen($mobile) != 10) {
        echo "Error: Mobile number must be 10 digits!<br><br>";
    } else {
        $stmt = $pdo->prepare("INSERT INTO registrations (participant_name, email, mobile, event_id) VALUES (:name, :email, :mobile, :event_id)");
        $stmt->execute([
            'name'     => $name,
            'email'    => $email,
            'mobile'   => $mobile,
            'event_id' => $event_id
        ]);
        echo "Participant registered successfully!<br><br>";
    }
}

// UPDATE
if (isset($_POST['update'])) {
    $stmt = $pdo->prepare("UPDATE registrations SET participant_name = :name, email = :email, mobile = :mobile, event_id = :event_id WHERE registration_id = :id");
    $stmt->execute([
        'name'     => $_POST['participant_name'],
        'email'    => $_POST['email'],
        'mobile'   => $_POST['mobile'],
        'event_id' => $_POST['event_id'],
        'id'       => $_POST['registration_id']
    ]);
    echo "Registration updated successfully!<br><br>";
}

// DELETE
if (isset($_POST['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM registrations WHERE registration_id = :id");
    $stmt->execute(['id' => $_POST['registration_id']]);
    echo "Registration deleted successfully!<br><br>";
}

// Fetch Events for Dropdown
$events = $pdo->query("SELECT event_id, event_name FROM events")->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Participant Registration</h2>
<a href="events.php">Events</a> | <a href="registrations.php">Registrations</a>
<hr>

<form method="POST">
    Registration ID (for Update/Delete): <input type="number" name="registration_id"><br><br>
    Participant Name: <input type="text" name="participant_name"><br><br>
    Email: <input type="text" name="email"><br><br>
    Mobile: <input type="text" name="mobile"><br><br>
    Select Event:
    <select name="event_id">
        <option value="">-- Select Event --</option>
        <?php
        foreach ($events as $e) {
            echo "<option value='" . $e['event_id'] . "'>" . $e['event_name'] . "</option>";
        }
        ?>
    </select><br><br>

    <button type="submit" name="register">Register</button>
    <button type="submit" name="update">Update</button>
    <button type="submit" name="delete">Delete</button>
</form>

<h3>Registration List</h3>
<?php
// READ with Event Name
$stmt = $pdo->query("SELECT r.registration_id, r.participant_name, r.email, r.mobile, e.event_name
                     FROM registrations r
                     JOIN events e ON r.event_id = e.event_id");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($rows) == 0) {
    echo "No registrations found.";
} else {
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Participant Name</th><th>Email</th><th>Mobile</th><th>Event Name</th></tr>";
    foreach ($rows as $row) {
        echo "<tr>";
        echo "<td>" . $row['registration_id'] . "</td>";
        echo "<td>" . $row['participant_name'] . "</td>";
        echo "<td>" . $row['email'] . "</td>";
        echo "<td>" . $row['mobile'] . "</td>";
        echo "<td>" . $row['event_name'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}
?>