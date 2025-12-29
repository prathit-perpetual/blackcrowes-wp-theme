<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>" />
    <meta name="viewport" content="width=device-width" />

    <meta property="og:image" content="<?php echo get_template_directory_uri();?>/assets/img/illustration-2024.jpg">
    <meta property="og:image:type" content="image/jpg">
    <meta property="og:image:width" content="512">
    <meta property="og:image:height" content="477">

    <title><?php wp_title(); ?></title>

    <!-- Google Tag Manager -->
    <script>
        (function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
        new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
        j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
        'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
        })(window,document,'script','dataLayer','GTM-WNQ2DZ6');
    </script>
    <!-- End Google Tag Manager -->
    <script>

    </script>

    <script type="text/javascript">

        var _gaq = _gaq || [];
        _gaq.push(['_setAccount', 'UA-151877407-1']);
        _gaq.push(['_trackPageview']);

        (function() {
            var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
            ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
            var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
        })();

    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bodymovin/5.5.9/lottie.min.js"></script>
    <link rel="stylesheet" href="https://use.typekit.net/huy2njr.css">

    <script>

    	var themepath = <?php echo json_encode(get_template_directory_uri()); ?>;
        var ajaxURL = '<?php echo admin_url('admin-ajax.php'); ?>';

    </script>

    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-WNQ2DZ6"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

	<header>

        <?php

            if($_SERVER['REQUEST_URI'] == '/') {
                
                $html = "";

                $html .= "<style>";
                    //$html .= ' header .header__left { visibility: hidden; } ';
                    //$html .= " .header__nav { display: none; } ";
                    //$html .= " header .header__nav__mobile { display: inherit; } ";
                $html .= "</style>";

                echo $html;
            }
        ?>

        <?php

                $social_facebook = get_field('social_links', 'option')['social_facebook'];
                $social_twitter = get_field('social_links', 'option')['social_twitter'];
                $social_instagram = get_field('social_links', 'option')['social_instagram'];
				$social_youtube = get_field('social_links', 'option')['social_youtube'];
				$social_tiktok = get_field('social_links', 'option')['social_tiktok'];                

            ?>

        <div class="header__left">
            <a href="/"><img class="header__logo" src="<?php echo get_template_directory_uri();?>/assets/img/tbc-blackcrows-logo.png"></a> 
        </div>

        <div class="header__nav">
            <div class="social__menu">
                <ul>
                    <li><a target="_blank" href="<?php echo $social_facebook  ?>"><i class="fab fa-facebook-square"></i></a></li>
                    <li><a target="_blank" href="<?php echo $social_twitter ?>"><i class="fab fa-twitter"></i></a></li>
                    <li><a target="_blank" href="<?php echo $social_instagram ?>"><i class="fab fa-instagram"></i></a></li>
					<li><a target="_blank" href="<?php echo $social_youtube ?>"><i class="fab fa-youtube"></i></a></li>
					<li><a target="_blank" href="<?php echo $social_tiktok ?>"><svg xmlns="http://www.w3.org/2000/svg" height="16" width="14" viewBox="0 0 448 512"><path fill="#000000" d="M448 209.9a210.1 210.1 0 0 1 -122.8-39.3V349.4A162.6 162.6 0 1 1 185 188.3V278.2a74.6 74.6 0 1 0 52.2 71.2V0l88 0a121.2 121.2 0 0 0 1.9 22.2h0A122.2 122.2 0 0 0 381 102.4a121.4 121.4 0 0 0 67 20.1z"/></svg></a></li>                    
                </ul>
            </div>

            <?php 
                wp_nav_menu(array(
                    'menu' => 'Main Menu', 
                    'container' => false
                ));
            ?>

            <div class="header__nav__signup signup-js">
                <a href="">
                    <p>Sign Up</p>
                    <div class="header__nav__signup__icon"><i class="far fa-envelope"></i></div>
                </a>
            </div>
        </div>


        <div class="header__nav__mobile">

            <!-- <i class="header__nav__hamburger__button fas fa-bars"></i> -->
            <img class="header__nav__hamburger__button" src="<?php echo get_template_directory_uri();?>/assets/img/hamburger.svg">

            <div class="header__nav__hamburger ">
                <div class="wrap-nav">
                    <!-- header__nav__hamburger--hide -->
                    <?php 
                        wp_nav_menu(array(
                            'menu' => 'Main Menu', 
                            'container' => false
                        ));
                    ?>

                     <div class="header__nav__signup signup-js">
                        <a href="">
                            <div class="header__nav__signup__icon"><i class="far fa-envelope"></i></div>
                            <p>Get Email Updates</p>
                        </a>
                    </div>

                    <div class="social__menu">
                        <ul>
                            <li><a target="_blank" href="<?php echo $social_facebook  ?>"><i class="fab fa-facebook-square"></i></a></li>
                            <li><a target="_blank" href="<?php echo $social_twitter ?>"><i class="fab fa-twitter"></i></a></li>
                            <li><a target="_blank" href="<?php echo $social_instagram ?>"><i class="fab fa-instagram"></i></a></li>
                            <li><a target="_blank" href="<?php echo $social_youtube ?>"><i class="fab fa-youtube"></i></a></li>
					        <li><a target="_blank" href="<?php echo $social_tiktok ?>"><svg xmlns="http://www.w3.org/2000/svg" height="16" width="14" viewBox="0 0 448 512"><path fill="#ffffff" d="M448 209.9a210.1 210.1 0 0 1 -122.8-39.3V349.4A162.6 162.6 0 1 1 185 188.3V278.2a74.6 74.6 0 1 0 52.2 71.2V0l88 0a121.2 121.2 0 0 0 1.9 22.2h0A122.2 122.2 0 0 0 381 102.4a121.4 121.4 0 0 0 67 20.1z"/></svg></a></li>                    

                        </ul>
                    </div>                    
                </div>
            </div>

        </div>		

	</header>
