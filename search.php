<?php
$conn = new mysqli("localhost","root","","lostbag_db");
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

$search_results = [];
if(isset($_POST['search'])){
    $bag_name = $_POST['bag_name'];
    $color = $_POST['color'];
    $brand = $_POST['brand'];
    $last_seen = $_POST['last_seen'];

    $sql = "SELECT * FROM reported_bags WHERE submitter_type='Finder' AND status='active'";
    if($bag_name != "") $sql .= " AND bag_name LIKE '%$bag_name%'";
    if($color != "") $sql .= " AND color LIKE '%$color%'";
    if($brand != "") $sql .= " AND brand LIKE '%$brand%'";
    if($last_seen != "") $sql .= " AND last_seen LIKE '%$last_seen%'";

    $result = $conn->query($sql);
    if($result->num_rows>0){
        while($row = $result->fetch_assoc()){
            $search_results[] = $row;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Bags</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .bag-card { display:flex; flex-direction:column; background:#fff; padding:15px; margin-bottom:15px; border-radius:12px; box-shadow:0 4px 10px rgba(0,0,0,0.1); }
        .bag-card img { width:100%; max-height:200px; object-fit:cover; border-radius:8px; margin-bottom:10px; }
        .bag-info { display:flex; flex-direction:column; }
        .bag-info span, .bag-info p { margin:4px 0; }
        .badge { font-size:14px; padding:6px 12px; border-radius:12px; font-weight:bold; }
        .owner-badge { background-color:#4CAF50; }
        .finder-badge { background-color:#2196F3; }
        .btn { margin-top:8px; }
    </style>
</head>
<body>
<div class="container center-page">
    <h2>Search Lost/Found Bags</h2>

    <form method="POST" action="">
        <input type="text" name="bag_name" placeholder="Bag Name (optional)">
        <input type="text" name="color" placeholder="Bag Color">
        <input type="text" name="brand" placeholder="Bag Brand">
        <input type="text" name="last_seen" placeholder="Last Seen Location">
        <button type="submit" name="search" class="btn">Search</button>
    </form>

    <?php
    if(isset($_POST['search'])){
        if(count($search_results)>0){
            foreach($search_results as $row){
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
                echo "<form method='POST' action='confirm_bag.php'>
                        <input type='hidden' name='finder_id' value='".$row['id']."'>
                        <input type='hidden' name='owner_id' value='OWNER_ID'>
                        <button type='submit' class='btn'>Mark as Received</button>
                      </form>";
                echo "</div></div>";
            }
        } else {
            echo "<p>No matching bags found.</p>";
        }
    }
    $conn->close();
    ?>

    <br><a href="index.html" class="btn">Back to Home</a>
</div>
</body>
</html>