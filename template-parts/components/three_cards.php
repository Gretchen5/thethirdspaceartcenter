<?php

$heading = get_sub_field('heading');

?>

<section class="component--three-cards">
    <div class="bg-gray-100 three-card-gray-bg"></div>
    <div class="container">
        <h2 class="text-primary text-center pt-4"><?php echo $heading; ?></h2>
        <div class="row justify-content-center pt-3 gap-2">
            <?php
            if (have_rows('card_repeater')) :
                while (have_rows('card_repeater')) : the_row();
                    $image = get_sub_field('image');
                    $heading = get_sub_field('heading');
                    $description = get_sub_field('description');
            ?>
                    <div class="card col-md-4 col-xl-3 col-12 border-0 bg-transparent">
                        <?php if ($image) : ?>
                            <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" class="mb-3" />
                        <?php endif; ?>
                        <?php if ($heading) : ?>
                            <h3 class="h5"><?php echo $heading; ?></h3>
                            <p><?php echo $description; ?></p>
                        <?php endif; ?>
                    </div>
            <?php
                endwhile;
            endif;
            ?>
        </div>
    </div>
</section>