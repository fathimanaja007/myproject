
     <?php
$conn = new mysqli("localhost","root","","lostbag_db");
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

$result = $conn->query("SELECT * FROM reported_bags ORDER BY date_reported DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Bags</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Cards for mobile */
        @media screen and (max-width:768px){
            .bag-card {
                display: flex;
                flex-direction: column;
                background: #fff;
                padding: 15px;
                border-radius: 12px;
                margin-bottom: 15px;
                box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            }
            .bag-card img {
                width: 100%;
                max-height: 200px;
                object-fit: cover;
                border-radius: 8px;
                margin-bottom: 10px;
            }
            .bag-info { display: flex; flex-direction: column; }
            .bag-info span, .bag-info p { margin: 4px 0; }
            .badge { font-size: 14px; padding: 6px 12px; }
        }
        .bag-card img { width: 100px; height:auto; border-radius:6px; }
        .badge { padding:4px 10px; border-radius:12px; font-weight:bold; }
        .owner-badge { background-color:#4CAF50; }
        .finder-badge { background-color:#2196F3; }
    </style>
</head>
<body>
<div class="container">
    <h2>All Reported Bags</h2>

    <?php
    if($result->num_rows>0){
        while($row = $result->fetch_assoc()){
            $display_name = $row['submitter_type']=="Owner"?($row['owner_name']!=""?$row['owner_name']:"Unknown"):"Finder";
            $badge_class = ($row['submitter_type']=="Owner")?"owner-badge":"finder-badge";
            $email = ($row['submitter_type']=="Owner" && $row['contact_email']!="")?$row['contact_email']:"-";
            
            echo "<div class='bag-card'>";
            echo ($row['bag_image']!=""? "<img src='".$row['bag_image']."'>":"");
            echo "<div class='bag-info'>";
            echo "<span><strong>Owner/Finder:</strong> $display_name <span class='badge $badge_class'>".$row['submitter_type']."</span></span>";
            echo "<span><strong>Email:</strong> $email</span>";
            echo "<span><strong>Bag Name:</strong> ".$row['bag_name']."</span>";
            echo "<span><strong>Color:</strong> ".$row['color']."</span>";
            echo "<span><strong>Brand:</strong> ".$row['brand']."</span>";
            echo "<span><strong>Location:</strong> ".$row['location']."</span>";
            echo "<span><strong>Last Seen:</strong> ".$row['last_seen']."</span>";
            echo "<span><strong>Date:</strong> ".$row['date_reported']."</span>";
            echo "<span><strong>Description:</strong> ".$row['description']."</span>";
            echo "</div></div>";
        }
    } else {
        echo "<p>No bags reported yet.</p>";
    }

    $conn->close();
    ?>

    <br><a href="index.html" class="btn">Back to Home</a>
</div>
</body>
</html>