<section id="tour" class="tour">

 

	<div class="tour__events">

	<?php

		$args = array(
			'post_type'=> 'tour',
			'order'    => 'ASC',
			'posts_per_page' => -1,
			'meta_key' => 'tour_date',
			'orderby' => 'meta_value',
			'meta_query' => array(
				'relation' => 'OR',
				array (
					'key' => 'tour_type',
					'value' => 'regular',
					'compare' => '='
				),
				array (
					'key' => 'tour_type',
					'value' => '',
					'compare' => 'NOT EXISTS'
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
					
					 
					$this_tour_date = strtotime($custom['tour_date'][0]);

					$today = time();
					$res = round(($this_tour_date - $today) / (24 * 60 * 60) );					
					//echo "$this_tour_date - $today  = ($res)";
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
				if($res >= -1){
				?>
					<div class="tour__event">
						<div class="tour__info">
							<span class="tour__date">
 								<?php if($city == 'Floyd County, VA'){
									 		echo "Jul 23-27"; 
									  }else{
											echo $date;
									  } ?>
							</span>
							<span class="tour__city"><?php echo $city; ?></span>
							<span class="tour__venue"><?php echo $venue; ?></span>
						</div>

						<div class="tour__tickets">
						<?php if($vip){?><a class="button" href="<?php echo $vip ?>" target="_blank">VIP Packages</a><?php } ?>
							<a class="button" href="<?php echo $tickets ?>" target="_blank">Get Tickets</a>
						</div>
					</div>


				<?php
				}
			endwhile;

		}

	?>

	</div>


</section>

