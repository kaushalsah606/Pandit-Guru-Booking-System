<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Jyotish / Pandit - Jyotish / Pandit Booking System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="booking-container">
        <div class="booking-header">
            <h1>Book Your Jyotish / Pandit</h1>
            <p>Follow the steps below to complete your booking</p>
            
            <!-- Progress Bar -->
            <div class="progress-bar">
                <div class="progress-line"></div>
                <div class="step active">
                    <div class="step-number">1</div>
                    <div class="step-title">Service</div>
                </div>
                <div class="step">
                    <div class="step-number">2</div>
                    <div class="step-title">Pandit</div>
                </div>
                <div class="step">
                    <div class="step-number">3</div>
                    <div class="step-title">Date & Time</div>
                </div>
                <div class="step">
                    <div class="step-number">4</div>
                    <div class="step-title">Details</div>
                </div>
                <div class="step">
                    <div class="step-number">5</div>
                    <div class="step-title">Confirm</div>
                </div>
            </div>
        </div>

        <!-- Step 1: Select Service -->
        <div id="step1" class="booking-form active">
            <h2>Select Service</h2>
            <p>Choose the service you would like to book:</p>
            <div id="servicesContainer" class="selection-grid">
                <!-- Services will be loaded here -->
            </div>
            <div class="form-actions">
                <a href="index.php" class="btn btn-secondary">Back to Home</a>
                <button type="button" class="btn btn-primary btn-next">Next</button>
            </div>
        </div>

        <!-- Step 2: Select Pandit -->
        <div id="step2" class="booking-form">
            <h2>Select Pandit</h2>
            <p>Choose your preferred pandit:</p>
            <div id="panditsContainer" class="selection-grid">
                <!-- Pandits will be loaded here -->
            </div>
            <div class="form-actions">
                <button type="button" class="btn btn-secondary btn-prev">Previous</button>
                <button type="button" class="btn btn-primary btn-next">Next</button>
            </div>
        </div>

        <!-- Step 3: Select Date & Time -->
        <div id="step3" class="booking-form">
            <h2>Select Date & Time</h2>
            <p>Choose your preferred date and time:</p>
            <div class="datetime-container">
                <div class="grid-2">
                    <div class="form-group">
                        <label for="booking_date">📅 Booking Date</label>
                        <input type="date" id="booking_date" name="booking_date" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="booking_time">🕒 Booking Time</label>
                        <input type="time" id="booking_time" name="booking_time" class="form-control" required>
                    </div>
                </div>
            </div>
            <div class="form-actions">
                <button type="button" class="btn btn-secondary btn-prev">Previous</button>
                <button type="button" class="btn btn-primary btn-next">Next</button>
            </div>
        </div>

        <!-- Step 4: Personal Details -->
        <div id="step4" class="booking-form">
            <h2>Personal Details</h2>
            <p>Please provide your contact information:</p>
            <div class="personal-details-container">
                <form id="personalDetailsForm">
                    <div class="form-group">
                        <label for="user_name">Full Name</label>
                        <input type="text" id="user_name" name="user_name" class="form-control" required placeholder="Enter your full name">
                    </div>
                    <div class="form-group">
                        <label for="user_phone">Phone Number</label>
                        <input type="tel" id="user_phone" name="user_phone" class="form-control" required placeholder="Enter your phone number">
                    </div>
                    <div class="form-group">
                        <label for="user_address">Address</label>
                        <textarea id="user_address" name="user_address" class="form-control" rows="3" required placeholder="Enter your complete address"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="notes">Special Notes (Optional)</label>
                        <textarea id="notes" name="notes" class="form-control" rows="2" placeholder="Any special requirements or notes..."></textarea>
                    </div>
                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary btn-prev">Previous</button>
                        <button type="submit" class="btn btn-primary">Confirm Booking</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Step 5: Confirmation -->
        <div id="step5" class="booking-form">
            <div id="bookingConfirmation">
                <!-- Confirmation details will be loaded here -->
            </div>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
    <script>
        // Set minimum date to today
        document.getElementById('booking_date').min = new Date().toISOString().split('T')[0];
    </script>
</body>
</html>
