<?php
require_once 'includes/config.php';
$page_title = 'Home';

// Fetch latest 4 notices
$notices = mysqli_query($conn, "SELECT * FROM notices ORDER BY created_at DESC LIMIT 4");

// Fetch upcoming events
$events = mysqli_query($conn, "SELECT * FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC LIMIT 4");

require_once 'includes/header.php';
?>

<!-- HERO -->
<section class="hero">
    <div class="container">
        <div class="hero-inner">
            <div class="hero-text">
                <h1>Department of <span>Master of Computer Applications</span></h1>
                <p>Vidya Bharati Mahavidyalaya, Amravati is committed to providing quality education in computer science and information technology, preparing students for a dynamic and technology-driven world.</p>
                <div class="hero-buttons">
                    <button class="btn btn-primary" onclick="openEnquiry()">
                        <i class="fas fa-paper-plane"></i> Send Enquiry
                    </button>
                    <a href="faculty.php" class="btn btn-outline">
                        <i class="fas fa-users"></i> Meet Our Faculty
                    </a>
                </div>
            </div>
            <div class="hero-stats">
                <h3><i class="fas fa-chart-bar"></i>&nbsp; Department at a Glance</h3>
                <div class="stat-item">
                    <div class="stat-icon"><i class="fas fa-user-graduate"></i></div>
                    <div><div class="stat-num">200+</div><div class="stat-label">Students Enrolled</div></div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                    <div><div class="stat-num">6</div><div class="stat-label">Expert Faculty Members</div></div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon"><i class="fas fa-briefcase"></i></div>
                    <div><div class="stat-num">90%+</div><div class="stat-label">Placement Record</div></div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon"><i class="fas fa-calendar-alt"></i></div>
                    <div><div class="stat-num">15+</div><div class="stat-label">Years of Excellence</div></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ABOUT -->
<section class="section section-alt">
    <div class="container">
        <h2 class="section-title">About <span>MCA Department</span></h2>
        <div class="title-divider"></div>
        <div class="about-grid">
            <div class="about-text">
                <p>The Department of Master of Computer Applications at Vidya Bharati Mahavidyalaya, Amravati offers a rigorous 2-year postgraduate program designed to equip students with advanced knowledge in computer science, software development, and information technology management.</p>
                <p>The department is affiliated to Sant Gadge Baba Amravati University and approved by AICTE. Our curriculum is regularly updated to align with industry standards, incorporating emerging technologies like Cloud Computing, Machine Learning, Data Science, and Full-Stack Web Development.</p>
                <p>The department boasts state-of-the-art computer labs with high-speed internet, a dedicated faculty passionate about teaching, and strong industry connections for internships and placements.</p>
                <div class="about-highlights">
                    <div class="highlight-item">
                        <i class="fas fa-university"></i>
                        <h4>AICTE</h4>
                        <p>Approved Program</p>
                    </div>
                    <div class="highlight-item">
                        <i class="fas fa-laptop-code"></i>
                        <h4>3 Labs</h4>
                        <p>Modern Computer Labs</p>
                    </div>
                    <div class="highlight-item">
                        <i class="fas fa-trophy"></i>
                        <h4>15+</h4>
                        <p>Years of Excellence</p>
                    </div>
                    <div class="highlight-item">
                        <i class="fas fa-handshake"></i>
                        <h4>50+</h4>
                        <p>Industry Partners</p>
                    </div>
                </div>
            </div>
            <div class="about-image-card">
                <h4 style="font-family:var(--font-heading);font-size:18px;color:var(--primary);margin-bottom:16px;"><i class="fas fa-star" style="color:var(--accent);margin-right:8px;"></i> Program Highlights</h4>
                <ul>
                    <li><i class="fas fa-check-circle"></i> 2-Year Full-Time MCA Program</li>
                    <li><i class="fas fa-check-circle"></i> Affiliated to Sant Gadge Baba Amravati University</li>
                    <li><i class="fas fa-check-circle"></i> Mandatory 6-Month Industry Internship</li>
                    <li><i class="fas fa-check-circle"></i> Modern Programming Languages: Java, Python, PHP, C#</li>
                    <li><i class="fas fa-check-circle"></i> Database Management: MySQL, Oracle, MongoDB</li>
                    <li><i class="fas fa-check-circle"></i> Web Technologies: HTML, CSS, JS, React, Node.js</li>
                    <li><i class="fas fa-check-circle"></i> Electives: AI/ML, Cloud Computing, Cybersecurity</li>
                    <li><i class="fas fa-check-circle"></i> Annual Technical Festival &amp; Cultural Events</li>
                    <li><i class="fas fa-check-circle"></i> Active Placement Cell &amp; Career Guidance</li>
                    <li><i class="fas fa-check-circle"></i> Scholarships for Eligible Students</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- NOTICES & EVENTS -->
