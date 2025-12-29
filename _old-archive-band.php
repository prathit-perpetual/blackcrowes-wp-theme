<?php
get_header();

?>

<div id="primary" class="content-area">
	<main id="main" class="archive-band" role="main">

		<section class="band">

			<?php
				if(have_posts()) : while(have_posts()) : the_post();
			?>
					<div class="band__member">
				    <?php the_title(); ?>
				    <div class="band__thumbnail">
						<img src="<?php the_post_thumbnail_url(); ?>">
					</div>
				    <?php the_content(); ?>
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