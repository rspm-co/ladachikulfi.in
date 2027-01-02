<?php
$page = 'news';
$title = 'News';
$description = 'See the Ladachi Kulfi flavour collection, award photos and franchise information.';
require __DIR__.'/includes/site-head.php';
?>
<section class="wrap mast"><div class="label">News</div><h1>What’s <em>scooping?</em></h1></section>
<?php require __DIR__.'/includes/wave.php'; ?>
<section class="wrap block updates">
<?php foreach ([
    ['On the menu','Ten kulfis to explore','From pink guava to rose preserve, see all ten wrappers and pick a flavour for your next visit.','main-images/gulkand.webp','product.php','Browse the collection'],
    ['In pictures','Ladachi at Maha Brands','See our team on stage and browse the photographs from our awards archive.','award/award-1.jpg','award.php','Open the gallery'],
    ['From Pune','How the first six flavours came together','Four years of experiments led to a cycle rickshaw at Garware Central Mall in April 2018.','product/kulfi/kulfi-4.jpg','about.php','Read the story']
] as [$category,$headline,$copy,$image,$url,$action]): ?>
    <article><img src="images/<?= $image ?>" alt=""><div><div class="label"><?= $category ?></div>
    <h2><?= $headline ?></h2><p><?= $copy ?></p><a class="text" href="<?= $url ?>"><?= $action ?> ↗</a></div></article>
<?php endforeach ?>
</section>
<?php require __DIR__.'/includes/site-foot.php'; ?>
