<?php

$background_image = get_sub_field('background_image') ? 'background-image: url(' . esc_url(get_sub_field('background_image')) . ');' : '';
$heading = get_sub_field('heading');
$overlay_selection = get_sub_field('overlay_selection');

?>

<section class="component--testimonial-slider">
    <div class="background-image d-flex flex-column justify-content-center align-items-center py-5 px-3 position-relative" style="<?php echo $background_image; ?>">
        <div class="overlay" style="--overlay-opacity: <?php echo esc_attr($overlay_selection); ?>;"></div>
        <div class="testimonial-content w-75 m-auto d-flex flex-column justify-content-center align-items-center pb-5 position-relative z-2">
            <h2 class="m-0 text-white text-center"><?php echo $heading; ?></h2>
        </div>

        <div id="testimonialCarousel" class="carousel carousel-light carousel-fade position-relative z-2" data-bs-ride="carousel">
            <?php if (have_rows('testimonials')) {
                $i = 0; ?>
                <div class="carousel-indicators">
                    <?php while (have_rows('testimonials')) {
                        the_row();
                    ?>
                        <button type="button" data-bs-target="#testimonialCarousel" data-bs-slide-to="<?php echo $i; ?>" class="<?php if ($i == 0) echo 'active'; ?>" aria-current="true" aria-label="Slide <?php echo ($i + 1); ?>"></button>
                    <?php $i++;
                    } ?>
                </div>
                <div class="carousel-inner">
                    <?php $i = 0;
                    while (have_rows('testimonials')) {
                        the_row();

                        $testimonial = get_sub_field('testimonial');
                        $reviewer_name = get_sub_field('reviewer_name');


                    ?>
                        <div class="carousel-item <?php if ($i == 0) echo 'active'; ?>" data-bs-interval="10000">
                            <div class="testimonial-content w-75 m-auto row flex-column container justify-content-center align-items-center pb-5">
                                <div class="testimonial-inner-content d-flex flex-column justify-content-center p-5 bg-white rounded">
                                    <p class=""><?php echo $testimonial; ?></p>
                                    <p class="mb-1 fw-bold fw-24"><?php echo $reviewer_name; ?>
                                </div>
                            </div>
                        </div>
                    <?php $i++;
                    }  ?>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>

            <?php } ?>
        </div>
    </div>
</section>