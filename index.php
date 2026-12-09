<?php

$conn = new PDO("mysql:host=localhost;dbname=practice", "root", "");

// INSERT
if(isset($_POST['add']))
{
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $age = $_POST['age']

    $stmt = $conn->prepare("INSERT INTO student VALUES(?,?,?,?)");
    $stmt->execute([$id,$name,$email,$age]);

    echo "Record Added";
}

// UPDATE
if(isset($_POST['update']))
{
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $age = $_POST['age'];

    $stmt = $conn->prepare("UPDATE student SET name=?,email=?,age=? WHERE id=?");
    $stmt->execute([$name,$email,$age,$id]);

    echo "Update Query Executed";
}

// DELETE
if(isset($_POST['delete']))
{
    $id = $_POST['id'];

    $stmt = $conn->prepare("DELETE FROM student WHERE id=?");
    $stmt->execute([$id]);

    echo "Delete Query Executed";
}

?>

<form method="POST">

    <input type="number" name="id" placeholder="ID">
    <input type="text" name="name" placeholder="Name">
    <input type="text" name="email" placeholder="Email">
    <input type="number" name="age" placeholder="Age">

    <input type="submit" name="add" value="Add">
    <input type="submit" name="view" value="View">
    <input type="submit" name="update" value="Update">
    <input type="submit" name="delete" value="Delete">

</form>

<br><br>

<?php

// VIEW
if(isset($_POST['view']))
{
    $stmt = $conn->prepare("SELECT * FROM student");
    $stmt->execute();
    $student = $stmt->fetchAll();

    echo "<table border='1'>";
    echo "<tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Age</th>
          </tr>";

    foreach($student as $s)
    {
        echo "<tr>";
        echo "<td>".$s['id']."</td>";
        echo "<td>".$s['name']."</td>";
        echo "<td>".$s['email']."</td>";
        echo "<td>".$s['age']."</td>";
        echo "</tr>";
    }

    echo "</table>";
}

?>