<?php get_header(); ?>

<div id="primary" class="content-area">
	<main id="main" class="site-tour" role="main">
		<section class="tour">

			<div class="tour__header boaf" >
				<h1><?php echo the_title(); ?></h1>
				<?php the_post_thumbnail(); ?>

				<div class="content">
					<?php if (have_posts()):
							 while (have_posts()) : the_post();
								the_content();
							endwhile;
						endif;
					?>
				</div>
			</div>

			<div class="tour__events boaf">

			<?php

				$args = array(
					'post_type'=> 'tour',
					'order'    => 'ASC',
					'posts_per_page' => -1,
					'meta_key' => 'tour_date',
					'orderby' => 'meta_value',
					'meta_query' => array(
						array (
							'key' => 'tour_type',
							'value' => 'boaf'
						)
					)
				);

				$the_query = new WP_Query( $args );
				
			?>

			<?php
				if($the_query->have_posts() ) {

					while ( $the_query->have_posts() ) : $the_query->the_post();

						$custom = get_post_custom(get_the_ID());

						if(isset($custom['tour_date'])) {
							$date = date('D, M j', strtotime($custom['tour_date'][0]));
						} else {
							$date = '';
						}

						if(isset($custom['tour_city'])) {
							$city = ($custom['tour_city'][0]);
						} else {
							$city = '';
						}

						if(isset($custom['tour_venue'])) {
							$venue = ($custom['tour_venue'][0]);
						} else {
							$venue = '';
						}

						if(isset($custom['tickets_link'])) {
							$tickets = ($custom['tickets_link'][0]);
						} else {
							$tickets = '';
						}

						if(isset($custom['vip_link'])) {
							$vip = ($custom['vip_link'][0]);
						} else {
							$vip = '';
						}

						if(isset($custom['tour_date_sold_out'])) {
							$sold_out = ($custom['tour_date_sold_out'][0]);
						} else {
							$sold_out = '';
						}

						?>
							<div class="tour__event">
								<div class="tour__info">
									<span class="tour__date"><?php echo $date; ?></span>
									<span class="tour__city"><?php echo $city; ?></span>
									<span class="tour__venue"><?php echo $venue; ?></span>
								</div>

								<div class="tour__tickets">
									<!-- <a class="button" href="<?php echo $vip ?>" target="_blank">VIP Packages</a> -->
									<a class="button" href="<?php echo $tickets ?>" target="_blank">Get Tickets</a>
								</div>
							</div>


						<?php

					endwhile;

				}

			?>

			</div>
		</section>		
	</main>
</div>

<?php get_footer(); ?>