<?php

$heading = get_sub_field('heading');
$description = get_sub_field('description');
$image = get_sub_field('image');
$cta_button = get_sub_field('cta_button') ? get_sub_field('cta_button') : '';
$alignment = get_sub_field('alignment');

?>

<section class="component--content-image-block">
    <div class="container pt-5 pb-2 py-lg-5">
        <div class="row d-flex <?php echo esc_attr($alignment); ?> gap-3 justify-content-center">
            <div class="col-12 col-lg-5">
                <h2 class="text-primary"><?php echo $heading; ?></h2>
                <?php echo $description; ?>
                <?php if ($cta_button) : ?>
                    <a href="<?php echo esc_url($cta_button['url']); ?>" class="btn btn-secondary mt-3"><?php echo $cta_button['title']; ?></a>
                <?php endif; ?>
            </div>
            <div class="col-12 col-lg-5">
                <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" class="img-fluid" />
            </div>
        </div>
    </div>
</section>