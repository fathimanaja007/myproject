<?php
// 1️⃣ Connect to database
$conn = new mysqli("localhost","root","","lostbag_db");
if($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2️⃣ Get POST data from report.html
$submitter_type = $_POST['submitter_type'];
$owner_name = isset($_POST['owner_name']) ? $_POST['owner_name'] : "";
$contact = $_POST['contact'];
$contact_email = isset($_POST['contact_email']) ? $_POST['contact_email'] : "";
$bag_name = $_POST['bag_name'];
$color = $_POST['color'];
$brand = $_POST['brand'];
$location = $_POST['location'];
$last_seen = $_POST['last_seen'];
$date_reported = $_POST['date_reported'];
$description = $_POST['description'];

// 3️⃣ Handle optional image upload
$bag_image_path = "";
if(isset($_FILES['bag_image']) && $_FILES['bag_image']['name'] != ""){
    $target_dir = "uploads/";
    if(!is_dir($target_dir)) mkdir($target_dir,0777,true);
    $target_file = $target_dir . basename($_FILES["bag_image"]["name"]);
    move_uploaded_file($_FILES["bag_image"]["tmp_name"], $target_file);
    $bag_image_path = $target_file;
}

// 4️⃣ Insert new bag into database
$sql = "INSERT INTO reported_bags 
(submitter_type, owner_name, contact, contact_email, bag_name, color, brand, location, last_seen, date_reported, description, bag_image) 
VALUES 
('$submitter_type','$owner_name','$contact','$contact_email','$bag_name','$color','$brand','$location','$last_seen','$date_reported','$description','$bag_image_path')";

if($conn->query($sql) === TRUE){
    echo "<p>Bag reported successfully!</p>";

    // 5️⃣ Check for matches with opposite submitter type
    $match_sql = "SELECT * FROM reported_bags WHERE submitter_type != '$submitter_type' AND status='active'";
    $result = $conn->query($match_sql);
    $match_found = false;

    if($result->num_rows > 0){
        while($row = $result->fetch_assoc()){
            $match_count = 0;
            if(strtolower($row['bag_name']) == strtolower($bag_name)) $match_count++;
            if(strtolower($row['color']) == strtolower($color)) $match_count++;
            if(strtolower($row['brand']) == strtolower($brand)) $match_count++;

            // If 3 fields match, notify Owner
            if($match_count == 3){
                if($row['submitter_type'] == "Owner" && $row['contact_email'] != ""){
                    $to = $row['contact_email'];
                    $subject = "Your lost bag has a potential match!";
                    $message = "A bag matching your lost bag details has been reported. Please check your Lost & Found system.";
                    $headers = "From: no-reply@lostbagtracker.com";
                    mail($to,$subject,$message,$headers);
                }
                $match_found = true;
            }
        }
    }

    if($match_found){
        echo "<p>Matching bag found! Owner notified.</p>";
    } else {
        echo "<p>No matching bags found yet.</p>";
    }

    echo '<a href="index.html" class="btn">Back to Home</a>';

} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>