<?php
// index_handle.php
// This page processes the YsBarershop appointment form
// It validates required fields and displays errors or confirmation

// Initialize error array
    $errors = [];

// Get form data safely
    $fullname   = trim($_POST["fullname"] ?? "");
    $email      = trim($_POST["email"] ?? "");
    $phone      = trim($_POST["phone"] ?? "");
    $service    = trim($_POST["service"] ?? "");
    $barber     = trim($_POST["barber"] ?? "");
    $appt_time  = trim($_POST["appt_time"] ?? "");
    $returning  = $_POST["returning"] ?? "";
    $extras     = $_POST["extras"] ?? [];
    $comments   = trim($_POST["comments"] ?? "");


// Validation Section

    if (empty($fullname)) {
    $errors[] = "Full Name is required.";
    }

    if (empty($email)) {
    $errors[] = "Email is required.";
    }

    if (empty($phone)) {
    $errors[] = "Phone Number is required.";
    }

    if (empty($service)) {
    $errors[] = "Please select a service.";
    }

    if (empty($barber)) {
        $errors[] = "Preferred barber is required.";
    }
    
    if (empty($appt_time)) {
        $errors[] = "Appointment date/time is required.";
    }

    if (empty($returning)) {
    $errors[] = "Please select whether you are a returning client.";
    }

    if (empty($comments)) {
    $errors[] = "Comments field is required.";
    }

// At least one checkbox selected
    if (empty($extras)) {
    $errors[] = "Please select at least one extra service.";
    }
?>

<!DOCTYPE html>
<html>
<head>
    <title>Booking Status</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #dbeafe;
            padding: 20px;
        }

        .container {
            width: 600px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
        }

        .error {
            color: red;
        }

        .confirm {
            color: green;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Booking Status</h2>

<?php if (!empty($errors)): ?>

    <!-- Display All Errors At Once -->
    <div class="error">
        <h3>Please correct the following:</h3>
        <ul>
            <?php
            foreach ($errors as $e) {
                echo "<li>$e</li>";
            }
            ?>
        </ul>
    </div>

<?php else: ?>

    <!-- Confirmation Message -->
    <div class="confirm">
        <h3>Appointment Confirmed!</h3>

        <p><strong>Name:</strong> <?php echo htmlspecialchars($fullname); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
        <p><strong>Phone:</strong> <?php echo htmlspecialchars($phone); ?></p>
        <p><strong>Service:</strong> <?php echo htmlspecialchars($service); ?></p>
        <p><strong>Preferred Barber:</strong> <?php echo htmlspecialchars($barber); ?></p>
        <p><strong>Preferred Time:</strong> <?php echo htmlspecialchars($appt_time); ?></p>
        <p><strong>Returning Client:</strong> <?php echo htmlspecialchars($returning); ?></p>

        <p><strong>Extras Selected:</strong></p>
        <ul>
            <?php
            foreach ($extras as $extra) {
                echo "<li>" . htmlspecialchars($extra) . "</li>";
            }
            ?>
        </ul>

        <p><strong>Comments:</strong> <?php echo htmlspecialchars($comments); ?></p>

        <p>Thank you for choosing YsBarerShop in Milwaukee. We look forward to seeing you!</p>
    </div>

<?php endif; ?>

</div>

</body>
</html>