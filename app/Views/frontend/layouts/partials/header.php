<header id="header">
    <div id="top-bar">
        <div class="container">
            <div class="row">
                <div class="col-sm-8 top-info hidden-xs">
                    <span><i class="fa fa-phone"></i>Phone: (880) 1811178307</span>
                    <span><i class="fa fa-envelope"></i>Email: afzal.swe@gmail.com</span>
                </div>
                <div class="col-sm-4 top-info">
                    <ul>
                        <li><a href="" class="my-tweet"><i class="fa fa-twitter"></i></a></li>
                        <li><a href="" class="my-facebook"><i class="fa fa-facebook"></i></a></li>
                        <li><a href="" class="my-skype"><i class="fa fa-skype"></i></a></li>
                        <li><a href="" class="my-pint"><i class="fa fa-pinterest"></i></a></li>
                        <li><a href="" class="my-rss"><i class="fa fa-rss"></i></a></li>
                        <li><a href="" class="my-google"><i class="fa fa-google-plus"></i></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div id="logo-bar">
        <div class="container">
            <div class="row">
                <!-- Logo / Mobile Menu -->
                <div class="col-lg-3 col-sm-3 ">
                    <div id="logo">
                        <h1><a href="#"><img alt="logo" src="frontend/images/logo.png" /></a></h1>
                    </div>
                </div>
                <!-- Navigation
                        ================================================== -->
                <div class="col-lg-9 col-sm-9">
                    <div class="navbar navbar-default navbar-static-top" role="navigation">
                        <!--  <div class="container">-->
                        <div class="navbar-header">
                            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                                <span class="sr-only">Toggle navigation</span>
                                <span class="icon-bar"></span>
                                <span class="icon-bar"></span>
                                <span class="icon-bar"></span>
                            </button>
                        </div>
                        <div class="navbar-collapse collapse">
                            <ul class="nav navbar-nav">
                                <li class="active"><a href="<?= route_to('home.page') ?>">Home</a></li>

                                <li><a href="#">About Us</a>
                                    <ul class="dropdown-menu">
                                        <li><a href="<?= route_to('about.page') ?>">About</a></li>
                                        <li><a href="<?= route_to('faq.page') ?>">FAQ</a></li>

                                    </ul>
                                </li>

                                <li><a href="#">Our service</a>
                                    <ul class="dropdown-menu">

                                        <li><a href="<?= route_to('domain_hosting.page') ?>">Domain & Hosting</a></li>

                                        <li>
                                            <a href="#">Digital Marketing</a>
                                            <ul class="dropdown-menu">
                                                <li><a href="#">SEO & Content Writing</a></li>
                                                <li><a href="#">Social Media Boosting</a></li>
                                                <li><a href="#">SMS & Email Marketing</a></li>
                                                <li><a href="#">UI/UX Design</a></li>
                                            </ul>
                                        </li>

                                        <li>
                                            <a href="#">Logo Design</a>
                                            <!-- <ul class="dropdown-menu">
                                                <li><a href="#">SEO & Content Writing</a></li>
                                                <li><a href="#">Social Media Boosting</a></li>
                                                <li><a href="#">SMS & Email Marketing</a></li>
                                                <li><a href="#">UI/UX Design</a></li>
                                                <li><a href="#">Domain & Hosting</a></li>
                                            </ul> -->
                                        </li>
                                        <li><a href="#">Others</a></li>

                                    </ul>
                                </li>

                                <li><a href="#">Products</a>
                                    <ul class="dropdown-menu">

                                        <li>
                                            <a href="<?= route_to('project.page') ?>">Business & Management Software</a>
                                            <!-- <ul class="dropdown-menu">
                                                <li><a href="#">Billing software</a></li>
                                                <li><a href="#">POS software</a></li>
                                                <li><a href="#">ERP software</a></li>
                                                <li><a href="#">Project management software</a></li>
                                                <li><a href="#">Hospital management software</a></li>
                                                <li><a href="#">School management software</a></li>
                                                <li><a href="#">Clinic management</a></li>
                                                <li><a href="#">SMS sender solution</a></li>
                                                <li><a href="#">Pharmacy app</a></li>
                                                <li><a href="#">Social posting solution</a></li>
                                                <li><a href="#">Employee attendance app</a></li>
                                                <li><a href="#">Medical app</a></li>
                                                <li><a href="#">Banking software</a></li>
                                                <li><a href="#">Smart SMS panel</a></li>
                                                <li><a href="#">Lawyer solution</a></li>
                                            </ul> -->
                                        </li>

                                        <li>
                                            <a href="#">Web & Mobile Apps</a>
                                            <!-- <ul class="dropdown-menu">
                                                <li><a href="#">E-commerce website</a></li>
                                                <li><a href="#">Grocery app</a></li>
                                                <li><a href="#">Food delivery app</a></li>
                                                <li><a href="#">OLX classified website</a></li>
                                                <li><a href="#">Taxi booking app</a></li>
                                                <li><a href="#">Laundry software</a></li>
                                                <li><a href="#">Video calling app</a></li>
                                                <li><a href="#">Social media app</a></li>
                                                <li><a href="#">TikTok video app</a></li>
                                                <li><a href="#">Dream 11</a></li>
                                                <li><a href="#">Car rental management</a></li>
                                                <li><a href="#">Community app</a></li>
                                                <li><a href="#">Digital asset selling</a></li>
                                                <li><a href="#">Dating app</a></li>
                                                <li><a href="#">Queue management system</a></li>
                                                <li><a href="#">Matrimony app</a></li>
                                                <li><a href="#">Booking app</a></li>
                                                <li><a href="#">E-learning app</a></li>
                                                <li><a href="#">Auction platform</a></li>
                                                <li><a href="#">Porter like app</a></li>
                                                <li><a href="#">On-demand service solution</a></li>
                                                <li><a href="#">Khelbro replica</a></li>
                                                <li><a href="#">Freelance-like website</a></li>
                                            </ul> -->
                                        </li>

                                        <li><a href="#">ERP Software</a></li>
                                        <li><a href="#">POS Software</a></li>
                                        <li><a href="#">Others</a></li>

                                    </ul>
                                </li>

                                <li><a href="#">Portfolio</a>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a href="#">Portfolio Classic</a>
                                            <ul class="dropdown-menu">
                                                <li><a href="frontend/portfolio_2.html">Portfolio 2</a></li>
                                                <li><a href="frontend/portfolio_3.html">Portfolio 3</a></li>
                                                <li><a href="frontend/portfolio_4.html">Portfolio 4</a></li>
                                            </ul>
                                        </li>
                                        <li>
                                            <a href="frontend/portfolio_masonry_3.html">Portfolio Masnory</a>
                                            <ul class="dropdown-menu">
                                                <li><a href="frontend/portfolio_masonry_2.html">Masonry portfolio 2</a></li>
                                                <li><a href="frontend/portfolio_masonry_3.html">Masonry portfolio 3</a></li>
                                                <li><a href="frontend/portfolio_masonry_4.html">Masonry portfolio 4</a></li>
                                            </ul>
                                        </li>

                                        <li>
                                            <a href="portfolio_single.html">Portfolio Single</a>
                                            <ul class="dropdown-menu">
                                                <li><a href="frontend/portfolio_single.html">Portfolio Single 1</a></li>
                                                <li><a href="frontend/portfolio_single_2.html">Portfolio Single 2</a></li>
                                                <li><a href="frontend/portfolio_single_3.html">Portfolio Single 3</a></li>
                                            </ul>
                                        </li>
                                    </ul>
                                </li>

                                <li><a href="<?= route_to('blog.page') ?>">Blog</a></li>

                                <li><a href="<?= route_to('contact.page') ?>">Contact</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>