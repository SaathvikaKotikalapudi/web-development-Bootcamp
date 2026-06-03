<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Feedback Portal</title>
</head>
<body style="font-family: Arial, sans-serif; margin: 0; padding: 0;">

    <?php include('header.php'); ?>

    <main style="padding: 20px; max-width: 500px; margin: 0 auto;">
        <h3>Send us your Feedback</h3>
        
        <form action="feedback.php" method="POST" style="background: #f9f9f9; padding: 20px; border-radius: 8px; border: 1px solid #ddd;">
            <label>Your Name:</label><br>
            <input type="text" name="visitor_name" style="width:100%; padding:8px; margin: 8px 0;" required><br>

            <label>Your Email:</label><br>
            <input type="email" name="visitor_email" style="width:100%; padding:8px; margin: 8px 0;" required><br>

            <label>Message:</label><br>
            <textarea name="visitor_message" rows="4" style="width:100%; padding:8px; margin: 8px 0;" required></textarea><br>

            <button type="submit" style="background: #333; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer;">
                Submit to Server
            </button>
        </form>

        <div style="margin-top: 20px; padding: 15px; border-left: 4px solid #0088cc; background: #eef7fc;">
            <h4>Server Response Terminal:</h4>
            <?php
// 1. Include the database connection credentials
include('db_connect.php');

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Escape special characters to secure inputs
    $name = mysqli_real_escape_string($conn, $_POST['visitor_name']);
    $email = mysqli_real_escape_string($conn, $_POST['visitor_email']);
    $message = mysqli_real_escape_string($conn, $_POST['visitor_message']);

    // 2. Build the SQL INSERT command string
    $sql_insert = "INSERT INTO feedback_messages (visitor_name, visitor_email, message_text) 
                   VALUES ('$name', '$email', '$message')";

    // Execute the entry addition query
    if (mysqli_query($conn, $sql_insert)) {
        echo "<p style='color: green; font-weight: bold;'>✔️ Message saved directly to database!</p>";
    } else {
        echo "<p style='color: red;'>Error updating database: " . mysqli_error($conn) . "</p>";
    }
}

// 3. Display Existing Messages From Database
echo "<h5>Recent Visitor Reviews:</h5>";

$sql_select = "SELECT visitor_name, message_text FROM feedback_messages ORDER BY id DESC";
$result = mysqli_query($conn, $sql_select);

if (mysqli_num_rows($result) > 0) {
    // Loop out records as individual micro cards
    while($row = mysqli_fetch_assoc($result)) {
        echo "<div style='background: white; padding: 10px; margin-bottom: 8px; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);'>";
        echo "<strong>" . htmlspecialchars($row['visitor_name']) . "</strong> says:<br>";
        echo "<span style='color: #555;'>" . htmlspecialchars($row['message_text']) . "</span>";
        echo "</div>";
    }
} else {
    echo "<p style='color: #999;'>No feedback logs found yet.</p>";
}
?>
        </div>
    </main>

    <?php require('footer.php'); ?>

</body>
</html>