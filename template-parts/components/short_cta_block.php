<?php

$background_image = get_sub_field('background_image') ? 'background-image: url(' . get_sub_field('background_image') . ');' : '';
$cta_button = get_sub_field('cta_button') ? get_sub_field('cta_button') : '';

?>

<section class="component--short-cta-block">
    <div class="bg-image py-30" style="<?php echo $background_image; ?>">
        <?php if ($cta_button) : ?>
            <div class="cta-container d-flex justify-content-center align-items-center">
                <a href="<?php echo esc_url($cta_button['url']); ?>" class="btn btn-secondary d-block"><?php echo $cta_button['title']; ?></a>
            </div>
        <?php endif; ?>
    </div>
</section>