<section class="section">
    <div class="container">
        <div class="two-col">
            <!-- Notices -->
            <div>
                <h2 class="section-title"><span>Latest</span> Notices</h2>
                <div class="title-divider"></div>
                <div class="notice-list">
                    <?php if (mysqli_num_rows($notices) > 0): ?>
                        <?php while ($n = mysqli_fetch_assoc($notices)): ?>
                        <div class="notice-card <?php echo $n['is_important'] ? 'important' : ''; ?>">
                            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:10px;flex-wrap:wrap;margin-bottom:6px;">
                                <h4><?php echo htmlspecialchars($n['title']); ?></h4>
                                <?php if ($n['is_important']): ?>
                                    <span class="badge badge-important">Important</span>
                                <?php else: ?>
                                    <span class="badge badge-new">New</span>
                                <?php endif; ?>
                            </div>
                            <p><?php echo htmlspecialchars(substr($n['description'], 0, 100)) . '...'; ?></p>
                            <div class="notice-meta">
                                <i class="fas fa-calendar-alt"></i>
                                <?php echo date('d M Y', strtotime($n['created_at'])); ?>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p style="color:var(--text-light);font-size:14px;">No notices available at the moment.</p>
                    <?php endif; ?>
                </div>
                <a href="notices.php" class="view-all-link"><i class="fas fa-arrow-right"></i> View All Notices</a>
            </div>

            <!-- Events -->
            <div>
                <h2 class="section-title"><span>Upcoming</span> Events</h2>
                <div class="title-divider"></div>
                <div style="display:flex;flex-direction:column;gap:14px;">
                    <?php if (mysqli_num_rows($events) > 0): ?>
                        <?php while ($e = mysqli_fetch_assoc($events)): ?>
                        <div class="event-card" style="display:flex;gap:16px;align-items:flex-start;">
                            <div class="event-date-badge" style="flex-shrink:0;">
                                <span class="day"><?php echo date('d', strtotime($e['event_date'])); ?></span>
                                <span class="mon"><?php echo date('M', strtotime($e['event_date'])); ?></span>
                            </div>
                            <div>
                                <h4><?php echo htmlspecialchars($e['title']); ?></h4>
                                <p><?php echo htmlspecialchars(substr($e['description'], 0, 80)) . '...'; ?></p>
                                <div class="event-meta">
                                    <?php if ($e['event_time']): ?>
                                        <i class="fas fa-clock"></i><?php echo $e['event_time']; ?>&nbsp;&nbsp;
                                    <?php endif; ?>
                                    <?php if ($e['venue']): ?>
                                        <i class="fas fa-map-pin"></i><?php echo htmlspecialchars($e['venue']); ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p style="color:var(--text-light);font-size:14px;">No upcoming events at the moment.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ENQUIRY MODAL -->
<div class="modal-overlay" id="enquiryModal">
    <div class="modal-box">
        <button class="modal-close" onclick="closeEnquiry()">&times;</button>
        <h3><i class="fas fa-paper-plane" style="color:var(--accent);margin-right:8px;"></i>Quick Enquiry</h3>
        <p class="modal-sub">Fill in the form below and we'll get back to you shortly.</p>
        <?php
        $modal_msg = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['modal_enquiry'])) {
            $name = mysqli_real_escape_string($conn, trim($_POST['name']));
            $email = mysqli_real_escape_string($conn, trim($_POST['email']));
            $phone = mysqli_real_escape_string($conn, trim($_POST['phone'] ?? ''));
            $message = mysqli_real_escape_string($conn, trim($_POST['message']));
            if ($name && $email && $message) {
                mysqli_query($conn, "INSERT INTO enquiries (name,email,phone,message) VALUES ('$name','$email','$phone','$message')");
                $modal_msg = '<div class="alert alert-success"><i class="fas fa-check-circle"></i> Thank you! Your enquiry has been submitted.</div>';
            } else {
                $modal_msg = '<div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> Please fill all required fields.</div>';
            }
        }
        echo $modal_msg;
        ?>
        <form method="POST" action="index.php#enquiryModal">
            <input type="hidden" name="modal_enquiry" value="1">
            <div class="form-group">
                <label>Full Name *</label>
                <input type="text" name="name" placeholder="Your full name" required>
            </div>
            <div class="form-group">
                <label>Email Address *</label>
                <input type="email" name="email" placeholder="your@email.com" required>
            </div>
            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone" placeholder="+91 XXXXXXXXXX">
            </div>
            <div class="form-group">
                <label>Message *</label>
                <textarea name="message" placeholder="Your enquiry..." required></textarea>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">
                <i class="fas fa-paper-plane"></i> Submit Enquiry
            </button>
        </form>
    </div>
</div>

<?php if (!empty($modal_msg)) { echo "<script>document.getElementById('enquiryModal').style.display='flex';</script>"; } ?>

<?php require_once 'includes/footer.php'; ?>
