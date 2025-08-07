<?php
    include 'condb.php';

    $id = $_POST['id'];
    $sername = $_POST['sername'];
    $lastname = $_POST['lastname'];
    $tel = $_POST['tel'];
    $nickname = $_POST['nickname'];
    $gender = $_POST['gender'];
    $addres = $_POST['addres'];

    $sql = "UPDATE tbmember set sername = '$sername',lastname = '$lastname',tel = '$tel',nickname = '$nickname',gender = '$gender',addres = '$addres'   WHERE id = '$id'";
    $result = mysqli_query($conn,$sql);

    if ($result) {
        echo "<script>
                alert('แก้ไขข้อความสำเร็จ');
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