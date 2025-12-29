<?php get_header(); ?>

<div id="primary" class="content-area"  style="padding-top:1px;
    background-image: url('../wp-content/themes/black-crowes/assets/img/bg-blck-crows.jpg?x=3');
">
	<main id="main" class="site-band" role="main">
		<section class="content">

			<h1>The Band</h1>

			<div class="content__text">

				<?php if (have_posts()):
						 while (have_posts()) : the_post();
							the_content();
						endwhile;
					endif;

				?>

			</div>
		</section>

		<section class="band__members">
			<?php

				$band_members = get_field('band_members');

				foreach($band_members as $member) {
				?>

					<div class="band__member">
						<h4><?php echo $member['band_member_name']; ?></h4>
						<div class="band__member__photo">
							<?php 

							$photo = $member['band_member_photo'];
							$id = $photo['id'];
	
							?>
							<img class="img-class" <?php responsive_images( $id, 'thumb-640', '640px' ); ?> />
						</div>
						<p><?php echo $member['band_member_role']; ?></p>
					</div>

				<?php
				}
			?>

		</section>
	</main>
</div>

<?php get_footer(); ?>