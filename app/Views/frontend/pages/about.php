<?php $this->extend('frontend/layouts/app'); ?>
<?php $this->section('content'); ?>


<section class="wrapper">
    <section class="page_head">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="page_title">
                        <h2>About Us</h2>
                    </div>
                    <nav id="breadcrumbs">
                        <ul>
                            <li><a href="<?= route_to('home.page') ?>">Home</a>/</li>
                            <li>Pages</li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <section class="content about">
        <div class="container">
            <div class="row sub_content">
                <div class="who">
                    <div class="col-lg-6 col-sm-6">
                        <div class="img-about">
                            <div id="slider" class="swipe">
                                <ul class="swipe-wrap">
                                    <li><img src="frontend/images/about/1.png" alt="" /></li>
                                    <li><img src="frontend/images/about/2.png" alt="" /></li>
                                    <li><img src="frontend/images/about/3.png" alt="" /></li>
                                </ul>
                                <div class="swipe-navi">
                                    <div class="swipe-left" onclick="mySwipe.prev()"><i class="fa fa-chevron-left"></i></div>
                                    <div class="swipe-right" onclick="mySwipe.next()"><i class="fa fa-chevron-right"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 col-sm-6">
                        <div class="dividerHeading">
                            <h4><span>Welcome to <a href="#">Robo Soft BD</a></span></h4>
                        </div>
                        <p>Veos qui ratione voluptatem sequi nesciunt. Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit, sed quia non numquam eius modi tempora incidunt ut labore et dolore magnam aliquam quaerat voluptatem. Ut enim ad minima veniam, quis nostrum. </p>

                        <p>Donec rutrum erat non arcu gravida porttitor. Nunc et magna nisi. Lore aliquam at erat in lorem purus aliquet mollis. Fusce elementum velit vel dolor iaculis egestas. Maecenas ut nulla quis eros scelerisque posuere vel vitae nibh eros scelerisque posuere vel. </p>

                        <p>Maecenas ut nulla quis eros scelerisque posuere vel vitae nibh. Proin id condimentum sem. Morb vitae dui in magna vestibulum suscipit vitae vel nunc. Integer ut risus nulla. malesuada tortor, nec scelerisque lorem mat.</p>
                    </div>
                </div>
            </div>

            <div class="row sub_content">
                <div class="col-lg-6 col-sm-6">
                    <div class="velocity-tab">
                        <div class="dividerHeading">
                            <h4><span>Tabs Content</span></h4>
                        </div>
                        <ul class="nav nav-tabs">
                            <li class="active"><a href="#Popular" data-toggle="tab">Popular</a></li>
                            <li class=""><a href="#Recent" data-toggle="tab">Recent</a></li>
                            <li class=""><a href="#Comment" data-toggle="tab">Comment</a></li>
                        </ul>

                        <div class="tab-content clearfix">
                            <div class="tab-pane fade active in" id="Popular">
                                <ul class="recent_tab_list">
                                    <li>
                                        <span><a href="#"><img src="frontend/images/content/recent_1.png" alt="" /></a></span>
                                        <a href="#">Publishing packag esanse web page editos</a>
                                        <i>October 09, 2015</i>
                                    </li>
                                    <li>
                                        <span><a href="#"><img src="frontend/images/content/recent_2.png" alt="" /></a></span>
                                        <a href="#">Sublishing packag esanse web page editos</a>
                                        <i>October 08, 2015</i>
                                    </li>
                                    <li class="last">
                                        <span><a href="#"><img src="frontend/images/content/recent_3.png" alt="" /></a></span>
                                        <a href="#">Mublishing packag esanse web page editos</a>
                                        <i>October 07, 2015</i>
                                    </li>
                                </ul>
                            </div>
                            <div class="tab-pane fade" id="Recent">
                                <ul class="recent_tab_list">
                                    <li>
                                        <span><a href="#"><img src="frontend/images/content/recent_4.png" alt="" /></a></span>
                                        <a href="#">Various versions has evolved over the years</a>
                                        <i>October 18, 2015</i>
                                    </li>
                                    <li>
                                        <span><a href="#"><img src="frontend/images/content/recent_5.png" alt="" /></a></span>
                                        <a href="#">Rarious versions has evolve over the years</a>
                                        <i>October 17, 2015</i>
                                    </li>
                                    <li class="last">
                                        <span><a href="#"><img src="frontend/images/content/recent_6.png" alt="" /></a></span>
                                        <a href="#">Marious versions has evolven over the years</a>
                                        <i>October 16, 2015</i>
                                    </li>
                                </ul>
                            </div>
                            <div class="tab-pane fade" id="Comment">
                                <ul class="comments">
                                    <li class="comments_list clearfix">
                                        <a class="post-thumbnail" href="#"><img width="60" height="60" src="images/content/recent_3.png" alt="#"></a>
                                        <p><strong><a href="#">Prambose</a> <i>says: </i> </strong> Morbi augue velit, tempus mattis dignissim nec, porta sed risus. Donec eget magna eu lorem tristique pellentesque eget eu dui. Fusce lacinia tempor malesuada.</p>
                                    </li>
                                    <li class="comments_list clearfix">
                                        <a class="post-thumbnail" href="#"><img width="60" height="60" src="images/content/recent_1.png" alt="#"></a>
                                        <p><strong><a href="#">Makaroni</a> <i>says: </i> </strong> Tempus mattis dignissim nec, porta sed risus. Donec eget magna eu lorem tristique pellentesque eget eu dui. Fusce lacinia tempor malesuada.</p>
                                    </li>
                                    <li class="comments_list clearfix">
                                        <a class="post-thumbnail" href="#"><img width="60" height="60" src="images/content/recent_2.png" alt="#"></a>
                                        <p><strong><a href="#">Prambanan</a> <i>says: </i> </strong> Donec convallis, metus nec tempus aliquet, nunc metus adipiscing leo, a lobortis nisi dui ut odio. Nullam ultrices, eros accumsan vulputate faucibus, turpis tortor.</p>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TESTIMONIALS -->
                <div class="col-lg-6 col-sm-6">
                    <div class="dividerHeading">
                        <h4><span>Our Crazy Skills</span></h4>
                    </div>
                    <p>Donec rutrum erat non arcu gravida porttitor. Nunc et magna nisi. Lore aliquam at erat in lorem purus aliquet mollis. Fusce elementum velit vel dolor iaculis egestas.</p>
                    <ul class="progress-skill-bar">
                        <li>
                            <span class="lable">70%</span>
                            <div class="progress_skill">
                                <div class="bar" data-value="70" role="progressbar" data-height="100">
                                    HTML
                                </div>
                            </div>
                        </li>
                        <li>
                            <span class="lable">80%</span>
                            <div class="progress_skill">
                                <div class="bar" data-value="80" role="progressbar" data-height="100">
                                    CSS
                                </div>
                            </div>
                        </li>
                        <li>
                            <span class="lable">90%</span>
                            <div class="progress_skill">
                                <div class="bar" data-value="90" role="progressbar" data-height="100">
                                    JavaScript
                                </div>
                            </div>
                        </li>
                        <li>
                            <span class="lable">80%</span>
                            <div class="progress_skill">
                                <div class="bar" data-value="80" role="progressbar" data-height="100">
                                    MySQL
                                </div>
                            </div>
                        </li>
                        <li>
                            <span class="lable">70%</span>
                            <div class="progress_skill">
                                <div class="bar" data-value="70" role="progressbar" data-height="100">
                                    PHP
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="row sub_content">
                <div class="col-lg-6 col-md-6 col-sm-6">
                    <div class="dividerHeading">
                        <h4><span>Why Choose Us?</span></h4>

                    </div>
                    <ul class="list_style circle">
                        <li><a href="#"> Donec convallis, metus nec tempus aliquet</a></li>
                        <li><a href="#"> Aenean commodo ligula eget dolor</a></li>
                        <li><a href="#"> Cum sociis natoque penatibus mag dis parturient</a></li>
                        <li><a href="#"> Lorem ipsum dolor sit amet cons adipiscing</a></li>
                        <li><a href="#"> Accumsan vulputate faucibus turpis tortor dictum</a></li>
                        <li><a href="#"> Nullam ultrices eros accumsan vulputate faucibus</a></li>
                        <li><a href="#"> Nunc aliquet tincidunt metus sit amet</a></li>
                    </ul>
                </div>

                <!-- TESTIMONIALS -->
                <div class="col-lg-6 col-md-6 col-sm-6">
                    <div class="dividerHeading">
                        <h4><span>What Client's Say</span></h4>

                    </div>
                    <div id="testimonial-carousel" class="testimonial carousel slide">
                        <div class="carousel-inner">
                            <div class="active item">
                                <div class="testimonial-item">
                                    <div class="icon"><i class="fa fa-quote-right"></i></div>
                                    <blockquote>
                                        <p>Donec convallis, metus nec tempus aliquet, nunc metus adipiscing leo, a lobortis nisi dui ut odio. Nullam ultrices, eros accumsan vulputate faucibus, turpis tortor dictum.</p>
                                    </blockquote>
                                    <div class="icon-tr"></div>
                                    <div class="testimonial-review">
                                        <img src="frontend/images/testimonials/1.png" alt="testimoni">
                                        <h1>Jonathan Dower,<small>Company Inc.</small></h1>
                                    </div>
                                </div>
                            </div>

                            <div class="item">
                                <div class="testimonial-item">
                                    <div class="icon"><i class="fa fa-quote-right"></i></div>
                                    <blockquote>
                                        <p>Nunc aliquet tincidunt metus, sit amet mattis lectus sodales ac. Suspendisse rhoncus dictum eros, ut egestas eros luctus eget. Nam nibh sem, mattis et feugiat ut, porttitor nec risus.</p>
                                    </blockquote>
                                    <div class="icon-tr"></div>
                                    <div class="testimonial-review">
                                        <img src="frontend/images/testimonials/2.png" alt="testimoni">
                                        <h1>Jonathan Dower<small>Leopard</small></h1>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="testimonial-buttons"><a href="#testimonial-carousel" data-slide="prev"><i class="fa fa-chevron-left"></i></a>&#32;
                            <a href="#testimonial-carousel" data-slide="next"><i class="fa fa-chevron-right"></i></a>
                        </div>
                    </div>
                </div><!-- TESTIMONIALS END -->
            </div>

            <div class="row  sub_content">
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="dividerHeading">
                        <h4><span>Meet the Team</span></h4>

                    </div>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-6">
                    <div class="our-team">
                        <div class="pic">
                            <img src="frontend/images/teams/1.png" alt="profile img">
                            <div class="social_media_team">
                                <ul class="team_social">
                                    <li><a class="fb" href="#." data-placement="top" data-toggle="tooltip" title="Facbook"><i class="fa fa-facebook"></i></a></li>
                                    <li><a class="twtr" href="#." data-placement="top" data-toggle="tooltip" title="Twitter"><i class="fa fa-twitter"></i></a></li>
                                    <li><a class="gmail" href="#." data-placement="top" data-toggle="tooltip" title="Google"><i class="fa fa-google-plus"></i></a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="team_prof">
                            <h3 class="post-title">kristiana<small>Web Developer</small></h3>
                            <p class="description">Phasellus ac libero ac tellus pellentesque semper. Sed ac felis. Sed commo, magnase quis lacinia ornare, quam ante aliqua nisi, eu iaculis leo purus venenatis scelerisque. </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-6">
                    <div class="our-team">
                        <div class="pic">
                            <img src="frontend/images/teams/2.png" alt="profile img">
                            <div class="social_media_team">
                                <ul class="team_social">
                                    <li><a class="fb" href="#." data-placement="top" data-toggle="tooltip" title="Facbook"><i class="fa fa-facebook"></i></a></li>
                                    <li><a class="twtr" href="#." data-placement="top" data-toggle="tooltip" title="Twitter"><i class="fa fa-twitter"></i></a></li>
                                    <li><a class="gmail" href="#." data-placement="top" data-toggle="tooltip" title="Google"><i class="fa fa-google-plus"></i></a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="team_prof">
                            <h3 class="post-title">williamson<small>Web Developer</small></h3>
                            <p class="description">Phasellus ac libero ac tellus pellentesque semper. Sed ac felis. Sed commo, magnase quis lacinia ornare, quam ante aliqua nisi, eu iaculis leo purus venenatis scelerisque. </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-6">
                    <div class="our-team">
                        <div class="pic">
                            <img src="frontend/images/teams/3.png" alt="profile img">
                            <div class="social_media_team">
                                <ul class="team_social">
                                    <li><a class="fb" href="#." data-placement="top" data-toggle="tooltip" title="Facbook"><i class="fa fa-facebook"></i></a></li>
                                    <li><a class="twtr" href="#." data-placement="top" data-toggle="tooltip" title="Twitter"><i class="fa fa-twitter"></i></a></li>
                                    <li><a class="gmail" href="#." data-placement="top" data-toggle="tooltip" title="Google"><i class="fa fa-google-plus"></i></a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="team_prof">
                            <h3 class="post-title">miranda joy<small>Web Desginer</small></h3>
                            <p class="description">Phasellus ac libero ac tellus pellentesque semper. Sed ac felis. Sed commo, magnase quis lacinia ornare, quam ante aliqua nisi, eu iaculis leo purus venenatis scelerisque. </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-6">
                    <div class="our-team">
                        <div class="pic">
                            <img src="frontend/images/teams/4.png" alt="profile img">
                            <div class="social_media_team">
                                <ul class="team_social">
                                    <li><a class="fb" href="#." data-placement="top" data-toggle="tooltip" title="Facbook"><i class="fa fa-facebook"></i></a></li>
                                    <li><a class="twtr" href="#." data-placement="top" data-toggle="tooltip" title="Twitter"><i class="fa fa-twitter"></i></a></li>
                                    <li><a class="gmail" href="#." data-placement="top" data-toggle="tooltip" title="Google"><i class="fa fa-google-plus"></i></a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="team_prof">
                            <h3 class="post-title">steve thomas<small>Web Developer</small></h3>
                            <p class="description">Phasellus ac libero ac tellus pellentesque semper. Sed ac felis. Sed commo, magnase quis lacinia ornare, quam ante aliqua nisi, eu iaculis leo purus venenatis scelerisque. </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</section>

<?php $this->endSection(); ?>