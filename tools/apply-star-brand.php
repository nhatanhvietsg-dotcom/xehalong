<?php
// Explicit brand/contact migration authorized by the website owner; no booking/mail-recipient changes.
if(!defined('ABSPATH'))exit;
if(get_option('hj_star_brand_version')==='1'){echo "Hạ Long Star branding already applied.\n";return;}
$settings=get_option('hj_settings',[]);
$settings=array_merge($settings,[
 'brand'=>'HẠ LONG STAR','hotline'=>'1900 3169','mobile'=>'0915 216 929','email'=>'xehalongstar@gmail.com',
 'zalo'=>'https://zalo.me/278045426405446329',
 'facebook'=>'https://www.facebook.com/H%E1%BA%A1-Long-Star-Limousine-61578058511046/',
 'address_hanoi'=>'15 P. Hoa Động, Cự Khối, Long Biên, Hà Nội, Việt Nam',
 'address_quangninh'=>'473 Nguyễn Văn Cừ, Hồng Hà, Hạ Long, Quảng Ninh, Việt Nam',
 'company'=>'CÔNG TY CỔ PHẦN OBOT',
 'registration'=>'GPKD số 0110341362 · Thuế Thành Phố Hà Nội cấp ngày 04/05/2023',
 'footer'=>'Hạ Long Star Limousine — Dịch vụ xe Limousine Hà Nội – Hạ Long và Nội Bài – Hạ Long. Liên hệ tổng đài để được tư vấn lịch xe, giá vé và điểm đón trả.'
]);
update_option('hj_settings',$settings);update_option('blogname','Hạ Long Star Limousine');
update_option('blogdescription','Xe Limousine Hà Nội – Hạ Long · Nội Bài – Hạ Long');
require_once ABSPATH.'wp-admin/includes/file.php';require_once ABSPATH.'wp-admin/includes/media.php';require_once ABSPATH.'wp-admin/includes/image.php';
$tmp=wp_tempnam('ha-long-star-logo.webp');copy(get_theme_file_path('/assets/images/ha-long-star-logo.webp'),$tmp);
$logo=media_handle_sideload(['name'=>'ha-long-star-logo.webp','tmp_name'=>$tmp],0,'Logo chính thức Hạ Long Star');
if(is_wp_error($logo))wp_die($logo->get_error_message());
update_post_meta($logo,'_wp_attachment_image_alt','Logo Hạ Long Star');set_theme_mod('custom_logo',$logo);update_option('site_icon',$logo);
foreach(get_posts(['post_type'=>['page','post','route'],'posts_per_page'=>-1]) as $p){
 $data=['ID'=>$p->ID];foreach(['post_content','post_excerpt','post_title'] as $field)$data[$field]=str_replace('HALONG JOURNEY','Hạ Long Star',$p->$field);wp_update_post($data);
 foreach(['_hj_seo_title','_hj_seo_description','rank_math_title','rank_math_description'] as $key){$v=get_post_meta($p->ID,$key,true);if($v)update_post_meta($p->ID,$key,str_replace('HALONG JOURNEY','Hạ Long Star',$v));}
}
$contact=get_page_by_path('lien-he');if($contact)wp_update_post(['ID'=>$contact->ID,'post_content'=>'<h2>Liên hệ Hạ Long Star Limousine</h2><p>Liên hệ tổng đài, di động hoặc Zalo để được tư vấn tuyến xe, lịch chạy, giá vé và điểm đón trả. Thông tin dưới đây theo công bố trên xehalongstar.vn.</p><p>Địa chỉ văn phòng không mặc nhiên là điểm đón của mọi chuyến. Vui lòng xác nhận vị trí và thời gian đón với nhân viên trước khi di chuyển.</p>']);
$about=get_page_by_path('gioi-thieu');if($about)wp_update_post(['ID'=>$about->ID,'post_content'=>'<h2>Hạ Long Star Limousine</h2><p>Hạ Long Star cung cấp dịch vụ xe Limousine kết nối Hà Nội, Hạ Long và sân bay Nội Bài. Thông tin liên hệ và nhận diện thương hiệu được đối chiếu từ xehalongstar.vn.</p><h2>CÔNG TY CỔ PHẦN OBOT</h2><p>GPKD số 0110341362 · Thuế Thành Phố Hà Nội cấp ngày 04/05/2023.</p><p>Giá vé, lịch chạy, phương tiện và điểm đón trả được nhân viên xác nhận cho từng chuyến trước khi hoàn tất đặt chỗ.</p><p><a href="/lien-he/">Liên hệ và địa chỉ văn phòng Hạ Long Star →</a></p>']);
$home=(int)get_option('page_on_front');update_post_meta($home,'_hj_seo_title','Xe Limousine Hà Nội – Hạ Long | Hạ Long Star Limousine');
update_option('hj_star_brand_version','1');echo "Applied Hạ Long Star logo, branding and published contact details.\n";
