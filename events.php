<?php
require 'database.php';

// INSERT
if (isset($_POST['add'])) {
    $name  = $_POST['event_name'];
    $date  = $_POST['event_date'];
    $venue = $_POST['venue'];
    $fee   = $_POST['fee'];

    if ($name == "" || $date == "" || $venue == "" || $fee == "") {
        echo "All fields are required!<br><br>";
    } else {
        $stmt = $pdo->prepare("INSERT INTO events (event_name, event_date, venue, fee) VALUES (:name, :date, :venue, :fee)");
        $stmt->execute(['name' => $name, 'date' => $date, 'venue' => $venue, 'fee' => $fee]);
        echo "Event added successfully!<br><br>";
    }
}

// UPDATE
if (isset($_POST['update'])) {
    $stmt = $pdo->prepare("UPDATE events SET event_name = :name, event_date = :date, venue = :venue, fee = :fee WHERE event_id = :id");
    $stmt->execute([
        'name'  => $_POST['event_name'],
        'date'  => $_POST['event_date'],
        'venue' => $_POST['venue'],
        'fee'   => $_POST['fee'],
        'id'    => $_POST['event_id']
    ]);
    echo "Event updated successfully!<br><br>";
}

// DELETE
if (isset($_POST['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM events WHERE event_id = :id");
    $stmt->execute(['id' => $_POST['event_id']]);
    echo "Event deleted successfully!<br><br>";
}
?>

<h2>Event Management</h2>
<a href="events.php">Events</a> | <a href="registrations.php">Registrations</a>
<hr>

<form method="POST">
    Event ID (for Update/Delete): <input type="number" name="event_id"><br><br>
    Event Name: <input type="text" name="event_name"><br><br>
    Event Date: <input type="date" name="event_date"><br><br>
    Venue: <input type="text" name="venue"><br><br>
    Fee: <input type="text" name="fee"><br><br>

    <button type="submit" name="add">Add Event</button>
    <button type="submit" name="update">Update Event</button>
    <button type="submit" name="delete">Delete Event</button>
</form>

<h3>Event List</h3>
<?php
// READ
$stmt = $pdo->query("SELECT * FROM events");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($rows) == 0) {
    echo "No events found.";
} else {
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Event Name</th><th>Date</th><th>Venue</th><th>Fee</th></tr>";
    foreach ($rows as $row) {
        echo "<tr>";
        echo "<td>" . $row['event_id'] . "</td>";
        echo "<td>" . $row['event_name'] . "</td>";
        echo "<td>" . $row['event_date'] . "</td>";
        echo "<td>" . $row['venue'] . "</td>";
        echo "<td>" . $row['fee'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}
?>