<?php
// Include configuration, functions, and mailer
require_once 'includes/config.php';
require_once 'includes/functions.php';

$error   = '';
$success = '';

// Process feedback form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize all inputs
    $name          = clean_input($_POST['name']);
    $email         = clean_input($_POST['email']);
    $subject       = clean_input($_POST['subject']);
    $message       = clean_input($_POST['message']);
    $rating        = (int) $_POST['rating'];
    $feedback_type = clean_input($_POST['feedback_type']);

    // Server-side validation
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error = "All fields are required!";
    } elseif (!is_valid_email($email)) {
        $error = "Please enter a valid email address!";
    } elseif ($rating < 1 || $rating > 5) {
        $error = "Please select a rating between 1 and 5.";
    } else {
        // Insert feedback into database
        $insert_query = "INSERT INTO feedback (name, email, subject, message, rating, feedback_type)
                         VALUES ('$name', '$email', '$subject', '$message', '$rating', '$feedback_type')";

        if (mysqli_query($conn, $insert_query)) {
            // Send acknowledgement email to the person who submitted feedback
            
            send_feedback_acknowledgement($name, $email, $subject);

            $success = "Thank you, <strong>$name</strong>! Your feedback has been submitted successfully.
                        A confirmation email has been sent to <strong>$email</strong>.";
        } else {
            $error = "Something went wrong. Please try again.";
        }
    }
}

// Fetch approved/read feedback to display publicly (latest 6)
$public_query  = "SELECT * FROM feedback WHERE status != 'Unread' ORDER BY submitted_at DESC LIMIT 6";
$public_result = mysqli_query($conn, $public_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback – Blood Donor System</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Star rating widget */
        .star-rating { display:flex; flex-direction:row-reverse; justify-content:flex-end; gap:4px; }
        .star-rating input { display:none; }
        .star-rating label {
            font-size:2rem; cursor:pointer; color:#ccc;
            transition:color .2s;
        }
        .star-rating input:checked ~ label,
        .star-rating label:hover,
        .star-rating label:hover ~ label { color:#f5a623; }

        /* Public feedback cards */
        .feedback-card {
            background:#fff; border-radius:8px; padding:1.5rem;
            margin-bottom:1rem; border-left:4px solid #667eea;
            box-shadow:0 2px 6px rgba(0,0,0,.08);
        }
        .feedback-card .stars { color:#f5a623; font-size:1.1rem; }
        .feedback-card .meta  { font-size:.85rem; color:#888; margin-top:.5rem; }
        .feedback-card .type-badge {
            display:inline-block; padding:2px 10px; border-radius:12px;
            font-size:.78rem; font-weight:600; margin-left:8px;
            background:#e8ecff; color:#667eea;
        }
    </style>
</head>
<body>

<!-- Navigation Bar -->
  <nav class="navbar">
    <div class="nav-inner">

        <div class="logo">
            <img src="image/logo1.png" alt="RakthaSetu Logo">
        </div>
 <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="search_donors.php">Search Donors</a></li>
            <li><a href="blood_request.php">Request Blood</a></li>
            <li><a href="feedback.php">Feedback</a></li>
            <?php if (is_logged_in()): ?>
                <li><a href="donor_registration.php">Register as Donor</a></li>
                <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php">Login</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>

<div class="container">

    <!-- Feedback Form Card -->
    <div class="card" style="max-width:760px; margin:2rem auto;">
        <h2>📝 Share Your Feedback</h2>
        <p style="color:#555; margin-bottom:1.5rem;">
            Your opinion helps us improve. A confirmation email will be sent to you after submission.
        </p>

        <?php if ($error):   echo "<div class='alert alert-error'>$error</div>";   endif; ?>
        <?php if ($success): echo "<div class='alert alert-success'>$success</div>"; endif; ?>

        <form method="POST" onsubmit="return validateFeedbackForm()">

            <div class="donor-info">
                <div class="form-group">
                    <label for="name">Your Name *</label>
                    <input type="text" id="name" name="name" class="form-control"
                           value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" required>
                </div>
                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" class="form-control"
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                </div>
            </div>

            <div class="donor-info">
                <div class="form-group">
                    <label for="feedback_type">Feedback Type *</label>
                    <select id="feedback_type" name="feedback_type" class="form-control" required>
                        <option value="General"      <?php echo (isset($_POST['feedback_type']) && $_POST['feedback_type']=='General')      ? 'selected':''?>  >General</option>
                        <option value="Suggestion"   <?php echo (isset($_POST['feedback_type']) && $_POST['feedback_type']=='Suggestion')   ? 'selected':''?>  >Suggestion</option>
                        <option value="Complaint"    <?php echo (isset($_POST['feedback_type']) && $_POST['feedback_type']=='Complaint')    ? 'selected':''?>  >Complaint</option>
                        <option value="Appreciation" <?php echo (isset($_POST['feedback_type']) && $_POST['feedback_type']=='Appreciation') ? 'selected':''?>  >Appreciation</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Rating *</label>
                    <!-- Star rating: highest value first so CSS sibling trick works -->
                    <div class="star-rating">
                        <?php for ($s = 5; $s >= 1; $s--): ?>
                            <input type="radio" id="star<?php echo $s; ?>" name="rating" value="<?php echo $s; ?>"
                                <?php echo (isset($_POST['rating']) && $_POST['rating'] == $s) ? 'checked' : ($s == 5 ? 'checked' : ''); ?>>
                            <label for="star<?php echo $s; ?>" title="<?php echo $s; ?> star<?php echo $s > 1 ? 's' : ''; ?>">★</label>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="subject">Subject *</label>
                <input type="text" id="subject" name="subject" class="form-control"
                       value="<?php echo isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : ''; ?>" required>
            </div>

            <div class="form-group">
                <label for="message">Message *</label>
                <textarea id="message" name="message" class="form-control" rows="5"
                          placeholder="Write your feedback here..."><?php
                    echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : '';
                ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Submit Feedback</button>
            <a href="index.php" class="btn btn-success">Cancel</a>
        </form>
    </div>

    <!-- Public Feedback Display -->
    <?php if ($public_result && mysqli_num_rows($public_result) > 0): ?>
    <div class="card">
        <h2>💬 What Others Are Saying</h2>
        <?php while ($fb = mysqli_fetch_assoc($public_result)): ?>
            <div class="feedback-card">
                <div class="stars">
                    <?php echo str_repeat('★', $fb['rating']) . str_repeat('☆', 5 - $fb['rating']); ?>
                    <span class="type-badge"><?php echo $fb['feedback_type']; ?></span>
                </div>
                <strong><?php echo htmlspecialchars($fb['subject']); ?></strong>
                <p style="margin:.5rem 0;"><?php echo htmlspecialchars($fb['message']); ?></p>
                <?php if (!empty($fb['admin_reply'])): ?>
                    <div style="background:#f0fff4; border-left:3px solid #28a745;
                                padding:10px 14px; margin-top:.75rem; border-radius:4px;">
                        <strong>Admin Reply:</strong>
                        <p style="margin:.3rem 0;"><?php echo nl2br(htmlspecialchars($fb['admin_reply'])); ?></p>
                    </div>
                <?php endif; ?>
                <div class="meta">
                    By <strong><?php echo htmlspecialchars($fb['name']); ?></strong>
                    &nbsp;·&nbsp; <?php echo format_date($fb['submitted_at']); ?>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
    <?php endif; ?>

</div>

<!-- Footer -->
<div class="footer">
    <p>&copy; 2025 Blood Donor Management System. All rights reserved.</p>
</div>

<script src="js/script.js"></script>
</body>
</html>