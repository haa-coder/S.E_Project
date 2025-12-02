
<?php

if(!isset($_SESSION)){
    session_start();
}
include_once('../dbConnection.php');
//Checking email already exist

if(isset($_POST['checkemail']) && isset($_POST['email'])){
    $email = $_POST['email'];
   $sql = "SELECT stu_email FROM student WHERE stu_email='$email'";
    $result = $conn->query($sql);
    $row = $result->num_rows;

    echo json_encode($row);
    exit();  // VERY IMPORTANT
}


//Insert Student
if(isset($_POST['fullname']) && isset($_POST['email']) && isset($_POST['password']) && isset($_POST['confirmpassword'])){

    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirmpassword = $_POST['confirmpassword'];

    $sql = "INSERT INTO student(stu_name, stu_email, stu_pass, stu_conf_pass) VALUES('$fullname', '$email', '$password', '$confirmpassword')";

    if($conn->query($sql)==TRUE){
        echo json_encode("OK");

    } else{
        echo json_encode("Failed");
    }
}
   //Student Login
if(isset($_POST['checkLogemail']) && isset($_POST['stuLogEmail']) && isset($_POST['stuLogPass'])){

    $stuLogEmail = $_POST['stuLogEmail'];
    $stuLogPass  = $_POST['stuLogPass'];

    $sql = "SELECT * FROM student WHERE stu_email='$stuLogEmail' AND stu_pass='$stuLogPass'";
    $result = $conn->query($sql);

    if($result->num_rows == 1){

        $data = $result->fetch_assoc();  // GET student data

        $_SESSION['is_login'] = true;
        $_SESSION['stuLogEmail'] = $stuLogEmail;
        $_SESSION['stu_name'] = $data['stu_name']; // SAVE NAME

        echo json_encode(1);   // success
    } 
    else {
        echo json_encode(0);   // invalid
    }
}
?>

