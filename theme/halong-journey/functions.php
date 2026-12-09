<?php
if (!defined('ABSPATH')) exit;
require_once __DIR__.'/inc/cms.php';
require_once __DIR__.'/inc/bookings.php';
require_once __DIR__.'/inc/presentation.php';
require_once __DIR__.'/inc/seo.php';
require_once __DIR__.'/inc/policies.php';
add_action('after_setup_theme', function(){
 add_theme_support('custom-logo',['height'=>80,'width'=>80,'flex-height'=>true,'flex-width'=>true]); add_theme_support('title-tag'); add_theme_support('post-thumbnails'); add_theme_support('html5',['search-form','gallery','caption','style','script']);
 register_nav_menus(['primary'=>'Điều hướng chính']);
});
add_action('wp_enqueue_scripts',function(){
 wp_enqueue_style('hj-main',get_theme_file_uri('/assets/css/main.css'),[],filemtime(__DIR__.'/assets/css/main.css'));
 wp_enqueue_style('hj-service',get_theme_file_uri('/assets/css/service.css'),['hj-main'],filemtime(__DIR__.'/assets/css/service.css'));
 wp_enqueue_style('hj-brand',get_theme_file_uri('/assets/css/brand.css'),['hj-service'],filemtime(__DIR__.'/assets/css/brand.css'));
 wp_enqueue_style('hj-fonts',get_theme_file_uri('/assets/css/fonts.css'),[],'1.0');
 wp_enqueue_script('hj-main',get_theme_file_uri('/assets/js/main.js'),[],filemtime(__DIR__.'/assets/js/main.js'),true);
 wp_localize_script('hj-main','HJ',['endpoint'=>rest_url('halong/v1/bookings'),'nonce'=>wp_create_nonce('hj_booking'),'routes'=>hj_routes_data(),'today'=>(new DateTimeImmutable('now',new DateTimeZone('Asia/Ho_Chi_Minh')))->format('Y-m-d')]);
});
add_action('wp_head',function(){
 echo '<style>:root{--hero-image:url("'.esc_url(hj_asset('vehicle')).'")}</style>';
 if(is_front_page()) echo '<link rel="preload" as="image" href="'.esc_url(hj_asset('vehicle')).'" fetchpriority="high">';
 $desc=hj_description();
 echo '<meta name="description" content="'.esc_attr($desc).'">';
 {
 echo '<meta property="og:title" content="'.esc_attr(wp_get_document_title()).'"><meta property="og:description" content="'.esc_attr($desc).'"><meta property="og:image" content="'.esc_url(hj_asset('vehicle')).'">';
 if(is_singular()) echo '<meta property="og:url" content="'.esc_url(get_permalink()).'">';
 }
});
add_filter('wp_robots',function($robots){if(wp_get_environment_type()!=='production'||hj_option('rights_confirmed')!=='yes'||is_page('cam-on')){$robots['noindex']=true;$robots['nofollow']=true;}return $robots;});
add_action('send_headers',function(){header('X-Content-Type-Options: nosniff');header('Referrer-Policy: strict-origin-when-cross-origin');if(is_page('dat-ve'))nocache_headers();});

add_action('wp_head',function(){foreach(['font-0.woff2','font-3.woff2'] as $font)echo '<link rel="preload" as="font" type="font/woff2" crossorigin href="'.esc_url(get_theme_file_uri('/assets/fonts/'.$font)).'">';},1);
add_filter('rank_math/frontend/description',function($description){$custom=is_singular()?get_post_meta(get_queried_object_id(),'_hj_seo_description',true):'';return $custom?:($description?:'HẠ LONG STAR — Tuyến Limousine Hà Nội, Hạ Long, Nội Bài. Gửi yêu cầu để nhân viên liên hệ xác nhận.');});

// The theme owns the description tag; keep a single tag when Rank Math is enabled.
add_filter('rank_math/frontend/description','__return_empty_string',999);

// The approved site content is Vietnamese, including clean WordPress installs without a language pack.
add_filter('language_attributes',function($attributes){return preg_replace('/lang="[^"]*"/','lang="vi"',$attributes);});

add_filter('pre_get_document_title',function($title){if(is_singular()){$id=get_queried_object_id();$custom=get_post_meta($id,'_hj_seo_title',true)?:get_post_meta($id,'rank_math_title',true);if($custom)return hj_expand_seo($custom,$id);}if(is_front_page())return 'Xe Limousine Hà Nội – Hạ Long | Hạ Long Star Limousine';if(is_post_type_archive('route'))return 'Tuyến xe & Giá vé Limousine Hà Nội, Hạ Long, Nội Bài';return $title;});

// Native metadata is the single frontend provider; Rank Math remains available for editing and sitemaps.
add_filter('rank_math/frontend/disable_integration','__return_true');
remove_action('wp_head','rel_canonical');
add_action('wp_head',function(){
 if(is_404()||is_search())return;
 $canonical=is_singular()?get_permalink():get_pagenum_link(max(1,(int)get_query_var('paged')));
 echo '<link rel="canonical" href="'.esc_url($canonical).'">';
 if(!is_singular())echo '<meta property="og:url" content="'.esc_url($canonical).'">';
 echo '<meta property="og:type" content="'.(is_singular('post')?'article':'website').'">';
});
