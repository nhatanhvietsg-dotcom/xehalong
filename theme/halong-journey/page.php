<?php get_header(); while(have_posts()):the_post(); ?>
<section class="inner-hero"><div class="container"><?php hj_breadcrumb(); ?><h1><?php the_title(); ?></h1></div></section>
<section class="section"><div class="container editorial"><?php the_content(); if(is_page('lien-he')): get_template_part('template-parts/contact-details',null,['hotline'=>true]); ?><p><a class="btn btn-dark" href="<?php echo esc_url(hj_phone_url()); ?>"><?php echo esc_html(hj_option('hotline','Vui lòng sử dụng biểu mẫu đặt vé')); ?></a></p><a class="btn btn-gold" href="<?php echo esc_url(home_url('/dat-ve/')); ?>">Gửi yêu cầu đặt vé ↗</a><?php endif; ?></div></section>
<?php endwhile; get_footer(); ?>
