<?php
include('db.php');

if (isset($_GET['id'])) {
    $userId = $_GET['id'];

    // Fetch user current subscription status
    $sql = "SELECT subscription FROM users WHERE id = $userId";
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);

    // Check if the user is not already Premium
    if ($user['subscription'] == 1) {
        echo "User is already on a Premium subscription.";
    } else {
        // Change subscription to Premium (1)
        $subscriptionStatus = 1;

        // Set the subscription expiry date to exactly one month from today
        $date = new DateTime(); // Get the current date
        $date->modify('+1 month'); // Add one month
        $subscriptionExpiryDate = $date->format('Y-m-d'); // Format as YYYY-MM-DD

        // Update the user's subscription status and expiry date
        $sql = "UPDATE users 
                SET subscription = $subscriptionStatus, 
                    subscription_expires_at = '$subscriptionExpiryDate' 
                WHERE id = $userId";

        if (mysqli_query($conn, $sql)) {
            echo "User upgraded to Premium. Subscription expires on: " . $subscriptionExpiryDate;
            header('Location: manage_users.php');
        } else {
            echo "Error changing subscription: " . mysqli_error($conn);
        }
    }
}
?>
