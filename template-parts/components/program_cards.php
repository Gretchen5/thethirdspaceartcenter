<?php

$heading = get_sub_field('heading');
$subheading = get_sub_field('subheading');

?>

<section class="component--program-cards bg-lt-yellow py-5">
    <div class="container">
        <h2 class="text-center text-primary"><?php echo $heading; ?></h2>
        <p class="text-center"><?php echo $subheading; ?></p>
        <div class="row justify-content-center pt-3 gap-1">
            <?php
            if (have_rows('card_repeater')) :
                while (have_rows('card_repeater')) : the_row();
                    $background_image = get_sub_field('background_image') ? 'background-image: url(' . esc_url(get_sub_field('background_image')) . ');' : '';
                    $heading = get_sub_field('heading');
                    $description = get_sub_field('description');
                    $overlay_selection = get_sub_field('overlay_selection');
            ?>
                    <div class="card program-cards bg-transparent border-0 col-md-3 col-xl-2 col-12">
                        <div class="bg-image d-flex justify-content-center align-items-center position-relative shadow" style="<?php echo $background_image; ?>">
                            <div class="overlay" style="--overlay-opacity: <?php echo esc_attr($overlay_selection); ?>"></div>
                            <?php if ($heading) : ?>
                                <h3 class="h5 text-center text-white position-relative z-2"><?php echo $heading; ?></h3>
                            <?php endif; ?>
                        </div>
                        <div class="card-content pt-2">
                            <?php if ($description) : ?>
                                <p><?php echo $description; ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
            <?php
                endwhile;
            endif;
            ?>
        </div>
    </div>
</section>