<?php
if(!defined('ABSPATH'))exit;
function hj_expand_seo($value,$id=0){return strtr(wp_strip_all_tags($value),['%title%'=>get_the_title($id),'%sitename%'=>get_bloginfo('name'),'%sep%'=>'|','%excerpt%'=>$id?wp_strip_all_tags(get_the_excerpt($id)):'']);}
function hj_description(){
 $id=is_singular()?get_queried_object_id():0;
 $value=$id?(get_post_meta($id,'_hj_seo_description',true)?:get_post_meta($id,'rank_math_description',true)):'';
 if(!$value&&$id&&!is_front_page())$value=get_the_excerpt($id);
 return hj_expand_seo($value?:'Xe Limousine Hà Nội – Hạ Long, tuyến sân bay Nội Bài cùng Hạ Long Star. Xem giá vé, lịch chạy, điểm đón trả tham khảo và gửi yêu cầu đặt vé.',$id);
}
add_action('add_meta_boxes',function(){foreach(['page','post'] as $type)add_meta_box('hj-seo','SEO — HALONG JOURNEY',function($post){wp_nonce_field('hj_seo','hj_seo_nonce');foreach(['title'=>'Tiêu đề SEO (để trống dùng tiêu đề trang)','description'=>'Meta description'] as $key=>$label)echo '<p><label>'.esc_html($label).'<br><textarea style="width:100%" name="hj_seo['.esc_attr($key).']">'.esc_textarea(get_post_meta($post->ID,'_hj_seo_'.$key,true)).'</textarea></label></p>';},$type,'normal');});
add_action('save_post',function($id){if(wp_is_post_revision($id)||defined('DOING_AUTOSAVE')&&DOING_AUTOSAVE||!current_user_can('edit_post',$id)||!wp_verify_nonce($_POST['hj_seo_nonce']??'','hj_seo'))return;foreach(['title','description'] as $key)update_post_meta($id,'_hj_seo_'.$key,sanitize_textarea_field(wp_unslash($_POST['hj_seo'][$key]??'')));});
