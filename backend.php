<?php
    /*Connection*/
    $host="localhost";
    $username="root";
    $password=" ";
    $database="siwesPortal";
    $conn=mysqli_connect($host, $username, $password,$database);
    $conn-> set_charset ("utf8mb4");

    /*Insert*/
    if(isset($_POST['submit'])){
        $email=$_POST['email'];
        $name=$_POST['name'];
        $Matric_No=$_POST['matric'];
        $phone=$_POST['gsm'];
        $address= trim($_POST['address']);
        $bank_name=$_POST['bank'];
        $acc_no=$_POST['acc-number'];
        $acc_name=$_POST['acc-name'];
        $sort_code=$_POST['sort'];
        $IT_place= trim($_POST['place']);
        $interest=$_POST['area'];
        $level=$_POST['level'];
        $Department=$_POST['dept'];
        $stmt=$conn->prepare("INSERT INTO siwes (Name, Email, Matric_No, Department, Address, GSM, Sort_Code, Place_of_IT, Level, Acc_Name, Acc_Number, Bank_Name, Area_of_Interest) VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssssssss", $email, $name, $Matric_No, $phone, $address, $bank_name, $acc_no, $acc_name, $sort_code, $IT_place, $interest, $level, $Department);
        $stmt->execute();
        if($stmt){
            echo 'Registered Successfully';
        }else{
            echo 'Failed to Register';
        }
        $stmt->close();
        header("Location: index.php");
        
        exit(); 
    }
    /*Update*/
   /* if(isset($_POST['submit'])){
        $email=$_POST['email'];
        $name=$_POST['name'];
        $Matric_No=$_POST['matric'];
        $phone=$_POST['gsm'];
        $address=$_POST['address'];
        $bank_name=$_POST['bank'];
        $acc_no=$_POST['acc-number'];
        $acc_name=$_POST['acc-name'];
        $sort_code=$_POST['sort'];
        $IT_place=$_POST['place'];
        $interest=$_POST['area'];
        $level=$_POST['level'];
        $Department=$_POST['dept'];
        $stmt=$conn->prepare("UPDATE siwes SET (Name=?, Email=?,Matric_No=?, Department=?, Address=?, GSM=?, Sort_Code=?, Place_of_IT=?, Level=?, Acc_Name=?, Acc_Number=?, Bank_Name=?, Area_of_Interest=?)");
        $stmt->bind_param("sssssiississ", $email, $name, $phone, $address, $bank_name, $acc_no, $acc_name, $sort_code, $IT_place, $interest, $level, $Department);
        $stmt->execute();
        $stmt->close();
        exit(); 
    }
    /*View a Record*/
  /*  if(isset($_POST['submit'])){
        $Matric_No=$_POST['matric'];
        $stmt=$conn->prepare("SELECT * FROM siwes WHERE Matric_No=?");
        $stmt->bind_param("s", $Matric_No);
        $stmt->execute();
        $stmt->close();
        exit(); 
    }
    */   
?>