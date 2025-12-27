<?php

$heading = get_sub_field('heading');
$description = get_sub_field('description');
$image = get_sub_field('image');
$cta_button = get_sub_field('cta_button');
$alignment = get_sub_field('alignment');

?>

<section class="component--content-image-block bg-gray-100">
    <div class="container py-5">
        <h2 class="text-primary text-center pb-4"><?php echo $heading; ?></h2>
        <div class="row <?php echo esc_attr($alignment !== 'none' ? $alignment : ''); ?> gap-3 justify-content-center align-items-center">
            <div class="col-12 col-md-5">
                <?php echo $description; ?>
                <?php if ($cta_button) : ?>
                    <a href="<?php echo esc_url($cta_button['url']); ?>" class="btn btn-secondary mt-3"><?php echo $cta_button['title']; ?></a>
                <?php endif; ?>
            </div>
            <div class="col-12 col-md-5">
                <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" class="img-fluid" />
            </div>
        </div>
    </div>
</section>