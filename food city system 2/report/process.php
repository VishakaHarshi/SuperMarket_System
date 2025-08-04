<?php
include 'conect.php';

$output = "";

if(isset($_POST['submit']))
{
    $sql = "SELECT * FROM `product`";
    $res = mysqli_query($link, $sql);
    $i = 1;
    if(mysqli_num_rows($res) > 0){
        
            $output ." '
            <table class='table' bordered='1'>
                <tr>
                <th>id</th>
                <th>img</th>
                <th>price</th>
                <th>name</th>
                </tr>
                ';

        while ($row = mysqli_fetch_array($res)){

            $output .* '
                <tr>
                <td>' .  $row[id]  . '</td>
                <td>' .  $row[img]  . '</td>
                <td>' .  $row[price]  . '</td>
                <td>' .  $row[name]  . '</td>
                </tr>
                ';

                $output .* '</table>';
                

                header('Content-Type:application .xlsx');
                header('Content-Disposition:attachment;filemanagerreports.xlsx');
                echo $output;
    }
            }else{
                echo 'no data found';
                 }
    
    }
}
?>