<!DOCTYPE html>
<!--[if IE 9]>    <html class="no-js lt-ie10" lang="ru-RU"> <![endif]-->
<!--[if gt IE 9]><!--> <html class="no-js" lang="ru-RU"> <!--<![endif]-->
@include('base.items.header')
@include('base.items.menu')
<link href="\resources\css\profile.css" rel="stylesheet" type="text/css">
<body id="top" class="home blog header-horizontal site-layout-full posts-list" itemtype="https://schema.org/Blog" itemscope>
<div class="whole-layout">
    <div id="preloader" class="arcs onReady">
        <div class="preload-content">
            <div class="preloader-animation">				<div class="arc">
                    <div class="arc-cube"></div>
                </div>
            </div>
            <a class="skip-preloader a13icon-cross" href="#"></a>
        </div>
    </div>
    <div class="page-background to-move"></div>
    <div id="mid" class="to-move layout-full_fixed layout-no-edge layout-fixed no-sidebars"><header class="title-bar a13-parallax outside title_bar_variant_centered title_bar_width_full has-effect" data-a13-parallax-type="bt" data-a13-parallax-speed="1"><div class="overlay-color"><div class="in"><div class="titles"><h1 class="page-title entry-title" itemprop="headline">Профиль</h1></div></div></div></header>
        <div class="content-profile-page">
            <div class="profile-user-page card">
                <div class="img-user-profile">
                    <img class="profile-bgHome" src="https://37.media.tumblr.com/88cbce9265c55a70a753beb0d6ecc2cd/tumblr_n8gxzn78qH1st5lhmo1_1280.jpg" />
                    <a href="{{route('update_image')}}"><img class="avtr" src="{{$mass['image']}}" alt="jofpin"/></a>
                </div>
                <div class="user-profile-data">
                    <h1>{{$mass['login']}}</h1>
                    <p>{{$mass['fio']}}</p>
                </div>
                <div class="description-profile">Аккаунт создан: {{$mass['create']}} | {{$mass['post']}} <a href="https://twitter.com/bullgit" title="bullgit"></a></div>
                <ul class="data-user">
                    <li><a href="{{route('all_message')}}"><strong>{{$mass['messages']}}</strong><span>Запросов</span></a></li>
                    <li><a><strong>{{$mass['answer']}}</strong><span>Получено ответов</span></a></li>
                    <li><a><strong>{{$mass['equipment']}}</strong><span>Закреплено оборудования</span></a></li>
                </ul>
            </div>
        </div>
        <article id="content" class="clearfix">
            <div class="content-limiter">
                <div id="col-mask">
                    <div class="content-box lazy-load-on">
                        <div class="bricks-frame posts-bricks posts-bricks-1  posts_vertical_centered posts-columns-3"><div class="posts-grid-container" data-lazy-load="1" data-lazy-load-mode="button" data-margin="20"><div class="grid-master"></div>
                                <div class="content-profile-page">
                                    <div class="bricks-frame posts-bricks posts-bricks-1  posts_vertical_centered posts-columns-3"><div class="posts-grid-container" data-lazy-load="1" data-lazy-load-mode="button" data-margin="20"><div class="grid-master"></div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div></div></div>
        </article>

    </div><!-- #mid -->
    @include('base.items.footer')
    <div id="content-overlay" class="to-move"></div>

