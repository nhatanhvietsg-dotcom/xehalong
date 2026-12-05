<?php
// Run via WP CLI after explicit rights confirmation. Idempotent by asset key; never imports from remote URLs.
if(!defined('ABSPATH'))exit;
require_once ABSPATH.'wp-admin/includes/file.php';require_once ABSPATH.'wp-admin/includes/media.php';require_once ABSPATH.'wp-admin/includes/image.php';
$assets=['hero'=>['Vịnh Hạ Long — toàn cảnh','https://commons.wikimedia.org/wiki/File:Hạ_Long_Bay_Panorama,_Vietnam.jpg','CC0 1.0, Mustang Joe / Joe deSousa'],'destination'=>['Hoàng hôn trên Vịnh Hạ Long','https://commons.wikimedia.org/wiki/File:Ha_Long_Bay_Sunset,_Vietnam.jpg','CC0 1.0, Mustang Joe / Joe deSousa'],'vehicle'=>['Đội xe Hạ Long Star Limousine nhìn từ phía trước','https://xehalongstar.vn/wp-content/uploads/2025/10/DSC06570-scaled.webp','User authorized official brand photos in chat, 2026-12-05'],'fleet'=>['Dàn xe Hạ Long Star Limousine với nhận diện thương hiệu','https://xehalongstar.vn/wp-content/uploads/2025/10/DSC06558-scaled.webp','User authorized official brand photos in chat, 2026-12-05'],'cabin'=>['Ghế ngồi và khoang nội thất Hạ Long Star Limousine','https://xehalongstar.vn/wp-content/uploads/2025/10/IMG_9781-scaled.webp','User authorized official brand photos in chat, 2026-12-05']];
$ids=[];
foreach($assets as $key=>[$alt,$source,$rights]){
 $existing=get_posts(['post_type'=>'attachment','post_status'=>'inherit','posts_per_page'=>1,'meta_key'=>'_hj_asset_key','meta_value'=>$key]);
 if($existing){$ids[$key]=$existing[0]->ID;continue;}
 $file=get_theme_file_path('/assets/images/'.$key.'.webp');$tmp=wp_tempnam($key.'.webp');copy($file,$tmp);
 $id=media_handle_sideload(['name'=>'halong-journey-'.$key.'.webp','tmp_name'=>$tmp],0,$alt);
 if(is_wp_error($id))throw new RuntimeException($id->get_error_message());
 update_post_meta($id,'_wp_attachment_image_alt',$alt);update_post_meta($id,'_hj_asset_key',$key);update_post_meta($id,'_hj_source',$source);update_post_meta($id,'_hj_rights',$rights);$ids[$key]=$id;
}
update_option('hj_settings',array_merge(get_option('hj_settings',[]),$ids));
$map=get_option('hj_service_first_version')?['xe-ha-noi-ha-long'=>'vehicle','xe-ha-long-ha-noi'=>'cabin','xe-noi-bai-ha-long'=>'fleet','xe-ha-long-noi-bai'=>'fleet']:['xe-ha-noi-ha-long'=>'hero','xe-ha-long-ha-noi'=>'vehicle','xe-noi-bai-ha-long'=>'fleet','xe-ha-long-noi-bai'=>'destination'];
foreach($map as $slug=>$key){$post=get_page_by_path($slug,OBJECT,'route');if(!$post)continue;set_post_thumbnail($post->ID,$ids[$key]);update_post_meta($post->ID,'_hj_gallery',implode(',',[$ids['vehicle'],$ids['fleet'],$ids['cabin']]));}
foreach(['di-ha-long-tu-ha-noi'=>'hero','chuan-bi-dat-limousine'=>'vehicle','chuan-bi-chuyen-di-ha-long'=>'destination'] as $slug=>$key){$post=get_page_by_path($slug,OBJECT,'post');if($post)set_post_thumbnail($post->ID,$ids[$key]);}
$home=get_post(get_option('page_on_front'));if($home)wp_update_post(['ID'=>$home->ID,'post_content'=>str_replace('Ảnh xe tham khảo','Ảnh chính thức',$home->post_content)]);
echo 'Approved assets imported: '.wp_json_encode($ids)."\n";
