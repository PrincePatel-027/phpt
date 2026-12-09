<?php
$conn= new PDO("mysql:host=localhost;dbname=library","root","");

if(isset($_POST['add'])){


    $bid = $_POST['bid'];
    $bname = $_POST['bname'];
    $author = $_POST['author'];
    $price = $_POST['price'];

    if(empty($bid) || empty($bname) || empty($author) || $price == "")
    {
        echo "All fields are required";
    }
    elseif(!preg_match("/^\d+$/",$bid))
    {
        echo "Invalid Book ID";
    }
    elseif(!preg_match("/^[A-Za-z ]+$/",$author))
    {
        echo "Invalid Author";
    }
    elseif(!is_numeric($price) || $price < 0)
    {
        echo "Invalid Price";
    }

    else{
    $data = $conn->query("SELECT * FROM books WHERE bid='$bid'");
    $rows = $data->fetchAll();

    if(!empty($rows))
    {
    echo "Book ID already exists";
    }
else
    {
        $data = $conn->exec("INSERT INTO books(bid,bname,author,price) VALUES('$bid','$bname','$author','$price')");

        if($data){
            echo "Data added Successfully";
        }
        else
            {
                echo "Operation Unsucessful";
            }

        }    
    }
}

if(isset($_POST['update']))
{
    $bid = $_POST['bid'];
    $bname = $_POST['bname'];
    $author = $_POST['author'];
    $price = $_POST['price'];

    if(empty($bid) || empty($bname) || empty($author) || $price == "")
    {
        echo "All fields are required";
    }
    elseif(!preg_match("/^\d+$/",$bid))
    {
        echo "Invalid Book ID";
    }
    elseif(!preg_match("/^[A-Za-z ]+$/",$author))
    {
        echo "Invalid Author";
    }
    elseif(!is_numeric($price) || $price < 0)
    {
        echo "Invalid Price";
    }
    else
    {
        $data = $conn->exec("UPDATE books SET bname='$bname',author='$author',price='$price' WHERE bid='$bid'");

        if($data)
            echo "Data Updated Successfully";
        else
            echo "No record updated";
    }
}

if(isset($_POST['delete']))
{
    $bid = $_POST['bid'];

    if(empty($bid))
    {
        echo "Book ID is required";
    }
    elseif(!preg_match("/^\d+$/",$bid))
    {
        echo "Invalid Book ID";
    }
    else
    {
        $data = $conn->exec("DELETE FROM books WHERE bid='$bid'");

        if($data)
            echo "Data Deleted Successfully";
        else
            echo "Record not found";
    }
}

?>

<html>
    <form method="POST">
        <input type="text" name="bid" placeholder="Book ID: "><br>
        <input type="text" name="bname" placeholder="Book Name: "><br>
        <input type="text" name="author" placeholder="Author: "><br>
        <input type="text" name="price" placeholder="Price: ">

        <br><input type="submit" name="add" value="Add">
        <input type="submit" name="view" value="View">
        <input type="submit" name="update" value="Update">
        <input type="submit" name="delete" value="Delete">
    </form>
</html>

<?php

if(isset($_POST['view']))
    {
        $data = $conn->query("SELECT * from books");
        $books = $data->fetchAll();

        if(empty($books)){
            echo "No records found";
        }
            else{
            
            ?>

            <table border='1'>
            <tr>
                <th>Book ID</th>
                <th>Book Name</th>
                <th>Author</th>
                <th>Price</th>
            </tr>
            <?php
            foreach($books as $b){
             ?>
             <tr>
                <td><?php echo $b['bid']; ?></td>
                <td><?php echo $b['bname']; ?></td>
                <td><?php echo $b['author']; ?></td>
                <td><?php echo $b['price']; ?></td>
                
             </tr>
            
            <?php    
            }
            ?>
            </table>
            <?php
        }
    }

?>