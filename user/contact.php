<?php

require_once "../config/db.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$message = "";
$message_type = "";

$name = "";
$email = "";
$user_message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $user_message = trim($_POST["message"] ?? "");

    if ($name === "" || $email === "" || $user_message === "") {

        $message = "Please fill in all fields!";
        $message_type = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address!";
        $message_type = "error";

    } else {

        $sql = "INSERT INTO `contact us` (name, email, message)
                VALUES (?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "sss",
                $name,
                $email,
                $user_message
            );

            if (mysqli_stmt_execute($stmt)) {

                $message = "Your message has been sent successfully!";
                $message_type = "success";

                $name = "";
                $email = "";
                $user_message = "";

            } else {

                $message = "Unable to send your message. Please try again.";
                $message_type = "error";

            }

            mysqli_stmt_close($stmt);

        } else {

            $message = "Database error. Please check your contact table.";
            $message_type = "error";

        }
    }
}

include "header.php";

?>

<style>
.contact-section {
    background: #f5f7fb;
    min-height: 85vh;
    padding: 55px 15px;
}

.contact-title {
    text-align: center;
    margin-bottom: 30px;
}

.contact-title h1 {
    font-size: 38px;
    font-weight: 700;
    color: #222;
}

.contact-title p {
    color: #666;
    font-size: 16px;
}

.contact-card {
    max-width: 650px;
    margin: auto;
    background: white;
    padding: 35px;
    border-radius: 15px;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.09);
}

.contact-card label {
    display: block;
    font-weight: 600;
    margin-bottom: 8px;
    color: #333;
}

.contact-card input,
.contact-card textarea {
    width: 100%;
    padding: 12px;
    margin-bottom: 20px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 15px;
    box-sizing: border-box;
}

.contact-card input:focus,
.contact-card textarea:focus {
    outline: none;
    border-color: #198754;
    box-shadow: 0 0 5px rgba(25, 135, 84, 0.2);
}

.send-btn {
    width: 100%;
    padding: 13px;
    border: none;
    border-radius: 8px;
    background: #198754;
    color: white;
    font-size: 17px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

.send-btn:hover {
    background: #146c43;
}

.contact-note {
    text-align: center;
    margin-top: 20px;
    color: #777;
    font-size: 14px;
}

@media (max-width: 576px) {
    .contact-card {
        padding: 22px;
    }

    .contact-title h1 {
        font-size: 30px;
    }
}
</style>

<section class="contact-section">

    <div class="container">

        <div class="contact-title">

            <h1>Contact Us</h1>

            <p>
                Have a question or problem?
                We would love to hear from you!
            </p>

        </div>

        <div class="contact-card">

            <?php if ($message !== "") { ?>

                <div class="alert <?php
                    echo ($message_type === "success")
                        ? "alert-success"
                        : "alert-danger";
                ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>

            <?php } ?>

            <form method="POST" action="">

                <label for="name">Full Name</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Enter your full name"
                    maxlength="100"
                    value="<?php echo htmlspecialchars($name); ?>"
                    required
                >

                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email address"
                    maxlength="150"
                    value="<?php echo htmlspecialchars($email); ?>"
                    required
                >

                <label for="message">Your Message</label>

                <textarea
                    id="message"
                    name="message"
                    rows="5"
                    maxlength="5000"
                    placeholder="Write your message here..."
                    required
                ><?php echo htmlspecialchars($user_message); ?></textarea>

                <button type="submit" class="send-btn">
                    Send Message
                </button>

            </form>

            <div class="contact-note">
                Thank you for contacting Online Food Ordering System!
            </div>

        </div>

    </div>

</section>

<?php include "footer.php"; ?>