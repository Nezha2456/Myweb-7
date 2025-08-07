<?php
    include 'condb.php';
    $id = $_GET['id'];
    $sql = "SELECT * FROM tbmember WHERE id = '$id' ";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_array($result);
?>  
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขข้อมูลสมาชิก</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .container {
            margin-top: 50px;
        }

        .form-container {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.5);
        }

        .form-title {
            text-align: center;
            margin-bottom: 30px;
            font-size: 1.8em;
            color: #007bff;
        }

        .btn-submit,.btn-cancel {
            width: 100%;
        }

        .btn-cancel {
            margin-top: 10px;
        }

        .radio-group {
            display: flex;
            justify-content: space-around;
        }

        .form-label {
            font-weight: bold;
        }

        .form-group {
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="form-container">
                    <div class="form-title alert alert-info">แก้ไขข้อมูลสมาชิก</div>
                    <form method="POST" action="update_member.php">
         
                        <div class="form-group">
                            <label class="form-label">รหัสสมาชิก</label>
                            <input class="form-control" type="text" name="id" value="<?=$row['id']?>" readonly>
                        </div>

     
                        <div class="form-group">
                            <label class="form-label">ชื่อสมาชิก</label>
                            <input class="form-control" type="text" name="sername" value="<?=$row['sername']?>" required>
                        </div>


                        <div class="form-group">
                            <label class="form-label">นามสกุล</label>
                            <input class="form-control" type="text" name="lastname" value="<?=$row['lastname']?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">ชื่อเล่น</label>
                            <input class="form-control" type="text" name="nickname" value="<?=$row['nickname']?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">ที่อยู่</label>
                            <input class="form-control" type="text" name="addres" value="<?=$row['addres']?>" required>
                        </div>


                        <div class="form-group">
                            <label class="form-label">เบอร์โทรศัพท์</label>
                            <input class="form-control" type="number" name="tel" value="<?=$row['tel']?>" required>
                        </div>


                        <div class="form-group">
                            <label class="form-label">เพศ</label><br>
                            <div class="radio-group">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="gender" id="man" value="ชาย" <?= ($row['gender'] == 'ชาย') ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="man">ชาย</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="gender" id="female" value="หญิง" <?= ($row['gender'] == 'หญิง') ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="female">หญิง</label>
                                </div>

                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="other">เพศ (อื่นๆ)</label>
                            <input class="form-control" type="text" name="other" id="other" placeholder="ระบุเพศอื่นๆ">
                        </div>


                        <div class="form-group">
                            <input type="submit" value="อัพเดทข้อมูล" class="btn btn-success btn-submit">
                        </div>
                        <div class="form-group">
                            <a href="show_member.php">
                                <button type="button" class="btn btn-danger btn-cancel">ยกเลิก</button>
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>
