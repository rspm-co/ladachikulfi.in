<?php
$page = 'contact';
$title = 'Contact';
$description = 'Contact Ladachi Kulfi in Katraj, Pune by phone, email or enquiry form.';
require __DIR__.'/includes/site-head.php';
?>
<section class="wrap feature reach">
    <div><div class="label">Contact us</div><h1>Get in <em>touch.</em></h1>
    <p>Have a question about a flavour, a shop or a recent visit? Send us a message or call our team.</p>
    <a class="number" href="tel:18002103696">1800 210 3696</a>
    <a class="text" href="mailto:info@papalgroup.com">info@papalgroup.com</a></div>
    <form class="paper" method="post" action="js/sendenquiry.php">
        <h2>Send a message</h2>
        <div class="names"><label>First name<input name="first_name" autocomplete="given-name" maxlength="100" required></label>
        <label>Last name<input name="last_name" autocomplete="family-name" maxlength="100" required></label></div>
        <label>Email<input name="email" type="email" autocomplete="email" maxlength="255" required></label>
        <label>Subject<input name="Subject" maxlength="255" required></label>
        <label>Message<textarea name="message" rows="4" maxlength="5000" required></textarea></label>
        <button class="pill">Send message →</button>
    </form>
</section>
<?php require __DIR__.'/includes/wave.php'; ?>
<section class="wrap block"><div class="label">Registered office</div><h2>Katraj, Pune</h2>
<p>R S Papal Marketing Pvt. Ltd.<br>101, Lake Breeze, S. No. 50/3, Varkhade Nagar, Katraj, Pune 411046</p>
<a class="text" href="https://www.google.com/maps/search/?api=1&amp;query=101+Lake+Breeze+Varkhade+Nagar+Katraj+Pune+411046">Open in Google Maps ↗</a></section>
<?php require __DIR__.'/includes/site-foot.php'; ?>
