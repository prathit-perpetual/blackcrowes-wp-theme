<?php
get_header();
?>

<div id="primary" class="content-area">
<main id="main" class="archive-news" style="padding-bottom:0px;" role="main">

		<!--section class="news__social">

			<div class="news__tiles">

				<div class="news__tile">

					

						<div class="news__social__twitter__feed">
							<?php echo do_shortcode('[custom-twitter-feeds]'); ?>
						</div>

						<div class="news__tile__text">
							<i class="fab fa-twitter"></i><h4>Twitter</h4>
						</div>
					
				</div>


				<div class="news__tile">

					

						<div class="news__social_instagram__feed">
							<?php echo do_shortcode("[instagram-feed showlikes=false showcaption=true]"); ?>
						</div>

						<div class="news__tile__text">
							<i class="fab fa-instagram"></i><h4>Instagram</h4>
						</div>
					

				</div>
			</div>

		</section-->

		<section class="news" style="padding-top:1px;
    background-image: url('../wp-content/themes/black-crowes/assets/img/bg-blck-crows.jpg');
">
			<h1>News</h1>

			<div class="news__tiles">

			<?php
				if(have_posts()) : while(have_posts()) : the_post();
			?>
					<div class="news__tile">
						<a href="<?php echo get_permalink(); ?>">

							<div class="news__tile__image">
								<img src="<?php echo get_the_post_thumbnail_url(); ?>">
							</div>

							<div class="news__tile__text">
								<p class="news__title__text__date"><?php echo get_the_date('D, M j'); ?></p>
							    <h4><?php the_title(); ?></h4>
								<div class="entry-content"><?php the_excerpt(); ?></div>
							</div>
						</a>
					</div>

			<?php
				endwhile; endif;
			?>
			</div>

		</section>
	</main>
</div>

<?php
get_footer();
?>