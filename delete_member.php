<?php
    include 'condb.php';

    $idm = $_GET['id'];
    $sql = "DELETE FROM tbmember WHERE id = '$idm'";

    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "<script>alert('ลบข้อมูลสำเร็จ');</script>";
        echo "<script>window.location='show_member.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
        echo "<script>alert('ลบข้อมูลผิดพลาด');</script>";
    }

    mysqli_close($conn);
?>