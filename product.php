<?php
$page = 'product';
$title = 'Our menu';
$description = 'Browse all ten kulfi flavours, mastanis, scoops and special dishes from Ladachi Kulfi.';
require __DIR__.'/includes/site-head.php';
?>
<section class="wrap mast"><div class="label">Our menu</div>
<h1>Pick your <em>favourite.</em></h1>
<div class="filters" aria-label="Filter by category">
<?php foreach (['all'=>'All','kulfi'=>'Kulfi','mastani'=>'Mastani','scoops'=>'Scoops','special'=>'Special dishes'] as $key=>$name): ?>
    <button data-filter="<?= $key ?>" aria-pressed="<?= $key==='all'?'true':'false' ?>"><?= $name ?></button>
<?php endforeach ?>
</div></section>
<?php require __DIR__.'/includes/wave.php'; ?>
<div class="wrap catalogue">
<section data-category="kulfi"><div class="label">Kulfi sticks</div>
<div class="grid">
<?php foreach (require __DIR__.'/includes/flavours.php' as $slug=>$name): ?>
    <a class="tile packaged" href="images/main-images/<?= $slug ?>.webp">
        <img loading="lazy" src="images/main-images/<?= $slug ?>.webp" alt="<?= $name ?> Kulfi">
        <strong><?= $name ?> <span>⤢</span></strong>
    </a>
<?php endforeach ?>
</div></section>
<?php foreach ([
    ['kulfi','Kulfi gallery','kulfi/kulfi',6],
    ['mastani','Mastani','mastani/mastani',15],
    ['scoops','Scoops','scoop-ice-cream/scoop',2],
    ['special','Special dishes','ice-cream/Special-Dish',2]
] as [$category,$heading,$folder,$count]): ?>
    <section data-category="<?= $category ?>"><h2><?= $heading ?></h2><div class="grid">
    <?php for ($i=1;$i<=$count;$i++): $src="images/product/$folder-$i.jpg"; ?>
        <a class="tile" href="<?= $src ?>"><img loading="lazy" src="<?= $src ?>" alt="<?= $heading ?> photo <?= $i ?>"></a>
    <?php endfor ?>
    </div></section>
<?php endforeach ?>
</div>
<?php require __DIR__.'/includes/site-foot.php'; ?>
