<?php 

include "db.php";
$sql = "SELECT * FROM messages ORDER BY date_envoi DESC";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
        body{
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }
        table{
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        th, td{
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }
        th{
            background: #6e8efb;
            color: white;
        }
        tr:hover{
            background: #f1f1f1;
        }
    </style>
</head>
<body>
    <h2>Messages reçus</h2>

    <table>
        <tr>
            <th>Nom</th>
            <th>Email</th>
            <th>Message</th>
            <th>Date</th>
        </tr>

        <?php 
        if($result->num_rows>0){
            while($row = $result->fetch_assoc()){
                echo "<tr>
                        <td>{$row['nom']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['message']}</td>
                        <td>{$row['date_envoi']}</td>
                    </tr>";
            }
        }else{
            echo "<tr><td colaspan='4'>Aucun message</td></tr>";
        }
        ?>
    </table>
</body>
</html>