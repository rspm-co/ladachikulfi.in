<?php
$page = 'franchise';
$title = 'Open a franchise';
$description = 'Download the Ladachi Kulfi franchise manual and enquire about opening a shop in your city.';
require __DIR__.'/includes/site-head.php';
?>
<section class="wrap feature reach">
    <div><div class="label">Franchise opportunities</div><h1>Bring Ladachi<br>to <em>your city.</em></h1>
    <p>Which neighbourhood do you have in mind? Tell us about your plans and our team will get in touch.</p>
    <a class="text" href="ladachi-kulfi-franchise-manual.pdf">Read the franchise manual (PDF) ↗</a>
    <img class="small-product" src="images/main-images/mango.webp" alt="Mango kulfi with fresh mango"></div>
    <div class="paper"><h2>Franchise enquiry</h2><?php require __DIR__.'/includes/franchise-form.php'; ?></div>
</section>
<?php require __DIR__.'/includes/wave.php'; ?>
<section class="wrap block"><div class="label">Before you apply</div><h2>Common questions</h2>
<details><summary>What should I include in my message?</summary><p>Share your preferred city, locality and any details about a potential shop. You can also include questions for the team.</p></details>
<details><summary>How can I discuss costs and space?</summary><p>Read the <a class="text" href="ladachi-kulfi-franchise-manual.pdf">franchise manual</a> or call <a class="text" href="tel:18002103696">1800 210 3696</a> to discuss your location.</p></details>
<details><summary>What happens after I submit?</summary><p>Once you see the confirmation page, our team has your enquiry and can contact you using the details you provided.</p></details></section>
<?php require __DIR__.'/includes/site-foot.php'; ?>
