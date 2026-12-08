<?php
if (!defined('ABSPATH')) exit;
function hj_phone_url(){return hj_option('hotline')?'tel:'.preg_replace('/[^+0-9]/','',hj_option('hotline')):home_url('/lien-he/');}
function hj_brand(){
 $logo=(int)get_theme_mod('custom_logo');
 if($logo)echo wp_get_attachment_image($logo,'thumbnail',false,['class'=>'site-logo','alt'=>'Logo Hạ Long Star','loading'=>'eager']);
 else echo '<img class="site-logo" width="512" height="512" src="'.esc_url(get_theme_file_uri('/assets/images/ha-long-star-logo.webp')).'" alt="Logo Hạ Long Star">';
 echo '<div><strong>'.esc_html(hj_option('brand','HẠ LONG STAR')).'</strong><small>LIMOUSINE</small></div>';
}
function hj_asset($key){$id=absint(hj_option($key));return $id&&wp_attachment_is_image($id)?wp_get_attachment_image_url($id,'full'):get_theme_file_uri('/assets/images/'.$key.'.webp');}
function hj_routes_data(){
 $data=[];foreach(get_posts(['post_type'=>'route','posts_per_page'=>100,'orderby'=>['menu_order'=>'ASC','ID'=>'ASC']]) as $p){$meta=fn($k)=>get_post_meta($p->ID,'_hj_'.$k,true);$data[]=['id'=>$p->ID,'slug'=>$p->post_name,'url'=>get_permalink($p),'from'=>$meta('origin'),'to'=>$meta('destination'),'name'=>$p->post_title,'desc'=>$p->post_excerpt,'duration'=>$meta('duration')?:'Cần xác nhận','price'=>$meta('price')?:'Cần xác nhận','frequency'=>$meta('frequency')?:'Nhân viên xác nhận','vehicle'=>$meta('vehicle')?:'Cần xác nhận','img'=>get_the_post_thumbnail_url($p,'large')?:hj_asset('hero'),'alt'=>get_post_meta(get_post_thumbnail_id($p),'_wp_attachment_image_alt',true)?:$p->post_title];}return $data;
}
function hj_render_home($content){
 $content=preg_replace_callback('/\{\{asset:(\w+)\}\}/',fn($m)=>esc_url(hj_asset($m[1])),$content);
 $content=str_replace(['{{phone_url}}','{{hotline}}'],[esc_url(hj_phone_url()),esc_html(hj_option('hotline','Liên hệ đặt vé'))],$content);
 // Media rendered through WP generates native dimensions, srcset and responsive sizes.
 $content=preg_replace_callback('/<img([^>]*?)src="([^"]+)"([^>]*)>/',function($m){$id=attachment_url_to_postid(html_entity_decode($m[2]));if(!$id)return str_replace('<img','<img width="1600" height="1100"',$m[0]);preg_match('/alt="([^"]*)"/',$m[0],$a);return wp_get_attachment_image($id,'large',false,['loading'=>'lazy','alt'=>$a[1]??'','sizes'=>'(max-width: 850px) 100vw, 50vw']);},$content);
 return do_shortcode($content);
}
function hj_route_showcase(){
 $routes=hj_routes_data();if(!$routes){echo '<p>Thông tin tuyến đang được cập nhật.</p>';return;}
 get_template_part('template-parts/route-showcase',null,['routes'=>$routes]);
 hj_route_comparison($routes);
}
function hj_route_comparison($routes=null){get_template_part('template-parts/route-comparison',null,['routes'=>$routes??hj_routes_data()]);}
add_shortcode('hj_service_facts',function(){ob_start(); ?>
<dl class="hero-facts"><div><dt>Tuyến xe</dt><dd>Hà Nội ↔ Hạ Long</dd></div><div><dt>Thời gian tham khảo</dt><dd><?php echo esc_html(hj_option('hero_duration','Nhân viên xác nhận')); ?></dd></div><div><dt>Giá vé tham khảo</dt><dd><?php echo esc_html(hj_option('hero_price','Nhân viên xác nhận')); ?></dd></div><div><dt>Hotline</dt><dd><a href="<?php echo esc_url(hj_phone_url()); ?>"><?php echo esc_html(hj_option('hotline','Liên hệ đặt vé')); ?></a></dd></div></dl>
<?php return ob_get_clean();});
add_shortcode('hj_routes',function(){ob_start();hj_route_showcase();return ob_get_clean();});
function hj_journal(){echo '<div class="blog-grid">';foreach(get_posts(['posts_per_page'=>3]) as $post){echo '<a class="blog-item reveal" href="'.esc_url(get_permalink($post)).'"><div class="blog-photo">';if(has_post_thumbnail($post))echo get_the_post_thumbnail($post,'large',['loading'=>'lazy']);else echo '<img loading="lazy" width="640" height="400" src="'.esc_url(hj_asset('destination')).'" alt="Hoàng hôn trên Vịnh Hạ Long">';echo '</div><small>THÔNG TIN TUYẾN XE · ĐẶT VÉ</small><h3>'.esc_html($post->post_title).'</h3><p>'.esc_html(get_the_excerpt($post)).'</p></a>';}echo '</div>';}
add_shortcode('hj_journal',function(){ob_start();hj_journal();return ob_get_clean();});
function hj_breadcrumb(){echo '<nav class="breadcrumbs" aria-label="Breadcrumb"><a href="'.esc_url(home_url('/')).'">Trang chủ</a> / ';if(is_singular('route'))echo '<a href="'.esc_url(home_url('/tuyen-xe/')).'">Tuyến xe</a> / ';echo esc_html(is_archive()?post_type_archive_title('',false):get_the_title()).'</nav>';}
add_action('wp_head',function(){
 if(!is_singular()||is_front_page())return;
 $id=get_queried_object_id();$items=[['@type'=>'ListItem','position'=>1,'name'=>'Trang chủ','item'=>home_url('/')]];
 if(is_singular('route'))$items[]=['@type'=>'ListItem','position'=>2,'name'=>'Tuyến xe & Giá vé','item'=>home_url('/tuyen-xe/')];
 if(is_singular('post'))$items[]=['@type'=>'ListItem','position'=>2,'name'=>'Cẩm nang di chuyển','item'=>home_url('/cam-nang/')];
 $items[]=['@type'=>'ListItem','position'=>count($items)+1,'name'=>get_the_title($id),'item'=>get_permalink($id)];
 $graph=[['@context'=>'https://schema.org','@type'=>'BreadcrumbList','itemListElement'=>$items]];
 if(is_singular('post')){
  $article=['@context'=>'https://schema.org','@type'=>'BlogPosting','headline'=>get_the_title($id),'datePublished'=>get_the_date('c',$id),'dateModified'=>get_the_modified_date('c',$id),'mainEntityOfPage'=>get_permalink($id)];
  $author=get_the_author_meta('display_name',get_post_field('post_author',$id));if($author)$article['author']=['@type'=>'Person','name'=>$author];
  if(has_post_thumbnail($id))$article['image']=get_the_post_thumbnail_url($id,'full');$graph[]=$article;
 }
 foreach($graph as $data)echo '<script type="application/ld+json">'.wp_json_encode($data,JSON_UNESCAPED_UNICODE|JSON_HEX_TAG).'</script>';
});
