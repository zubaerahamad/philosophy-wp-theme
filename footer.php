<!-- s-extra
================================================== -->
<section class="s-extra">

    <div class="row top">

        <div class="col-eight md-six tab-full popular">
            <h3><?php _e( "Popular Posts", "philosophy" ); ?></h3>

            <div class="block-1-2 block-m-full popular__posts">
				<?php
				$popular_post = new WP_Query(
					array(
						'posts_per_page'      => 6,
						'ignore_sticky_posts' => 1,
						'orderby'             => 'comment_count'
					) );
				while ( $popular_post->have_posts() ) {
					$popular_post->the_post();
					?>
                    <article class="col-block popular__post">
                        <a href="<?php the_permalink(); ?> " class="popular__thumb">
							<?php the_post_thumbnail( 'medium' ); ?>
                        </a>
                        <h5><a href="#0"><?php the_title(); ?></a></h5>
                        <section class="popular__meta">
                            <span class="popular__author"><span> <?php _e( "By", "philosophy" ); ?></span> <a
                                        href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( "ID" ) ) ); ?>">
                                    <?php the_author( get_the_author_meta( "ID" ) ); ?></a>
                            </span>
                            <span class=" popular__date"><span><?php _e( "On", "philosophy" ); ?></span> <time
                                       <?php _e( "datetime", "philosophy" ); ?>="2017-12-19"><?php echo esc_html( get_the_date() ); ?></time></span>
                        </section>
                    </article>
					<?php
				};
				wp_reset_query();
				?>
            </div> <!-- end popular_posts -->
        </div> <!-- end popular -->


        <div class="col-four md-six tab-full about">
			<?php
			if ( is_active_sidebar( 'popular-information' ) ) {
				dynamic_sidebar( 'popular-information' );
			}
			?>
            <!--            <h3>About Philosophy</h3>-->
            <!---->
            <!--            <p>-->
            <!--                Donec sollicitudin molestie malesuada. Nulla quis lorem ut libero malesuada feugiat. Pellentesque in-->
            <!--                ipsum id orci porta dapibus. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere-->
            <!--                cubilia Curae; Donec velit neque, auctor sit amet aliquam vel, ullamcorper sit amet ligula. Quisque-->
            <!--                velit nisi, pretium ut lacinia in, elementum id enim. Donec sollicitudin molestie malesuada.-->
            <!--            </p>-->

            <ul class="about__social">
                <li>
                    <a href="#0"><i class="fa fa-facebook" aria-hidden="true"></i></a>
                </li>
                <li>
                    <a href="#0"><i class="fa fa-twitter" aria-hidden="true"></i></a>
                </li>
                <li>
                    <a href="#0"><i class="fa fa-instagram" aria-hidden="true"></i></a>
                </li>
                <li>
                    <a href="#0"><i class="fa fa-pinterest" aria-hidden="true"></i></a>
                </li>
            </ul> <!-- end header__social -->
        </div> <!-- end about -->

    </div> <!-- end row -->

    <div class="row bottom tags-wrap">
        <div class="col-full tags">
            <h3>Tags</h3>

            <div class="tagcloud">
				<?php
				the_tags( "", "", "" );
				?>
                <!--                <a href="#0">Salad</a>-->
                <!--                <a href="#0">Recipe</a>-->
                <!--                <a href="#0">Places</a>-->
                <!--                <a href="#0">Tips</a>-->
                <!--                <a href="#0">Friends</a>-->
                <!--                <a href="#0">Travel</a>-->
                <!--                <a href="#0">Exercise</a>-->
                <!--                <a href="#0">Reading</a>-->
                <!--                <a href="#0">Running</a>-->
                <!--                <a href="#0">Self-Help</a>-->
                <!--                <a href="#0">Vacation</a>-->
            </div> <!-- end tagcloud -->
        </div> <!-- end tags -->
    </div> <!-- end tags-wrap -->

</section> <!-- end s-extra -->


<!-- s-footer
================================================== -->
<footer class="s-footer">

    <div class="s-footer__main">
        <div class="row">

            <div class="col-two md-four mob-full s-footer__sitelinks">

                <h4><?php _e( "Quick Links", "philosophy" ); ?></h4>

				<?php
				wp_nav_menu( array(

					'theme_location' => 'footerleft',
					'menu_id'        => 'footer-left',
					'menu_class'     => 's-footer__linklist',
				) )
				?>

            </div> <!-- end s-footer__sitelinks -->

            <div class="col-two md-four mob-full s-footer__archives">

                <h4><?php _e( "Archives", "philosophy" ); ?></h4>

				<?php
				wp_nav_menu( array(

					'theme_location' => 'footermiddle',
					'menu_id'        => 'footer-middle',
					'menu_class'     => 's-footer__linklist',
				) )
				?>

            </div> <!-- end s-footer__archives -->

            <div class="col-two md-four mob-full s-footer__social">

                <h4><?php _e( "Social", "philosophy" ); ?></h4>

				<?php
				wp_nav_menu( array(

					'theme_location' => 'footerright',
					'menu_id'        => 'footer-right',
					'menu_class'     => 's-footer__linklist',
				) )
				?>

            </div> <!-- end s-footer__social -->

            <div class="col-five md-full end s-footer__subscribe">

				<?php
				if ( is_active_sidebar( "footer-information" ) ) {
					dynamic_sidebar( "footer-information" );
				};
				?>

                <h4></h4>

                <p></p>

                <div class="subscribe-form">
                    <form id="mc-form" class="group" novalidate="true">

                        <input type="email" value="" name="EMAIL" class="email" id="mc-email"
                               placeholder="Email Address" required="">

                        <input type="submit" name="subscribe" value="Send">

                        <label for="mc-email" class="subscribe-message"></label>

                    </form>
                </div>

            </div> <!-- end s-footer__subscribe -->

        </div>
    </div> <!-- end s-footer__main -->

    <div class="s-footer__bottom">
        <div class="row">
            <div class="col-full">
				<?php
				if ( is_active_sidebar( "footer-bottom" ) ) {
					dynamic_sidebar( "footer-bottom" );
				}
				?>

                <div class="go-top">
                    <a class="smoothscroll" title="Back to Top" href="#top"></a>
                </div>
            </div>
        </div>
    </div> <!-- end s-footer__bottom -->

</footer> <!-- end s-footer -->


<!-- preloader
================================================== -->
<div id="preloader">
    <div id="loader">
        <div class="line-scale">
            <div></div>
            <div></div>
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>
</div>


<!-- Java Script
================================================== -->
<?php wp_footer(); ?>
</body>

</html>