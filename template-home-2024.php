<?php 
/*
Template Name: Home 2024
*/
get_header(); ?>

<div id="primary" class="content-area home-template-2024">
	<main id="main" class="site-home" role="main">
        <div class="wrap-hero">
            <section class="hero">
                <img class="hero__logo" src="<?php echo get_template_directory_uri();?>/assets/img/splash-2024/crow-beard.png">

                <div class="hero__tickets tour-js">
                    <h1>JOIN THE CROWE MAFIA!</h1>
                    <p>SIGN UP FOR EARLY TICKET ACCESS, EXCLUSIVE CONTENT, UNRELEASED MUSIC + MERCH DISCOUNTS</p>
                </div>

            </section>
        </div>
        <div class="wrap-mafia">
            <div class="mafia">
                <div class="mafia-logo">
                <img src="<?php echo get_template_directory_uri();?>/assets/img/tbc-blackcrows-logo.png">
                </div>
                <div class="img">
                    <img src="<?php echo get_template_directory_uri();?>/assets/img/splash-2024/mafia.png">
                </div>
                <div class="mafia-signup">
                    <h2> Sign to join the crowe mafia</h2>
                </div>
                <div class="sign-up">
                    <div id="mc_embed_signup">
                        <div id="mc_embed_shell">
                            <link href="//cdn-images.mailchimp.com/embedcode/classic-061523.css" rel="stylesheet" type="text/css">
                            <style type="text/css">
                            #mc_embed_signup{background:#fff; false;clear:left; font:14px Helvetica,Arial,sans-serif; width: 600px;}
                            /* Add your own Mailchimp form style overrides in your site stylesheet or in this style block.
                            We recommend moving this block and the preceding CSS link to the HEAD of your HTML file. */
                            </style>
                            <div id="mc_embed_signup">
                                <form action="https://theblackcrowes.us20.list-manage.com/subscribe/post?u=66fc9f786c5e8ba9b95d31b12&amp;id=d9b258e5d1&amp;f_id=00d9c2e1f0" method="post" id="mc-embedded-subscribe-form" name="mc-embedded-subscribe-form" class="validate" target="_blank">
                                    <div id="mc_embed_signup_scroll">
                                        <div class="mc-field-group">
                                            <input type="email" name="EMAIL" class="required email" id="mce-EMAIL" required="" value="" placeholder="enter your email address">
                                            <div class="clear"><input type="submit" name="subscribe" id="mc-embedded-subscribe" class="button" value="Subscribe"></div>
                                        </div>
                                        <div hidden=""><input type="hidden" name="tags" value="117789,117785"></div>
                                        <div id="mce-responses" class="clear">
                                            <div class="response" id="mce-error-response" style="display: none;"></div>
                                            <div class="response" id="mce-success-response" style="display: none;"></div>
                                        </div>
                                        <div aria-hidden="true" style="position: absolute; left: -5000px;"><input type="text" name="b_66fc9f786c5e8ba9b95d31b12_d9b258e5d1" tabindex="-1" value=""></div>
                                    </div>
                                </form>
                            </div>
                            <script type="text/javascript" src="//s3.amazonaws.com/downloads.mailchimp.com/js/mc-validate.js"></script>
                            <script type="text/javascript">
                            (function($) {
                                window.fnames = new Array(); 
                                window.ftypes = new Array();
                                fnames[0]='EMAIL';
                                ftypes[0]='email';
                                fnames[1]='FNAME';
                                ftypes[1]='text';
                                fnames[2]='LNAME';
                                ftypes[2]='text';
                                fnames[3]='ADDRESS';
                                ftypes[3]='address';
                                fnames[4]='PHONE';
                                ftypes[4]='phone';
                                }(jQuery));var $mcj = jQuery.noConflict(true);
                                </script>
                        </div>
                    </div>
                </div>
            </div>
        </div>

	</main>
</div>

<?php get_footer(); ?>