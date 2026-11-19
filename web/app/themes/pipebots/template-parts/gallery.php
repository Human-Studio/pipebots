<?php 

$images = get_field('gallery');
$size = 'full'; 

if( $images ): ?>

    <ul class="reset inset-width slick-slider">

        <?php foreach( $images as $image ): ?>

            <li>

            	<?php echo wp_get_attachment_image( $image['ID'], $size ); ?>

            </li>

        <?php endforeach; ?>

    </ul>

<?php endif; wp_reset_query(); ?>