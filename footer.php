
        <footer class="footer" role="contentinfo">

        	<?php

				$social_facebook = get_field('social_links', 'option')['social_facebook'];
				$social_twitter = get_field('social_links', 'option')['social_twitter'];
				$social_instagram = get_field('social_links', 'option')['social_instagram'];
				$social_youtube = get_field('social_links', 'option')['social_youtube'];
				$social_tiktok = get_field('social_links', 'option')['social_tiktok'];

        	?>

        	<div class="social__menu">
				<ul>
					<li><a target="_blank" href="<?php echo $social_facebook  ?>"><i class="fab fa-facebook-square"></i></a></li>
					<li><a target="_blank" href="<?php echo $social_twitter ?>"><i class="fab fa-twitter"></i></a></li>
					<li><a target="_blank" href="<?php echo $social_instagram ?>"><i class="fab fa-instagram"></i></a></li>
					<li><a target="_blank" href="<?php echo $social_youtube ?>"><i class="fab fa-youtube"></i></a></li>
					<li><a target="_blank" href="<?php echo $social_tiktok ?>"><svg xmlns="http://www.w3.org/2000/svg" height="16" width="14" viewBox="0 0 448 512"><path fill="#ffffff" d="M448 209.9a210.1 210.1 0 0 1 -122.8-39.3V349.4A162.6 162.6 0 1 1 185 188.3V278.2a74.6 74.6 0 1 0 52.2 71.2V0l88 0a121.2 121.2 0 0 0 1.9 22.2h0A122.2 122.2 0 0 0 381 102.4a121.4 121.4 0 0 0 67 20.1z"/></svg></a></li>
				</ul>
			</div>

			<div class="email__signup signup-js">
				<a href="">
					<p>Get Email Updates</p><i class="far fa-envelope"></i>
				</a>
			</div>

        </footer>
    </div>
    <?php wp_footer(); ?>

    <div class="lightbox lightbox--hide">
        <button class="lightbox__close"><img src="<?php echo get_template_directory_uri();?>/assets/img/close.svg"></button>

        <div class="lightbox__wrapper">
        	
        </div>

    </div>


    <div class="lightbox__signup">
    	<!-- Begin Mailchimp Signup Form -->
			<!-- <link href="//cdn-images.mailchimp.com/embedcode/slim-10_7.css" rel="stylesheet" type="text/css"> -->
			<style type="text/css">
				/*#mc_embed_signup{background:#fff; clear:left; font:14px Helvetica,Arial,sans-serif; }*/
				/* Add your own Mailchimp form style overrides in your site stylesheet or in this style block.
				   We recommend moving this block and the preceding CSS link to the HEAD of your HTML file. */
			</style>
			<div id="mc_embed_signup">
				<img class="lightbox__signup__logo" src="<?php echo get_template_directory_uri();?>/assets/img/tbc-blackcrows-logo.png">
				<h1>UPDATES</h1>
				<p>Keep up to date with the latest info</p>
				<form action="https://theblackcrowes.us20.list-manage.com/subscribe/post?u=66fc9f786c5e8ba9b95d31b12&amp;id=d9b258e5d1" method="post" id="mc-embedded-subscribe-form" name="mc-embedded-subscribe-form" class="validate" target="_blank" novalidate>
				    <div id="mc_embed_signup_scroll">
					<!-- <label for="mce-EMAIL">Subscribe</label> -->
					<input type="email" value="" name="EMAIL" class="email" id="mce-EMAIL" placeholder="enter your email address" required>
				    <!-- real people should not fill this in and expect good things - do not remove this or risk form bot signups-->
				    <div style="position: absolute; left: -5000px;" aria-hidden="true"><input type="text" name="b_66fc9f786c5e8ba9b95d31b12_d9b258e5d1" tabindex="-1" value=""></div>
				    <div class="clear"><input type="submit" value="" name="subscribe" id="mc-embedded-subscribe" class=""><img class="submit__button" src="<?php echo get_template_directory_uri();?>/assets/img/arrow-right-white.svg"></div>
				    </div>
				</form>
			</div>

			<!--End mc_embed_signup-->
    </div>
</body>
</html>