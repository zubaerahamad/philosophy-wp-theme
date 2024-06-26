<?php
$philosophy_fp = new wp_query( array(
	'meta_key'      => 'featured',
	'meta_value'    => '1',
	'post_per_page' => 3,
) );

$post_data = array();

while ( $philosophy_fp->have_posts() ) {
	$philosophy_fp->the_post();
	$post_data[] = array(
		'title'         => get_the_title(),
		'thumb'         => get_the_post_thumbnail_url( get_the_ID(), "large" ),
		'date'          => get_the_date(),
		'author'        => get_the_author_meta( 'display_name' ),
		'tag'           => get_the_tags( get_the_ID() ),
		'author_avatar' => get_avatar_url( get_the_author_meta( 'ID' ) )
	);
}

if ( $philosophy_fp->post_count > 1 ):

	?>

    <div class="pageheader-content row">
        <div class="col-full">

            <div class="featured">

                <div class="featured__column featured__column--big">
                    <div class="entry"
                         style="background-image:url('<?php echo esc_url( $post_data[0] ['thumb'] ); ?>');">

                        <div class="entry__content">
                            <span class="entry__category"><a
                                        href="#0"><?php echo esc_html( $post_data[0] ['tag'] ); ?></a></span>

                            <h1><a href="#0" title=""><?php echo esc_html( $post_data[0] ['title'] ); ?>.</a></h1>

                            <div class="entry__info">
                                <a href="#0" class="entry__profile-pic">
                                    <img class="avatar"
                                         src="<?php echo esc_url( $post_data[0] ['author_avatar'] ); ?> alt="">
                                </a>

                                <ul class="entry__meta">
                                    <li><a href="#0"><?php echo esc_html( $post_data[0] ['author'] ); ?></a></li>
                                    <li><?php echo esc_html( $post_data[0] ['date'] ); ?></li>
                                </ul>
                            </div>
                        </div> <!-- end entry__content -->

                    </div> <!-- end entry -->
                </div> <!-- end featured__big -->

                <div class="featured__column featured__column--small">

					<?php
					for ( $i = 1; $i < 3; $i ++ ) {
						?>
                        <div class="entry"
                             style="background-image:url('<?php echo esc_url( $post_data[ $i ] ['thumb'] ); ?>');">

                            <div class="entry__content">
                            <span class="entry__category"><a
                                        href="#0"><?php echo esc_html( $post_data[ $i ] ['tag'] ); ?></a></span>

                                <h1><a href="#0" title=""><?php echo esc_html( $post_data[ $i ] ['title'] ); ?>.</a>
                                </h1>

                                <div class="entry__info">
                                    <a href="#0" class="entry__profile-pic">
                                        <img class="avatar"
                                             src="<?php echo esc_url( $post_data[ $i ] ['author_avatar'] ); ?> alt="">
                                    </a>

                                    <ul class="entry__meta">
                                        <li><a href="#0"><?php echo esc_html( $post_data[ $i ] ['author'] ); ?></a></li>
                                        <li><?php echo esc_html( $post_data[ $i ] ['date'] ); ?></li>
                                    </ul>
                                </div>
                            </div> <!-- end entry__content -->

                        </div> <!-- end entry -->
					<?php }; ?>

                </div> <!-- end featured__small -->
            </div> <!-- end featured -->

        </div> <!-- end col-full -->
    </div> <!-- end pageheader-content row -->

<?php
endif;
wp_reset_query();
?>