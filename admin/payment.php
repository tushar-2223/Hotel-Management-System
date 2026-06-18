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
    <!-- boot -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <!-- fontowesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer"/>
	<!-- css for table and search bar -->
	<link rel="stylesheet" href="css/roombook.css">

</head>
<body>
	<div class="searchsection">
        <input type="text" name="search_bar" id="search_bar" placeholder="search..." onkeyup="searchFun()">
    </div>

    <div class="roombooktable" class="table-responsive-xl">
        <?php
            $paymanttablesql = "SELECT * FROM payment";
            $paymantresult = mysqli_query($conn, $paymanttablesql);

            $nums = mysqli_num_rows($paymantresult);
        ?>
        <table class="table table-bordered" id="table-data">
            <thead>
                <tr>
                    <th scope="col">Id</th>
                    <th scope="col">Name</th>
                    <th scope="col">Room Type</th>
                    <th scope="col">Bed Type</th>
                    <th scope="col">Check In</th>
                    <th scope="col">Check In</th>
					<th scope="col">No of Day</th>
                    <th scope="col">No of Room</th>
					<th scope="col">Meal Type</th>
                    <th scope="col">Room Rent</th>
                    <th scope="col">Bed Rent</th>
                    <th scope="col">Meals</th>
					<th scope="col">Total Bill</th>
                    <th scope="col">Action</th>
                    <!-- <th>Delete</th> -->
                </tr>
            </thead>

            <tbody>
            <?php
            while ($res = mysqli_fetch_array($paymantresult)) {
                $paymentId = (int)$res['id'];
                $paymentName = htmlspecialchars($res['Name'], ENT_QUOTES, 'UTF-8');
                $paymentRoomType = htmlspecialchars($res['RoomType'], ENT_QUOTES, 'UTF-8');
                $paymentBed = htmlspecialchars($res['Bed'], ENT_QUOTES, 'UTF-8');
                $paymentCin = htmlspecialchars($res['cin'], ENT_QUOTES, 'UTF-8');
                $paymentCout = htmlspecialchars($res['cout'], ENT_QUOTES, 'UTF-8');
                $paymentNoOfDays = htmlspecialchars($res['noofdays'], ENT_QUOTES, 'UTF-8');
                $paymentNoOfRoom = htmlspecialchars($res['NoofRoom'], ENT_QUOTES, 'UTF-8');
                $paymentMeal = htmlspecialchars($res['meal'], ENT_QUOTES, 'UTF-8');
                $paymentRoomTotal = htmlspecialchars($res['roomtotal'], ENT_QUOTES, 'UTF-8');
                $paymentBedTotal = htmlspecialchars($res['bedtotal'], ENT_QUOTES, 'UTF-8');
                $paymentMealTotal = htmlspecialchars($res['mealtotal'], ENT_QUOTES, 'UTF-8');
                $paymentFinalTotal = htmlspecialchars($res['finaltotal'], ENT_QUOTES, 'UTF-8');
            ?>
                <tr>
                    <td><?php echo $paymentId ?></td>
                    <td><?php echo $paymentName ?></td>
                    <td><?php echo $paymentRoomType ?></td>
                    <td><?php echo $paymentBed ?></td>
					<td><?php echo $paymentCin ?></td>
                    <td><?php echo $paymentCout ?></td>
					<td><?php echo $paymentNoOfDays ?></td>
                    <td><?php echo $paymentNoOfRoom ?></td>
                    <td><?php echo $paymentMeal ?></td>
                    <td><?php echo $paymentRoomTotal ?></td>
					<td><?php echo $paymentBedTotal ?></td>
					<td><?php echo $paymentMealTotal ?></td>
					<td><?php echo $paymentFinalTotal ?></td>
                    <td class="action">
                        <a href="invoiceprint.php?id=<?php echo $paymentId ?>"><button class="btn btn-primary"><i class="fa-solid fa-print"></i>Print</button></a>
						<a href="paymantdelete.php?id=<?php echo $paymentId ?>"><button class="btn btn-danger">Delete</button></a>
                    </td>
                </tr>
            <?php
            }
            ?>
            </tbody>
        </table>
    </div>
</body>

<script>
    //search bar logic using js
    const searchFun = () =>{
        let filter = document.getElementById('search_bar').value.toUpperCase();

        let myTable = document.getElementById("table-data");

        let tr = myTable.getElementsByTagName('tr');

        for(var i = 0; i< tr.length;i++){
            let td = tr[i].getElementsByTagName('td')[1];

            if(td){
                let textvalue = td.textContent || td.innerHTML;

                if(textvalue.toUpperCase().indexOf(filter) > -1){
                    tr[i].style.display = "";
                }else{
                    tr[i].style.display = "none";
                }
            }
        }

    }

</script>

</html>
