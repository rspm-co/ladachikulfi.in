<form action="js/franchise-enquiry.php" method="post">
        <label>Your name<input name="name" autocomplete="name" maxlength="150" required></label>
        <label>Email<input type="email" name="email" autocomplete="email" maxlength="255" required></label>
        <label>Mobile number<input type="tel" name="mobile" autocomplete="tel" maxlength="20" required></label>
        <label>City<input name="city" autocomplete="address-level2" maxlength="100" required></label>
        <label>Message<textarea name="message" maxlength="5000" required></textarea></label>
        <button class="pill">Send enquiry <span>→</span></button>
    </form>
