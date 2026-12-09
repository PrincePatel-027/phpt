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

<?php
$data = $conn->query("SELECT * FROM books");
$booklist = $data->fetchAll();

if(isset($_POST['iadd']) || isset($_POST['iupdate']))
{
    $iid = $_POST['iid'];
    $mname = $_POST['mname'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $bid = $_POST['bid'];

    if(empty($mname) || empty($email) || empty($mobile) || empty($bid))
    {
        echo "All fields are required";
    }
    elseif(!preg_match("/^[A-Za-z ]+$/",$mname))
    {
        echo "Invalid Member Name";
    }
    elseif(!filter_var($email,FILTER_VALIDATE_EMAIL))
    {
        echo "Invalid Email";
    }
    elseif(!preg_match("/^\d{10}$/",$mobile))
    {
        echo "Invalid Mobile Number";
    }
    elseif(!preg_match("/^\d+$/",$bid))
    {
        echo "Invalid Book ID";
    }
    elseif(isset($_POST['iupdate']) && !preg_match("/^\d+$/",$iid))
    {
        echo "Invalid Issue ID";
    }
    else
    {
        if(isset($_POST['iadd']))
        {
            $data = $conn->exec("INSERT INTO issues(mname,email,mobile,bid) VALUES('$mname','$email','$mobile','$bid')");

            if($data)
                echo "Book Issued Successfully";
            else
                echo "Operation Unsuccessful";
        }

        if(isset($_POST['iupdate']))
        {
            $data = $conn->exec("UPDATE issues SET mname='$mname',email='$email',mobile='$mobile',bid='$bid' WHERE iid='$iid'");

            if($data)
                echo "Issue Updated Successfully";
            else
                echo "No Record Updated";
        }
    }
}

if(isset($_POST['idelete']))
{
    $iid = $_POST['iid'];

    if(!preg_match("/^\d+$/",$iid))
    {
        echo "Invalid Issue ID";
    }
    else
    {
        $data = $conn->exec("DELETE FROM issues WHERE iid='$iid'");

        if($data)
            echo "Issue Deleted Successfully";
        else
            echo "Record Not Found";
    }
}

?>

<h2>Book Issue Management</h2>

<form method="POST">

    <input type="text" name="iid" placeholder="Issue ID"><br>
    <input type="text" name="mname" placeholder="Member Name"><br>
    <input type="text" name="email" placeholder="Email"><br>
    <input type="text" name="mobile" placeholder="Mobile"><br>

    <select name="bid">

        <option value="">Select Book</option>

        <?php
        foreach($booklist as $b)
        {
        ?>
            <option value="<?php echo $b['bid']; ?>">
                <?php echo $b['bname']; ?>
            </option>
        <?php
        }
        ?>

    </select>

    <br>
    <input type="submit" name="iadd" value="Issue">
    <input type="submit" name="iview" value="View">
    <input type="submit" name="iupdate" value="Update">
    <input type="submit" name="idelete" value="Delete">

</form>

<?php

if(isset($_POST['iview']))
{
    $data = $conn->query("SELECT issues.*,books.bname FROM issues JOIN books ON issues.bid=books.bid");

    $issues = $data->fetchAll();

    if(empty($issues))
    {
        echo "No Records Found";
    }
    else
    {
        ?>

        <table border="1">
            <tr>
                <th>Issue ID</th>
                <th>Member Name</th>
                <th>Email</th>
                <th>Mobile</th>
                <th>Book Name</th>
            </tr>

            <?php foreach($issues as $i){ ?>

            <tr>
                <td><?php echo $i['iid']; ?></td>
                <td><?php echo $i['mname']; ?></td>
                <td><?php echo $i['email']; ?></td>
                <td><?php echo $i['mobile']; ?></td>
                <td><?php echo $i['bname']; ?></td>
            </tr>

            <?php } ?>

        </table>

        <?php
    }
}

?>