<?php
get_header();

?>

<div id="primary" class="content-area">
	<main id="main" class="archive-art" role="main">

		<section class="art__header">

			<h4>Art</h4>

			<h1>Laminates</h1>
		</section>

		<section class="art__tiles">

			<?php
				if(have_posts()) : while(have_posts()) : the_post();

					$year = date('Y', strtotime(get_field('art_date')));
					$previous_post = get_previous_post()->ID;
					$next_post = get_next_post()->ID;
			?>

				<div class="art__tile art-js" data-id="<?php echo $id; ?>" data-previous="<?php echo $previous_post; ?>" data-next="<?php echo $next_post; ?>" data-thumb="<?php echo get_the_post_thumbnail_url(); ?>" data-title="<?php the_title(); ?> " data-year="<?php echo $year; ?>">
				    <img src="<?php echo get_the_post_thumbnail_url(); ?>">
				</div>

			<?php
				endwhile; endif;
			?>

		</section>
		
	</main>
</div>
<?php
get_footer();
?>