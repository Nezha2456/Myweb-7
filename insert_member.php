<?php
    include 'condb.php';

      $sername = $_POST["sername"];  
      $lastname = $_POST["lastname"];
      $tel = $_POST["tel"];
      $nickname = $_POST["nickname"];
      $gender = $_POST["gender"];
      $addres = $_POST["addres"];

      $sername = mysqli_real_escape_string($conn, $sername);
      $lastname = mysqli_real_escape_string($conn, $lastname);
      $tel = mysqli_real_escape_string($conn, $tel);
      $nickname = mysqli_real_escape_string($conn, $nickname);
      $gender = mysqli_real_escape_string($conn, $gender);
      $addres = mysqli_real_escape_string($conn, $addres);

      $sql = "INSERT INTO tbmember (sername, lastname, tel , nickname , gender , addres) VALUES ('$sername', '$lastname', '$tel' , '$nickname' , '$gender' , '$addres')";
      $result = mysqli_query($conn, $sql);

      if ($result) {
          echo "<script>
                  alert('บันทึกข้อมูลสำเร็จ');
                  window.location.href = 'show_member.php';
                </script>";
      } else {
          echo "<script>
                  alert('เกิดข้อผิดพลาด: " . mysqli_error($conn) . "');
                  window.location.href = 'show_member.php';
                </script>";
      }

      mysqli_close($conn);
?>
