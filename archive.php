<?php
get_header();

?>

<div id="primary" class="content-area">
	<main id="main" class="archive-generic" role="main">

		<section class="archives">

			<?php
				if(have_posts()) : while(have_posts()) : the_post();
			?>

				<div class="archive">
				    <?php the_title(); ?>
				    <img src="<?php echo get_the_post_thumbnail_url(); ?>">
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