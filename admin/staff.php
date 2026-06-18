<?php
session_start();
include '../config.php';
if (empty($_SESSION['usermail'])) {
    header("Location: ../index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BlueBird - Admin</title>
    <!-- fontowesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- boot -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="css/room.css">
    <style>
        .roombox{
            background-color: #d1d7ff;
            padding: 10px;
        }
    </style>
</head>

<body>
    <div class="addroomsection">
        <?php
        $allowedStaffWork = array("Manager", "Cook", "Helper", "cleaner", "weighter");
        ?>
        <form action="" method="POST">
            <label for="troom">Name :</label>
            <input type="text" name="staffname" class="form-control">

            <label for="bed">Work :</label>
            <select name="staffwork" class="form-control">
                <option value selected></option>
                <option value="Manager">Manager</option>
                <option value="Cook">Cook</option>
                <option value="Helper">Helper</option>
                <option value="cleaner">cleaner</option>
                <option value="weighter">weighter</option>
            </select>

            <button type="submit" class="btn btn-success" name="addstaff">Add Room</button>
        </form>

        <?php
        if (isset($_POST['addstaff'])) {
            $staffname = mysqli_real_escape_string($conn, sanitize_limited_text($_POST['staffname'], 30));
            $staffwork = sanitize_allowlisted_value($_POST['staffwork'], $allowedStaffWork);

            if ($staffname !== '' && $staffwork !== '') {
                $staffwork = mysqli_real_escape_string($conn, $staffwork);
                $sql = "INSERT INTO staff(name,work) VALUES ('$staffname', '$staffwork')";
                $result = mysqli_query($conn, $sql);

                if ($result) {
                    header("Location: staff.php");
                }
            }
        }
        ?>
    </div>


    <!-- here room add because room.php and staff.php both css is similar -->
    <div class="room">
    <?php
        $sql = "select * from staff";
        $re = mysqli_query($conn, $sql)
        ?>
        <?php
        while ($row = mysqli_fetch_array($re)) {
                $staffName = htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8');
                $staffWork = htmlspecialchars($row['work'], ENT_QUOTES, 'UTF-8');
                echo "<div class='roombox'>
						<div class='text-center no-boder'>
                            <i class='fa fa-users fa-5x'></i>
							<h3>" . $staffName . "</h3>
                            <div class='mb-1'>" . $staffWork . "</div>
                            <a href='staffdelete.php?id=". $row['id'] ."'><button class='btn btn-danger'>Delete</button></a>
						</div>
                    </div>";
        }
        ?>
    </div>

</body>

</html>
