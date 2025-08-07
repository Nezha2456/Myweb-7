<?php
    include 'condb.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.min.css">
    <title>หน้าแสดงข้อมูลสมาชิก</title>
    <style>
        body {
            background-color: #f4f7fa; 
            font-family: 'Arial', sans-serif;
        }

        .container-sm {
            margin-top: 50px;
        }

        .table {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            border: none;
        }

        .table th, .table td {
            vertical-align: middle;
            text-align: center;
        }

        .table thead {
            background-color: #6f42c1; 
            color: white;
        }

        .table-bordered td, .table-bordered th {
            border: none; 
        }

        .btn-custom {
            font-size: 14px;
            padding: 8px 12px;
            text-decoration: none;
            border: none;
        }

        .btn-custom:hover {
            opacity: 0.9;
        }

        .alert-info {
            background-color: #d1ecf1;
            color: #17a2b8;
            border-radius: 8px;
            padding: 15px;
            font-size: 1.2em;
        }

        .card {
            background-color: #ffffff;
            border: 1px solid #ddd;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .card-body {
            padding: 20px;
        }

        .btn-add {
            width: 100%;
            background-color: #28a745; 
            border-color: #28a745;
        }

        .btn-add:hover {
            background-color: #218838;
            border-color: #1e7e34;
        }

        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }

        .btn-danger:hover {
            background-color: #c82333;
            border-color: #bd2130;
        }

        .btn-warning {
            background-color: #ffc107;
            border-color: #ffc107;
        }

        .btn-warning:hover {
            background-color: #e0a800;
            border-color: #d39e00;
        }

        a {
            text-decoration: none;
        }

    </style>
</head>

<body>
    <div class="container-sm">
       
        <div class="alert alert-info text-center">
            <strong>ข้อมูลสมาชิก</strong>
        </div>

        
        <div class="card">
            <div class="card-body">
                <a href="fr_member.php" class="d-inline-flex gap-1">
                    <button type="button" class="btn btn-add btn-lg">เพิ่มข้อมูลสมาชิก</button>
                </a>
            </div>
        </div>

        
        <div class="card">
            <div class="card-body">
                <table class="table table-hover table-striped">
                    <thead>
                        <tr>
                            <th>รหัสสมาชิก</th>
                            <th>ชื่อสมาชิก</th>
                            <th>นามสกุล</th>
                            <th>ชื่อเล่น</th>
                            <th>เพศ</th>
                            <th>ที่อยู่</th>
                            <th>เบอร์โทรศัพท์</th>
                            <th>แก้ไข</th>
                            <th>ลบ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $sql = "SELECT * FROM tbmember";
                            $result = mysqli_query($conn, $sql);

                            while ($row = mysqli_fetch_array($result)) {
                        ?>
                        <tr>
                            <td><?=$row['id']?></td>
                            <td><?=$row['sername']?></td>
                            <td><?=$row['lastname']?></td>
                            <td><?=$row['nickname']?></td>
                            <td><?=$row['gender']?></td>
                            <td><?=$row['addres']?></td>
                            <td><?=$row['tel']?></td>
                            <td><a href="edit_member.php?id=<?=$row['id']?>" onclick="ed(this.href); return false;" class="btn btn-warning btn-custom">แก้ไข</a></td>
                            <td><a href="delete_member.php?id=<?=$row['id']?>" onclick="del(this.href); return false;" class="btn btn-danger btn-custom">ลบ</a></td>
                        </tr>
                        <?php
                            }
                            mysqli_close($conn);
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        
        function del(mypage) {
            var agree = confirm("ยืนยันการลบข้อมูล");
            if (agree) {
                window.location = mypage;
            }
        }

        
        function ed(mypage) {
            var ago = confirm("ยืนยันการแก้ไข");
            if (ago) {
                window.location = mypage;
            }
        }
    </script>
</body>

</html>
