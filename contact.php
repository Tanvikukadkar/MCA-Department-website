<?php
require_once 'includes/config.php';
$page_title = 'Contact Us';
$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email   = mysqli_real_escape_string($conn, trim($_POST['email']));
    $phone   = mysqli_real_escape_string($conn, trim($_POST['phone'] ?? ''));
    $message = mysqli_real_escape_string($conn, trim($_POST['message']));
    if ($name && $email && $message) {
        if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } else {
            mysqli_query($conn, "INSERT INTO enquiries (name,email,phone,message) VALUES ('$name','$email','$phone','$message')");
            $success = 'Thank you, <strong>' . htmlspecialchars($_POST['name']) . '</strong>! Your message has been received. We will get back to you shortly.';
        }
    } else {
        $error = 'Please fill in all required fields (Name, Email, Message).';
    }
}

require_once 'includes/header.php';
?>

<div class="page-banner">
    <div class="container">
        <h2><i class="fas fa-envelope"></i> Contact Us</h2>
        <p>We'd love to hear from you. Reach out with any questions.</p>
        <div class="breadcrumb"><a href="index.php">Home</a> <span>&rsaquo;</span> Contact</div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="contact-grid">
            <!-- Info -->
            <div class="contact-info-box">
                <h3><i class="fas fa-map-marker-alt" style="color:var(--accent-light);margin-right:8px;"></i>Get in Touch</h3>
                <div class="contact-item">
                    <i class="fas fa-building"></i>
                    <div>
                        <h5>Address</h5>
                        <p>Department of MCA<br>Vidya Bharati Mahavidyalaya<br>Camp, Amravati - 444602<br>Maharashtra, India</p>
                    </div>
                </div>
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <div>
                        <h5>Phone</h5>
                        <p>+91-721-XXXXXXX</p>
                    </div>
                </div>
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <h5>Email</h5>
                        <p>mca@vbmamravati.edu.in</p>
                    </div>
                </div>
                <div class="contact-item">
                    <i class="fas fa-clock"></i>
                    <div>
                        <h5>Office Hours</h5>
                        <p>Monday – Saturday<br>9:00 AM – 5:00 PM</p>
                    </div>
                </div>
                <div class="contact-item">
                    <i class="fas fa-university"></i>
                    <div>
                        <h5>Affiliation</h5>
                        <p>Sant Gadge Baba Amravati University</p>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <div class="form-card">
                <h3><i class="fas fa-paper-plane" style="color:var(--accent);margin-right:8px;"></i>Send a Message</h3>
                <?php if ($success): ?>
                    <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <form method="POST" action="contact.php">
                    <div class="form-group">
                        <label>Full Name *</label>
                        <input type="text" name="name" placeholder="Your full name" required value="<?php echo isset($_POST['name']) && $error ? htmlspecialchars($_POST['name']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Email Address *</label>
                        <input type="email" name="email" placeholder="your@email.com" required value="<?php echo isset($_POST['email']) && $error ? htmlspecialchars($_POST['email']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Phone Number (Optional)</label>
                        <input type="text" name="phone" placeholder="+91 XXXXXXXXXX">
                    </div>
                    <div class="form-group">
                        <label>Message *</label>
                        <textarea name="message" placeholder="Write your message, question, or enquiry here..." required><?php echo isset($_POST['message']) && $error ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;font-size:15px;padding:14px;">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
