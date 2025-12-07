                 <?php
            //++++ Connectivity code starts from here ++++\\
            $server = "localhost";
            $user = "root";
            $pass = "";
            $conn = new mysqli($server,$user,$pass);
            $conn->query("CREATE DATABASE IF NOT EXISTS user_details");
            $conn = new mysqli($server,$user,$pass,"user_details");
            if($conn->connect_error){
                die("Connection failed".$conn->connect_error);
             }
                 //++++ Connectivity code ends here ++++\\
                 $conn -> query("CREATE TABLE IF NOT EXISTS Students(
                    ID int Primary Key ,
                    Name varchar(250) ,
                    Address varchar(250))");
                 if(isset($_POST['submit'])){
                      $usid = intval($_POST['uid'] ?? 0);
                      if($usid == 0 ){
                     echo "<script> alert('ID must be in numeric format & always in positive!!!'); </script>";
                     exit();
                     }
                      $unam = htmlspecialchars(trim($_POST['uname'] ?? ''));
                      $uadd = htmlspecialchars(trim($_POST['uaddress'] ?? ''));
                      $check = $conn->query("SELECT ID FROM Students WHERE ID = '$usid'");
                      if($check->num_rows > 0){
                      echo "<script> alert('ID already exists. Please choose a different ID!!!') </script>";
                      } 
                      else {
                     $result = $conn->query("INSERT INTO Students (ID, Name, Address) VALUES ('$usid', '$unam', '$uadd')");
                     if($result){
                        echo "<script> alert('Data insert successful!!!') </script>";
                     }  
                     else {
                        echo "<script> alert('Data insert unsuccessful!!!') </script>" . $conn->error;
                     }
                     }
                    }
                    $conn->close();
        ?> 