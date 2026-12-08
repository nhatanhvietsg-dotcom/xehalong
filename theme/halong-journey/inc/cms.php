<?php
if (!defined('ABSPATH')) exit;
function hj_option($key,$fallback=''){ $o=get_option('hj_settings',[]);return $o[$key]??$fallback; }
function hj_route_fields(){return ['origin'=>'Điểm đi','destination'=>'Điểm đến','duration'=>'Thời lượng tham khảo','price'=>'Giá vé niêm yết','frequency'=>'Lịch chạy tham khảo','vehicle'=>'Phương tiện theo công bố','pickup'=>'Điểm đón (mỗi dòng một điểm)','dropoff'=>'Điểm trả (mỗi dòng một điểm)','gallery'=>'Gallery Media IDs (phân cách dấu phẩy)','faq'=>'FAQ (mỗi dòng: câu hỏi | câu trả lời)','source_url'=>'Nguồn thông tin tuyến','source_checked'=>'Ngày đối chiếu công bố','seo_title'=>'Tiêu đề SEO','seo_description'=>'Mô tả SEO'];}
add_action('init',function(){
 register_post_type('route',['label'=>'Tuyến xe','public'=>true,'has_archive'=>'tuyen-xe','rewrite'=>['slug'=>'tuyen','with_front'=>false],'show_in_rest'=>true,'supports'=>['title','editor','excerpt','thumbnail','page-attributes'],'menu_icon'=>'dashicons-location-alt']);
 register_post_type('booking_request',['label'=>'Yêu cầu đặt vé','public'=>false,'publicly_queryable'=>false,'exclude_from_search'=>true,'show_ui'=>true,'show_in_rest'=>false,'rewrite'=>false,'supports'=>[],'capability_type'=>['booking_request','booking_requests'],'map_meta_cap'=>true,'capabilities'=>['create_posts'=>'do_not_allow'],'menu_icon'=>'dashicons-tickets-alt']);
 foreach(hj_routes_data() as $r) add_rewrite_rule('^'.preg_quote($r['slug'],'~').'/?$','index.php?route='.$r['slug'],'top');
});
add_filter('post_type_link',function($url,$post){return $post->post_type==='route'?home_url('/'.$post->post_name.'/'):$url;},10,2);
function hj_install_roles(){
 $caps=['read','edit_booking_requests','edit_others_booking_requests','edit_published_booking_requests','edit_private_booking_requests','read_private_booking_requests','publish_booking_requests'];
 $staff=add_role('booking_staff','Nhân viên đặt vé',array_fill_keys($caps,true));
 foreach(['administrator','booking_staff'] as $name){$role=get_role($name);if($role)foreach($caps as $cap)$role->add_cap($cap);}
 update_option('hj_roles_version','2');
}
add_action('after_switch_theme','hj_install_roles');
add_action('init',function(){if(get_option('hj_roles_version')!=='2')hj_install_roles();});
add_action('add_meta_boxes',function(){
 add_meta_box('hj-route','Thông tin tuyến',function($post){wp_nonce_field('hj_route','hj_route_nonce');foreach(hj_route_fields() as $key=>$label){echo '<p><label for="hj_'.$key.'">'.esc_html($label).'</label><br><textarea style="width:100%" id="hj_'.$key.'" name="hj_route['.esc_attr($key).']">'.esc_textarea(get_post_meta($post->ID,'_hj_'.$key,true)).'</textarea></p>';}},'route');
});
add_action('save_post_route',function($id){
 if(wp_is_post_revision($id)||defined('DOING_AUTOSAVE')&&DOING_AUTOSAVE||!current_user_can('edit_post',$id)||!wp_verify_nonce($_POST['hj_route_nonce']??'','hj_route'))return;
 foreach(hj_route_fields() as $k=>$label)update_post_meta($id,'_hj_'.$k,sanitize_textarea_field(wp_unslash($_POST['hj_route'][$k]??'')));
});
function hj_settings_fields(){return ['hero_price'=>'Giá vé niêm yết hiển thị hero','hero_duration'=>'Thời lượng tham khảo hiển thị hero','service_notice'=>'Lưu ý giá/lịch và xác nhận','brand'=>'Tên thương hiệu','mobile'=>'Điện thoại di động công khai','email'=>'Email liên hệ công khai','address_hanoi'=>'Văn phòng Hà Nội','address_quangninh'=>'Văn phòng Quảng Ninh','company'=>'Tên pháp nhân','registration'=>'Thông tin đăng ký kinh doanh','facebook'=>'URL Facebook công khai','hotline'=>'Hotline đã xác nhận (để trống nếu chưa xác minh)','zalo'=>'URL Zalo đã xác nhận','whatsapp'=>'URL WhatsApp đã xác nhận','footer'=>'Thông tin footer','recipients'=>'Email nhận thông báo (phân cách dấu phẩy)','hero'=>'Media ID hero','vehicle'=>'Media ID ảnh xe Hạ Long Star','cabin'=>'Media ID ảnh cabin','fleet'=>'Media ID ảnh đội xe','destination'=>'Media ID điểm đến','retention_days'=>'Thời hạn lưu yêu cầu (ngày, 0 = chưa bật tự xóa)','rights_confirmed'=>'Đã có quyền ảnh/brand và duyệt chính sách (nhập yes)'];}
add_action('admin_menu',function(){add_options_page('HẠ LONG STAR','HẠ LONG STAR','manage_options','hj-settings',function(){echo '<div class="wrap"><h1>HẠ LONG STAR</h1><p>Ảnh: tải vào Media Library, nhập ID attachment. Chỉ dùng ảnh đúng thương hiệu và đã có quyền sử dụng. Để trống số liệu chưa xác nhận.</p><form action="options.php" method="post">';settings_fields('hj_settings');foreach(hj_settings_fields() as $key=>$label){echo '<p><label>'.esc_html($label).'<br><input class="regular-text" name="hj_settings['.esc_attr($key).']" value="'.esc_attr(hj_option($key)).'"></label></p>';}submit_button();echo '</form></div>';});});
add_action('admin_init',function(){register_setting('hj_settings','hj_settings',['sanitize_callback'=>function($input){$out=[];foreach(hj_settings_fields() as $k=>$label){$v=sanitize_text_field($input[$k]??'');if(in_array($k,['zalo','whatsapp','facebook']))$v=esc_url_raw($v,['https']);if(in_array($k,['hero','vehicle','cabin','fleet','destination'])){$v=absint($v);if($v&&(!wp_attachment_is_image($v)||!get_attached_file($v)))$v=0;}if($k==='email')$v=sanitize_email($v);if($k==='retention_days')$v=min(3650,absint($v));if($k==='recipients')$v=implode(',',array_filter(array_map('sanitize_email',explode(',',$v))));$out[$k]=$v;}return $out;}]);});
add_action('admin_notices',function(){if(current_user_can('manage_options')&&hj_option('rights_confirmed')!=='yes')echo '<div class="notice notice-warning"><p>HẠ LONG STAR staging: chưa hoàn tất cổng nghiệm thu production. Kiểm tra các xác nhận đã có về thông tin vận hành, chính sách dữ liệu, quyền tài nguyên và cấu hình thông báo trước khi xuất bản.</p></div>';});

add_action('save_post_route',function($id){if(!wp_is_post_revision($id))add_action('shutdown',function(){flush_rewrite_rules(false);});});
