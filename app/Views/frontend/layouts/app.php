<!DOCTYPE html>
<!--[if IE 8 ]><html class="ie ie8" class="no-js" lang="en"> <![endif]-->
<!--[if (gte IE 9)|!(IE)]><!-->
<html class="no-js" lang="en"> <!--<![endif]-->

<head>
    <meta http-equiv="content-type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title>Robo Soft BD - RSB</title>
    <meta name="description" content="">

    <!-- CSS FILES -->
    <link rel="stylesheet" href="frontend/css/bootstrap.min.css" />
    <link rel="stylesheet" href="frontend/css/style.css">
    <link rel="stylesheet" type="text/css" href="frontend/css/style.css" media="screen" data-name="skins">
    <link rel="stylesheet" href="frontend/css/layout/wide.css" data-name="layout">

    <link rel="stylesheet" href="frontend/css/fractionslider.css" />
    <link rel="stylesheet" href="frontend/css/style-fraction.css" />
    <link rel="stylesheet" href="frontend/css/animate.css" />

    <link rel="stylesheet" type="text/css" href="frontend/css/switcher.css" media="screen" />





    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>

<body class="home">
    <?= $this->include('frontend/layouts/partials/header') ?>

    <?= $this->renderSection('content') ?>

    <!--start footer-->
    <?= $this->include('frontend/layouts/partials/footer') ?>
    <!--end footer-->

    <script type="text/javascript" src="frontend/js/jquery-1.10.2.min.js"></script>
    <script src="frontend/js/bootstrap.min.js"></script>
    <script src="frontend/js/jquery.easing.1.3.js"></script>
    <script src="frontend/js/retina-1.1.0.min.js"></script>
    <script type="text/javascript" src="frontend/js/jquery.cookie.js"></script> <!-- jQuery cookie -->
    <script type="text/javascript" src="frontend/js/styleswitch.js"></script> <!-- Style Colors Switcher -->
    <script src="frontend/js/jquery.fractionslider.js" type="text/javascript" charset="utf-8"></script>
    <script type="text/javascript" src="frontend/js/jquery.smartmenus.min.js"></script>
    <script type="text/javascript" src="frontend/js/jquery.smartmenus.bootstrap.min.js"></script>
    <script type="text/javascript" src="frontend/js/owl.carousel.min.js"></script>
    <script type="text/javascript" src="frontend/js/jflickrfeed.js"></script>
    <script type="text/javascript" src="frontend/js/jquery.magnific-popup.min.js"></script>
    <script type="text/javascript" src="frontend/js/jquery.isotope.min.js"></script>
    <script type="text/javascript" src="frontend/js/jquery.easypiechart.min.js"></script>
    <script type="text/javascript" src="frontend/js/swipe.js"></script>
    <script type="text/javascript" src="frontend/js/jquery-hoverdirection.min.js"></script>
    <script type="text/javascript" src="frontend/js/jquery.matchHeight-min.js"></script>
    <script type="text/javascript" src="frontend/js/jquery-scrolltofixed-min.js"></script>
    <script src="frontend/js/main.js"></script>
    <script type="text/javascript" src="frontend/js/jquery.validate.js"></script>
    <script type="text/javascript" src="frontend/js/view.contact.js"></script>
    <script type="text/javascript" src="frontend/js/jquery.gmap.js"></script>


    <!-- Start Style Switcher -->
    <div class="switcher"></div>
    <!-- End Style Switcher -->

    <script>
        /*Portfolio*/
        (function($) {
            "use strict";
            var $container = $('.portfolio'),
                $items = $container.find('.portfolio-item'),
                portfolioLayout = 'fitRows';

            if ($container.hasClass('portfolio-centered')) {
                portfolioLayout = 'masonry';
            }

            $container.isotope({
                filter: '*',
                animationEngine: 'best-available',
                layoutMode: portfolioLayout,
                animationOptions: {
                    duration: 750,
                    easing: 'linear',
                    queue: false
                },
                masonry: {}
            }, refreshWaypoints());

            function refreshWaypoints() {
                setTimeout(function() {}, 1000);
            }

            $('ul#filter li').on('click', function() {
                var selector = $(this).attr('data-filter');
                $container.isotope({
                    filter: selector
                }, refreshWaypoints());
                $('ul#filter li').removeClass('selected');
                $(this).addClass('selected');
                return false;
            });

            function getColumnNumber() {
                var winWidth = $(window).width(),
                    columnNumber = 1;

                if (winWidth > 1200) {
                    columnNumber = 5;
                } else if (winWidth > 950) {
                    columnNumber = 4;
                } else if (winWidth > 600) {
                    columnNumber = 3;
                } else if (winWidth > 400) {
                    columnNumber = 2;
                } else if (winWidth > 250) {
                    columnNumber = 1;
                }
                return columnNumber;
            }

            function setColumns() {
                var winWidth = $(window).width(),
                    columnNumber = getColumnNumber(),
                    itemWidth = Math.floor(winWidth / columnNumber);

                $container.find('.portfolio-item').each(function() {
                    $(this).css({
                        width: itemWidth + 'px'
                    });
                });
            }

            function setPortfolio() {
                setColumns();
                $container.isotope('reLayout');
            }

            $container.imagesLoaded(function() {
                setPortfolio();
            });

            $(window).on('resize', function() {
                setPortfolio();
            });
        })(jQuery);
    </script>


    <!-- WARNING: Wow.js doesn't work in IE 9 or less -->
    <!--[if gte IE 9 | !IE ]><!-->
    <script type="text/javascript" src="frontend/js/wow.min.js"></script>
    <script>
        // WOW Animation
        new WOW().init();
    </script>
    <![endif]-->

</body>
</html>