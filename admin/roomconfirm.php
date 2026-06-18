<?php

session_start();
include '../config.php';
if (empty($_SESSION['usermail'])) {
    header("Location: ../index.php");
    exit();
}

$id = (int)$_GET['id'];

$sql ="Select * from roombook where id = '$id'";
$re = mysqli_query($conn,$sql);
while($row=mysqli_fetch_array($re))
{
	$Name = $row['Name'];
    $Email = $row['Email'];
    $Country = $row['Country'];
    $Phone = $row['Phone'];
    $RoomType = $row['RoomType'];
    $Bed = $row['Bed'];
    $NoofRoom = $row['NoofRoom'];
    $Meal = $row['Meal'];
    $cin = $row['cin'];
    $cout = $row['cout'];
    $noofday = $row['nodays'];
    $stat = $row['stat'];
}

if (!empty($stat) && $stat == "NotConfirm")
{
    $st = mysqli_real_escape_string($conn, sanitize_limited_text("Confirm", 30));

    $sql = "UPDATE roombook SET stat = '$st' WHERE id = '$id'";
    $result = mysqli_query($conn,$sql);

    if($result){

        $type_of_room = 0;      
        if($RoomType=="Superior Room")
        {
            $type_of_room = 3000;
        }
        else if($RoomType=="Deluxe Room")
        {
            $type_of_room = 2000;
        }
        else if($RoomType=="Guest House")
        {
            $type_of_room = 1500;
        }
        else if($RoomType=="Single Room")
        {
            $type_of_room = 1000;
        }
        
        
        if($Bed=="Single")
        {
            $type_of_bed = $type_of_room * 1/100;
        }
        else if($Bed=="Double")
        {
            $type_of_bed = $type_of_room * 2/100;
        }
        else if($Bed=="Triple")
        {
            $type_of_bed = $type_of_room * 3/100;
        }
        else if($Bed=="Quad")
        {
            $type_of_bed = $type_of_room * 4/100;
        }
            else if($Bed=="None")
        {
            $type_of_bed = $type_of_room * 0/100;
        }

        if($Meal=="Room only")
        {
            $type_of_meal=$type_of_bed * 0;
        }
        else if($Meal=="Breakfast")
        {
            $type_of_meal=$type_of_bed * 2;
        }
        else if($Meal=="Half Board")
        {
            $type_of_meal=$type_of_bed * 3;
        }
        else if($Meal=="Full Board")
        {
            $type_of_meal=$type_of_bed * 4;
        }
                                                            
        $NoofRoom = sanitize_int_value($NoofRoom);
        $noofday = sanitize_int_value($noofday);
        $ttot = sanitize_float_value($type_of_room * $noofday * $NoofRoom);
        $mepr = sanitize_float_value($type_of_meal * $noofday);
        $btot = sanitize_float_value($type_of_bed * $noofday);

        $fintot = sanitize_float_value($ttot + $mepr + $btot);

        $Name = mysqli_real_escape_string($conn, sanitize_limited_text($Name, 30));
        $Email = mysqli_real_escape_string($conn, sanitize_limited_text($Email, 30));
        $RoomType = mysqli_real_escape_string($conn, sanitize_limited_text($RoomType, 30));
        $Bed = mysqli_real_escape_string($conn, sanitize_limited_text($Bed, 30));
        $cin = mysqli_real_escape_string($conn, sanitize_date_value($cin));
        $cout = mysqli_real_escape_string($conn, sanitize_date_value($cout));
        $Meal = mysqli_real_escape_string($conn, sanitize_limited_text($Meal, 30));

        $psql = "INSERT INTO payment(id,Name,Email,RoomType,Bed,NoofRoom,cin,cout,noofdays,roomtotal,bedtotal,meal,mealtotal,finaltotal) VALUES ('$id', '$Name', '$Email', '$RoomType', '$Bed', $NoofRoom, '$cin', '$cout', $noofday, $ttot, $btot, '$Meal', $mepr, $fintot)";

        mysqli_query($conn,$psql);

        header("Location:roombook.php");
    }
}
// else
// {
//     echo "<script>alert('Guest Already Confirmed')</script>";
//     header("Location:roombook.php");
// }


?>
