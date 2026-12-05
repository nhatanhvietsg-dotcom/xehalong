<?php get_header(); while(have_posts()){the_post(); echo hj_render_home(get_the_content());} get_footer();
