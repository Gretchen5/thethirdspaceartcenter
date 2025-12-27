<?php
$background_image = get_sub_field('background_image') ? 'background-image: url(' . get_sub_field('background_image') . ');' : '';
$background_position = get_sub_field('background_position') ? 'background-position: ' . get_sub_field('background_position') . ';' : '';
$heading = get_sub_field('heading');
$subheading = get_sub_field('subheading');
$overlay_selection = get_sub_field('overlay_selection');
$cta_button_1 = get_sub_field('cta_button_1');
$cta_button_2 = get_sub_field('cta_button_2');
$padding = get_sub_field('padding');
?>

<section class="component--masthead">
    <div class="background-image" style="<?php echo $background_image . $background_position; ?>">
        <div class="<?php echo esc_attr($overlay_selection); ?>"></div>
        <div class="content-container position-relative z-2">
            <div class="container">
                <div class="row">
                    <div class="col-12 col-md-8">
                        <div class="masthead-content <?php echo $padding; ?>">
                            <h1 class="text-white"><?php echo $heading; ?></h1>
                            <p class="text-white"><?php echo $subheading; ?></p>
                            <div class="cta-button-container d-flex flex-column flex-md-row gap-3 pt-5">
                                <?php if ($cta_button_1) : ?>
                                    <div class="cta-button-container">
                                        <a href="<?php echo $cta_button_1['url']; ?>" class="btn btn-secondary" target="<?php echo $cta_button_1['target']; ?>"><?php echo $cta_button_1['title']; ?></a>
                                    </div>
                                <?php endif; ?>
                                <?php if ($cta_button_2) : ?>
                                    <div class="cta-button-container">
                                        <a href="<?php echo $cta_button_2['url']; ?>" class="btn btn-secondary-outline" target="<?php echo $cta_button_2['target']; ?>"><?php echo $cta_button_2['title']; ?></a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</section>