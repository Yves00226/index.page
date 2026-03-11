<?php
// index.php
// Barber shop appointment booking form
?>

<!DOCTYPE html>
<html>
<head>
    <title>YsBarberShop Appointment Booking</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #dbeafe;
            padding: 20px;
        }
        .container {
            width: 600px;
            background: white;
            padding: 15px;
            margin: auto;
            border-radius: 8px;
        }
        label {
            font-weight: bold;
        }
        input, textarea, select {
            width: 100%;
            padding: 8px;
            margin: 7px 0 15px 0;
        }
        .submit-btn {
            background: #2c3e50;
            color: white;
            padding: 10px;
            border: none;
            cursor: pointer;
        }
        .submit-btn:hover {
            background: #1a242f;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>YsBarberShop Appointment Booking</h1>
    <p>Welcome! Please complete the form below to reserve your haircut or grooming service.</p>

    <form method="post" action="index_handle.php">

        <label>Full Name:</label>
        <input type="text" name="fullname">

        <label>Email:</label>
        <input type="text" name="email">

        <label>Phone Number:</label>
        <input type="text" name="phone">

        <label>Select Service:</label>
        <select name="service">
            <option value="">-- Choose Service --</option>
            <option value="Haircut">Haircut</option>
            <option value="Beard Trim">Beard Trim</option>
            <option value="Full Grooming">Full Grooming</option>
        </select>

        <label>Preferred Barber:</label>
        <input type="text" name="barber">

        <label>Preferred Day/Time:</label>
        <input type="text" name="appt_time">

        <!-- Radio buttons for confirmation of first visit or returning -->
        <label>Are you a returning client?</label><br>
        <input type="radio" name="returning" value="Yes"> Yes<br>
        <input type="radio" name="returning" value="No"> No

        <!-- Checkboxes for extras -->
        <label>Extras (optional):</label><br>
        <input type="checkbox" name="extras[]" value="Hot Towel"> Hot Towel Treatment<br>
        <input type="checkbox" name="extras[]" value="Scalp Massage"> Scalp Massage<br>
        <input type="checkbox" name="extras[]" value="Product Recommendation"> Product Recommendation

        <label>Additional Comments:</label>
        <textarea name="comments" rows="4"></textarea>

        <input type="submit" value="Book Appointment" class="submit-btn">
    </form>
</div>

</body>
</html>