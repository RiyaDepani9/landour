<?php include("includes/header.php"); ?>

<section class="contact">

    <div class="contact-container">

        <!-- CONTACT FORM -->
        <div class="contact-form">
            <h2>Contact Us</h2>

            <form method="POST">
                <input type="text" name="name" placeholder="Your Name" required>
                <input type="email" name="email" placeholder="Your Email" required>

                <textarea name="message" placeholder="Your Message" required></textarea>

                <button type="submit" class="btn">Send Message</button>
            </form>
        </div>

        <!-- CONTACT INFO -->
        <div class="contact-info">
            <h3>Get in Touch</h3>

            <p>📍 Rajkot, Gujarat, India</p>
            <p>📞 +91 98765 43210</p>
            <p>📧 support@landour.com</p>

            <p>
                We’d love to hear from you! Whether it’s feedback, queries, or custom orders — feel free to reach out.
            </p>
        </div>

    </div>

</section>

<?php include("includes/footer.php"); ?>