</div><!-- .whole-layout -->
<style id='a13-posts-grid-1-inline-css' type='text/css'>
    .posts-bricks-1{max-width:1920px}.posts-bricks-1 .posts-grid-container{margin-right:-20px}.rtl .posts-bricks-1 .posts-grid-container{margin-right:0;margin-left:-20px}.posts-bricks-1 .layout-fitRows .archive-item,.posts-bricks-1 .layout-masonry .archive-item{margin-bottom:20px}.posts-bricks-1.posts-columns-4 .archive-item,.posts-bricks-1.posts-columns-4 .grid-master{width:calc(25% - 20px)}.posts-bricks-1.posts-columns-4 .archive-item.w2{width:calc(50% - 20px)}.posts-bricks-1.posts-columns-4 .archive-item.w3{width:calc(75% - 20px)}.posts-bricks-1.posts-columns-3 .archive-item,.posts-bricks-1.posts-columns-3 .grid-master{width:calc(33.3333333% - 20px)}.posts-bricks-1.posts-columns-3 .archive-item.w2{width:calc(66.6666666% - 20px)}.posts-bricks-1.posts-columns-2 .archive-item,.posts-bricks-1.posts-columns-2 .grid-master{width:calc(50% - 20px)}.posts-bricks-1.posts-columns-1 .grid-master,.posts-bricks-1.posts-columns-1 .archive-item,.posts-bricks-1.posts-columns-2 .archive-item.w2,.posts-bricks-1.posts-columns-2 .archive-item.w3,.posts-bricks-1.posts-columns-2 .archive-item.w4,.posts-bricks-1.posts-columns-3 .archive-item.w3,.posts-bricks-1.posts-columns-3 .archive-item.w4,.posts-bricks-1.posts-columns-4 .archive-item.w4{width:calc(100% - 20px)}@media only screen and (max-width:1600px){.header-vertical .with-sidebar .posts-bricks-1.posts-columns-4 .archive-item,.header-vertical .with-sidebar .posts-bricks-1.posts-columns-4 .grid-master{width:calc(33.3333333% - 20px)}.header-vertical .with-sidebar .posts-bricks-1.posts-columns-4 .archive-item.w2{width:calc(66.6666666% - 20px)}.header-vertical .with-sidebar .posts-bricks-1.posts-columns-4 .archive-item.w3{width:calc(100% - 20px)}}@media only screen and (max-width:1279px){.posts-bricks-1.posts-columns-4 .archive-item,.posts-bricks-1.posts-columns-4 .grid-master{width:calc(33.3333333% - 20px)}.posts-bricks-1.posts-columns-4 .archive-item.w2{width:calc(66.6666666% - 20px)}.posts-bricks-1.posts-columns-4 .archive-item.w3{width:calc(100% - 20px)}.header-vertical .layout-fluid.with-sidebar .posts-bricks-1.posts-columns-4 .grid-master,.header-vertical .layout-fluid.with-sidebar .posts-bricks-1.posts-columns-4 .archive-item,.header-vertical .layout-fluid.with-sidebar .posts-bricks-1.posts-columns-4 .archive-item.w2,.header-vertical .layout-fluid.with-sidebar .posts-bricks-1.posts-columns-3 .grid-master,.header-vertical .layout-fluid.with-sidebar .posts-bricks-1.posts-columns-3 .archive-item{width:calc(50% - 20px)}.header-vertical .layout-fluid.with-sidebar .posts-columns-4 .archive-item.w3,.header-vertical .layout-fluid.with-sidebar .posts-columns-3 .archive-item.w2{width:calc(100% - 20px)}.header-vertical .with-sidebar .posts-bricks-1.posts-columns-4 .grid-master,.header-vertical .with-sidebar .posts-bricks-1.posts-columns-4 .archive-item,.header-vertical .with-sidebar .posts-bricks-1.posts-columns-4 .archive-item.w2,.header-vertical .with-sidebar .posts-bricks-1.posts-columns-3 .grid-master,.header-vertical .with-sidebar .posts-bricks-1.posts-columns-3 .archive-item{width:calc(50% - 20px)}.header-vertical .with-sidebar .posts-bricks-1.posts-columns-4 .archive-item.w3,.header-vertical .with-sidebar .posts-bricks-1.posts-columns-3 .archive-item.w2{width:calc(100% - 20px)}}@media only screen and (max-width:800px){#mid .posts-bricks-1.posts-columns-4 .archive-item,#mid .posts-bricks-1.posts-columns-4 .grid-master,#mid .posts-bricks-1.posts-columns-4 .archive-item.w2,#mid .posts-bricks-1.posts-columns-3 .archive-item,#mid .posts-bricks-1.posts-columns-3 .grid-master{width:calc(50% - 20px)}#mid .posts-bricks-1.posts-columns-4 .archive-item.w3,#mid .posts-bricks-1.posts-columns-3 .archive-item.w2{width:calc(100% - 20px)}}@media only screen and (max-width:480px){.posts-bricks-1 .posts-grid-container{margin-right:0}.rtl .posts-bricks-1 .posts-grid-container{margin-left:0}#mid .posts-bricks-1.posts-columns-4 .grid-master,#mid .posts-bricks-1.posts-columns-4 .archive-item,#mid .posts-bricks-1.posts-columns-4 .archive-item.w2,#mid .posts-bricks-1.posts-columns-4 .archive-item.w3,#mid .posts-bricks-1.posts-columns-4 .archive-item.w4,#mid .posts-bricks-1.posts-columns-3 .grid-master,#mid .posts-bricks-1.posts-columns-3 .archive-item,#mid .posts-bricks-1.posts-columns-3 .archive-item.w2,#mid .posts-bricks-1.posts-columns-3 .archive-item.w3,#mid .posts-bricks-1.posts-columns-2 .grid-master,#mid .posts-bricks-1.posts-columns-2 .archive-item,#mid .posts-bricks-1.posts-columns-2 .archive-item.w2,#mid .posts-bricks-1.posts-columns-1 .grid-master,#mid .posts-bricks-1.posts-columns-1 .archive-item{width:100%}}.posts-list .layout-full.with-sidebar .content-box,.posts-list .layout-full_fixed.with-sidebar .content-box,.posts-list .layout-full_padding.with-sidebar .content-box{margin-left:20px;width:calc(75% - 20px)}.posts-list .layout-full.right-sidebar .content-box,.posts-list .layout-full_fixed.right-sidebar .content-box,.posts-list .layout-full_padding.right-sidebar .content-box{margin-left:0;margin-right:20px}@media only screen and (min-width:1560px){.posts-list .layout-full.with-sidebar .content-box{width:calc(100% - 320px - 20px)}}@media only screen and (min-width:1640px){.posts-list .layout-full_padding.with-sidebar .content-box{width:calc(100% - 320px - 20px)}}@media only screen and (max-width:1400px) and (min-width:1025px){.posts-list .layout-full_padding.with-sidebar .content-box{width:calc(70% - 20px)}}@media only screen and (max-width:1320px) and (min-width:1025px){.posts-list .layout-full.with-sidebar .content-box{width:calc(70% - 20px)}}@media only screen and (max-width:1024px){.posts-list .layout-full.with-sidebar .content-box,.posts-list .layout-full_fixed.with-sidebar .content-box,.posts-list .layout-full_padding.with-sidebar .content-box{width:calc(70% - 20px)}}@media only screen and (max-width:768px){.posts-list .layout-full.with-sidebar .content-box,.posts-list .layout-full_fixed.with-sidebar .content-box,.posts-list .layout-full_padding.with-sidebar .content-box{width:auto;margin-left:0;margin-right:0}}
</style>
<script type="text/javascript" id="apollo13framework-plugins-js-extra">
    /* <![CDATA[ */
    var ApolloParams = {"ajaxurl":"http:\/\/helper.view\/wp-admin\/admin-ajax.php","site_url":"http:\/\/helper.view\/","defimgurl":"http:\/\/helper.view\/wp-content\/themes\/rife-free\/images\/holders\/photo.png","options_name":"apollo13_option_rife","load_more":"\u0417\u0430\u0433\u0440\u0443\u0437\u0438\u0442\u044c \u0435\u0449\u0435","loading_items":"\u0417\u0430\u0433\u0440\u0443\u0437\u043a\u0430 \u0441\u043b\u0435\u0434\u0443\u044e\u0449\u0438\u0445 \u044d\u043b\u0435\u043c\u0435\u043d\u0442\u043e\u0432","anchors_in_bar":"1","scroll_to_anchor":"1","writing_effect_mobile":"","writing_effect_speed":"10","hide_content_under_header":"off","default_header_variant":"normal","header_sticky_top_bar":"","header_color_variants":"sticky","show_header_at":"","header_normal_social_colors":"color|black_hover||_hover","header_light_social_colors":"|_hover||_hover","header_dark_social_colors":"|_hover||_hover","header_sticky_social_colors":"semi-transparent|color_hover||_hover","close_mobile_menu_on_click":"1","menu_overlay_on_click":"","allow_mobile_menu":"1","submenu_opener":"fa-angle-down","submenu_closer":"fa-angle-up","submenu_third_lvl_opener":"fa-angle-right","submenu_third_lvl_closer":"fa-angle-left","posts_layout_mode":"packery","products_brick_margin":"0","products_layout_mode":"packery","albums_list_layout_mode":"packery","album_bricks_thumb_video":"","works_list_layout_mode":"packery","work_bricks_thumb_video":"","people_list_layout_mode":"fitRows","lg_lightbox_share":"1","lg_lightbox_controls":"1","lg_lightbox_download":"","lg_lightbox_counter":"1","lg_lightbox_thumbnail":"1","lg_lightbox_show_thumbs":"","lg_lightbox_autoplay":"1","lg_lightbox_autoplay_open":"","lg_lightbox_progressbar":"1","lg_lightbox_full_screen":"1","lg_lightbox_zoom":"1","lg_lightbox_mode":"lg-slide","lg_lightbox_speed":"600","lg_lightbox_preload":"1","lg_lightbox_hide_delay":"2000","lg_lightbox_autoplay_pause":"5000","lightbox_single_post":""};
    /* ]]> */
</script>
<script type="text/javascript" src="http://helper.view/wp-content/themes/rife-free/js/helpers.min.js?ver=2.4.18" id="apollo13framework-plugins-js"></script>
<script type="text/javascript" src="http://helper.view/wp-content/themes/rife-free/js/jquery.fitvids.min.js?ver=1.1" id="jquery-fitvids-js"></script>
<script type="text/javascript" src="http://helper.view/wp-content/themes/rife-free/js/jquery.fittext.min.js?ver=1.2" id="jquery-fittext-js"></script>
<script type="text/javascript" src="http://helper.view/wp-content/themes/rife-free/js/jquery.slides.min.js?ver=3.0.4" id="jquery-slides-js"></script>
<script type="text/javascript" src="http://helper.view/wp-content/themes/rife-free/js/jquery.sticky-kit.min.js?ver=1.1.2" id="jquery-sticky-kit-js"></script>
<script type="text/javascript" src="http://helper.view/wp-content/themes/rife-free/js/jquery.mousewheel.min.js?ver=3.1.13" id="jquery-mousewheel-js"></script>
<script type="text/javascript" src="http://helper.view/wp-content/themes/rife-free/js/typed.min.js?ver=1.1.4" id="jquery-typed-js"></script>
<script type="text/javascript" src="http://helper.view/wp-content/themes/rife-free/js/isotope.pkgd.min.js?ver=3.0.6" id="apollo13framework-isotope-js"></script>
<script type="text/javascript" src="http://helper.view/wp-content/themes/rife-free/js/light-gallery/js/lightgallery-all.min.js?ver=1.9.0" id="jquery-lightgallery-js"></script>
<script type="text/javascript" src="http://helper.view/wp-content/themes/rife-free/js/script.min.js?ver=2.4.18" id="apollo13framework-scripts-js"></script>
</body>
</html>
