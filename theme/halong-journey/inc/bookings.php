<?php
if (!defined('ABSPATH')) exit;
// add_option() uses an upsert and cannot serve as a concurrent submission lock.
function hj_atomic_guard($key,$value){global $wpdb;return 1===$wpdb->query($wpdb->prepare("INSERT IGNORE INTO {$wpdb->options} (option_name,option_value,autoload) VALUES (%s,%s,'off')",$key,maybe_serialize($value)));}
function hj_today(){return (new DateTimeImmutable('now',new DateTimeZone('Asia/Ho_Chi_Minh')))->format('Y-m-d');}
add_action('rest_api_init',function(){register_rest_route('halong/v1','/bookings',['methods'=>'POST','callback'=>'hj_submit_booking','permission_callback'=>function($req){return wp_verify_nonce($req->get_header('X-HJ-Nonce'),'hj_booking')?true:new WP_Error('nonce','Phiên gửi đã hết hạn. Vui lòng tải lại trang.',['status'=>403]);}]);});
function hj_submit_booking(WP_REST_Request $request){
 $fail=function($msg,$status=422){return new WP_Error('invalid_booking',$msg,['status'=>$status]);};
 if(wp_get_environment_type()==='production'&&!is_ssl())return $fail('Biểu mẫu cần kết nối HTTPS.',403);
 $data=$request->get_json_params();if(!is_array($data))return $fail('Dữ liệu không hợp lệ.');
 if(!empty($data['website']))return $fail('Không thể tiếp nhận yêu cầu.',400);
 $fields=[];foreach(['name','phone','from','to','date','time','pickup','dropoff','notes','source','utm_source','utm_medium','utm_campaign','request_id'] as $k){if(isset($data[$k])&&!is_scalar($data[$k]))return $fail('Dữ liệu không hợp lệ.');$fields[$k]=sanitize_textarea_field((string)($data[$k]??''));}
 if(mb_strlen($fields['name'])<2||mb_strlen($fields['name'])>100)return $fail('Vui lòng nhập họ tên từ 2–100 ký tự.');
 $fields['phone']=preg_replace('/[\s().-]/','',$fields['phone']);if(!preg_match('/^(0[35789][0-9]{8}|\+84[35789][0-9]{8})$/',$fields['phone']))return $fail('Vui lòng nhập số điện thoại di động Việt Nam hợp lệ.');
 $route=null;foreach(hj_routes_data() as $r)if($r['from']===$fields['from']&&$r['to']===$fields['to']){$route=$r;break;}
 if(!$route)return $fail('Tuyến không hợp lệ. Vui lòng chọn tuyến đang được hỗ trợ.');
 $date=DateTimeImmutable::createFromFormat('!Y-m-d',$fields['date'],new DateTimeZone('Asia/Ho_Chi_Minh'));
 if(!$date||$date->format('Y-m-d')!==$fields['date']||$fields['date']<hj_today())return $fail('Ngày đi phải từ hôm nay theo giờ Việt Nam.');
 $pax=filter_var($data['pax']??null,FILTER_VALIDATE_INT);if(!$pax||$pax<1||$pax>8)return $fail('Số hành khách phải từ 1 đến 8.');
 if(($data['consent']??false)!==true)return $fail('Cần đồng ý chính sách xử lý thông tin.');
 if($fields['time']!==''&&!preg_match('/^(?:[01][0-9]|2[0-3]):[0-5][0-9]$/',$fields['time']))return $fail('Giờ mong muốn phải có định dạng HH:MM hợp lệ.');
 if($fields['time']!==''&&$fields['date']===hj_today()&&new DateTimeImmutable($fields['date'].' '.$fields['time'],new DateTimeZone('Asia/Ho_Chi_Minh'))<new DateTimeImmutable('now',new DateTimeZone('Asia/Ho_Chi_Minh')))return $fail('Giờ mong muốn đã qua. Vui lòng chọn giờ khác hoặc để nhân viên tư vấn.');
 if(mb_strlen($fields['pickup'])>500||mb_strlen($fields['dropoff'])>500)return $fail('Địa chỉ đón hoặc trả tối đa 500 ký tự.');
 if(mb_strlen($fields['notes'])>2000)return $fail('Ghi chú tối đa 2000 ký tự.');
 if(!preg_match('/^[a-f0-9-]{36}$/i',$fields['request_id']))return $fail('Mã phiên gửi không hợp lệ.');
 $identity=hash_hmac('sha256',$fields['request_id'],wp_salt('nonce'));$dedup='hj_request_'.$identity;
 global $wpdb;
 $cached=maybe_unserialize($wpdb->get_var($wpdb->prepare("SELECT option_value FROM {$wpdb->options} WHERE option_name = %s",$dedup))); if(is_array($cached)&&!empty($cached['code']))return rest_ensure_response(['code'=>$cached['code'],'received'=>true,'status'=>'new','status_label'=>'Chờ xác nhận']);
 if(!hj_atomic_guard($dedup,['pending'=>true,'created'=>time()]))return $fail('Yêu cầu đang được xử lý. Vui lòng thử lại.',409);
 // DB option gives an atomic idempotency key. Rate counters contain only salted IP hashes.
 $iphash=hash_hmac('sha256',($_SERVER['REMOTE_ADDR']??'unknown').gmdate('YmdH'),wp_salt('auth'));$allowed=false;
 for($slot=0;$slot<6;$slot++)if(hj_atomic_guard('hj_rate_'.$iphash.'_'.$slot,['created'=>time()])){$allowed=true;break;}
 if(!$allowed){delete_option($dedup);return $fail('Bạn gửi quá nhanh. Vui lòng thử lại sau.',429);}
 $code='HJ-'.strtoupper(substr(str_replace('-','',wp_generate_uuid4()),0,12));
 $id=wp_insert_post(['post_type'=>'booking_request','post_status'=>'private','post_title'=>$code],true);
 if(is_wp_error($id)||!$id){delete_option($dedup);return $fail('Chưa lưu được yêu cầu. Vui lòng thử lại.',503);}
 $meta=['code'=>$code,'created_at'=>current_time('mysql',true),'name'=>$fields['name'],'phone'=>$fields['phone'],'from'=>$fields['from'],'to'=>$fields['to'],'route_id'=>$route['id'],'travel_date'=>$fields['date'],'travel_time'=>$fields['time'],'pickup_address'=>$fields['pickup'],'dropoff_address'=>$fields['dropoff'],'passenger_count'=>$pax,'notes'=>$fields['notes'],'source'=>esc_url_raw($fields['source']),'utm_source'=>substr($fields['utm_source'],0,100),'utm_medium'=>substr($fields['utm_medium'],0,100),'utm_campaign'=>substr($fields['utm_campaign'],0,100),'status'=>'new','consent_at'=>gmdate('c'),'policy_version'=>get_post_modified_time('c',true,get_page_by_path('chinh-sach-bao-mat')),'mail_status'=>'queued','mail_attempts'=>0];
 foreach($meta as $k=>$v)update_post_meta($id,'_hj_'.$k,$v);
 // Never report success unless the persisted record can be read back.
 if(get_post_meta($id,'_hj_phone',true)!==$fields['phone']){wp_delete_post($id,true);delete_option($dedup);return $fail('Lưu dữ liệu thất bại. Vui lòng thử lại.',503);}
 update_option($dedup,['code'=>$code,'id'=>$id,'created'=>time()],false);
 wp_schedule_single_event(time()+1,'hj_notify_booking',[$id]);
 return new WP_REST_Response(['received'=>true,'code'=>$code,'status'=>'new','status_label'=>'Chờ xác nhận','message'=>'Đã tiếp nhận yêu cầu. Nhân viên sẽ liên hệ xác nhận; đây chưa phải vé.'],201);
}
add_filter('rest_post_dispatch',function($response,$server,$request){if(str_starts_with($request->get_route(),'/halong/v1/')){$response->header('Cache-Control','no-store, private');$response->header('X-Robots-Tag','noindex');}return $response;},10,3);
add_action('hj_notify_booking','hj_notify_booking');
function hj_notify_booking($id){
 if(get_post_type($id)!=='booking_request'||get_post_meta($id,'_hj_mail_status',true)==='sent')return;
 $attempts=(int)get_post_meta($id,'_hj_mail_attempts',true)+1;update_post_meta($id,'_hj_mail_attempts',$attempts);
 $recipients=array_filter(array_map('sanitize_email',explode(',',hj_option('recipients'))));
 $code=get_post_meta($id,'_hj_code',true);
 // Notification contains no customer PII; authorized staff open WordPress to read the lead.
 $ok=$recipients&&wp_mail($recipients,'Yêu cầu đặt vé '.$code,"Yêu cầu mới: $code\nXem và xử lý sau khi đăng nhập: ".admin_url('post.php?post='.$id.'&action=edit'));
 update_post_meta($id,'_hj_mail_status',$ok?'sent':($attempts<4?'retry':'failed'));
 update_post_meta($id,'_hj_mail_last_attempt',gmdate('c'));
 if(!$ok&&$attempts<4)wp_schedule_single_event(time()+min(3600,60*(2**$attempts)),'hj_notify_booking',[$id]);
}
// Hosting may set these secrets in environment or wp-config.php; never store SMTP password in theme.
add_action('phpmailer_init',function($mailer){
 if(defined('HJ_SMTP_HOST')&&HJ_SMTP_HOST){$mailer->isSMTP();$mailer->Host=HJ_SMTP_HOST;$mailer->Port=defined('HJ_SMTP_PORT')?HJ_SMTP_PORT:587;$mailer->SMTPAuth=defined('HJ_SMTP_AUTH')?HJ_SMTP_AUTH:true;$mailer->Username=defined('HJ_SMTP_USER')?HJ_SMTP_USER:'';$mailer->Password=defined('HJ_SMTP_PASSWORD')?HJ_SMTP_PASSWORD:'';$mailer->SMTPSecure=defined('HJ_SMTP_SECURE')?HJ_SMTP_SECURE:'tls';if(defined('HJ_SMTP_FROM'))$mailer->setFrom(HJ_SMTP_FROM,hj_option('brand','HALONG JOURNEY'));}
});
function hj_statuses(){return ['new'=>'Chờ xác nhận','contacting'=>'Đang liên hệ','confirmed'=>'Đã xác nhận','cancelled'=>'Đã hủy'];}
add_action('add_meta_boxes',function(){add_meta_box('hj-lead','Chi tiết yêu cầu',function($post){
 if(!current_user_can('edit_booking_request',$post->ID))return;
 wp_nonce_field('hj_lead','hj_lead_nonce');
 $labels=['code'=>'Mã yêu cầu','created_at'=>'Ngày tiếp nhận (UTC)','name'=>'Họ tên','phone'=>'Số điện thoại','from'=>'Điểm đi','to'=>'Điểm đến','travel_date'=>'Ngày khởi hành','travel_time'=>'Giờ mong muốn','pickup_address'=>'Điểm đón cụ thể','dropoff_address'=>'Điểm trả cụ thể','passenger_count'=>'Số hành khách','notes'=>'Ghi chú','source'=>'Trang gửi yêu cầu','consent_at'=>'Thời điểm đồng ý chính sách','mail_status'=>'Trạng thái thông báo email','mail_attempts'=>'Số lần gửi email','mail_last_attempt'=>'Lần gửi gần nhất'];
 foreach(['code','created_at','name','phone','from','to','travel_date','travel_time','pickup_address','dropoff_address','passenger_count','notes','source','utm_source','utm_medium','utm_campaign','consent_at','mail_status','mail_attempts','mail_last_attempt'] as $k)echo '<p><b>'.esc_html($labels[$k]??$k).':</b> '.esc_html(get_post_meta($post->ID,'_hj_'.$k,true)).'</p>';
 echo '<p><label>Trạng thái <select name="hj_status">';foreach(hj_statuses() as $k=>$v)echo '<option value="'.esc_attr($k).'" '.selected(get_post_meta($post->ID,'_hj_status',true),$k,false).'>'.esc_html($v).'</option>';echo '</select></label></p><label>Ghi chú nhân viên<textarea style="width:100%" name="hj_staff_notes">'.esc_textarea(get_post_meta($post->ID,'_hj_staff_notes',true)).'</textarea></label><p><label><input type="checkbox" name="hj_retry_mail" value="1"> Gửi lại thông báo email</label></p><h3>Lịch sử trạng thái</h3>';
 foreach((array)get_post_meta($post->ID,'_hj_audit',true) as $entry)if(is_array($entry))echo '<p>'.esc_html($entry['at'].' · User #'.$entry['user'].' · '.$entry['from'].' → '.$entry['to']).'</p>';
 },'booking_request','normal','high');});
add_action('save_post_booking_request',function($id){
 if(wp_is_post_revision($id)||!current_user_can('edit_booking_request',$id)||!wp_verify_nonce($_POST['hj_lead_nonce']??'','hj_lead'))return;
 $status=sanitize_key($_POST['hj_status']??'');if(!isset(hj_statuses()[$status]))return;
 $old=get_post_meta($id,'_hj_status',true);if($old!==$status){$audit=(array)get_post_meta($id,'_hj_audit',true);$audit[]=['at'=>gmdate('c'),'user'=>get_current_user_id(),'from'=>$old,'to'=>$status];update_post_meta($id,'_hj_audit',$audit);update_post_meta($id,'_hj_status',$status);}
 update_post_meta($id,'_hj_staff_notes',sanitize_textarea_field(wp_unslash($_POST['hj_staff_notes']??'')));
 if(!empty($_POST['hj_retry_mail'])){update_post_meta($id,'_hj_mail_status','queued');update_post_meta($id,'_hj_mail_attempts',0);wp_schedule_single_event(time()+1,'hj_notify_booking',[$id]);}
});
add_filter('manage_booking_request_posts_columns',function($cols){return ['cb'=>$cols['cb'],'title'=>'Mã yêu cầu','hj_date'=>'Ngày đi','hj_route'=>'Tuyến','hj_status'=>'Trạng thái','hj_mail'=>'Email','date'=>'Ngày nhận'];});
add_action('manage_booking_request_posts_custom_column',function($col,$id){$val=match($col){'hj_date'=>get_post_meta($id,'_hj_travel_date',true),'hj_route'=>get_post_meta($id,'_hj_from',true).' → '.get_post_meta($id,'_hj_to',true),'hj_status'=>hj_statuses()[get_post_meta($id,'_hj_status',true)]??'','hj_mail'=>get_post_meta($id,'_hj_mail_status',true),default=>''};echo esc_html($val);},10,2);
add_action('restrict_manage_posts',function($type){if($type!=='booking_request')return;echo '<select name="hj_status_filter"><option value="">Mọi trạng thái</option>';foreach(hj_statuses() as $k=>$v)echo '<option value="'.esc_attr($k).'" '.selected(sanitize_key($_GET['hj_status_filter']??''),$k,false).'>'.esc_html($v).'</option>';echo '</select><input aria-label="Ngày đi" type="date" name="hj_date_filter" value="'.esc_attr(sanitize_text_field($_GET['hj_date_filter']??'')).'"><select name="hj_route_filter"><option value="">Mọi tuyến</option>';foreach(hj_routes_data() as $r)echo '<option value="'.esc_attr($r['id']).'" '.selected(absint($_GET['hj_route_filter']??0),$r['id'],false).'>'.esc_html($r['from'].' → '.$r['to']).'</option>';echo '</select>';if(current_user_can('manage_options'))echo ' <a class="button" href="'.esc_url(wp_nonce_url(admin_url('admin-post.php?action=hj_export'),'hj_export')).'">Xuất CSV</a>';});
add_action('pre_get_posts',function($q){if(!is_admin()||!$q->is_main_query()||$q->get('post_type')!=='booking_request')return;$meta=[];foreach(['hj_status_filter'=>'status','hj_date_filter'=>'travel_date','hj_route_filter'=>'route_id'] as $param=>$key)if(!empty($_GET[$param]))$meta[]=['key'=>'_hj_'.$key,'value'=>sanitize_text_field($_GET[$param])];if($meta)$q->set('meta_query',$meta);if($q->get('s')){$search=$q->get('s');$q->set('s','');$meta[]=['relation'=>'OR',['key'=>'_hj_name','value'=>$search,'compare'=>'LIKE'],['key'=>'_hj_phone','value'=>$search,'compare'=>'LIKE'],['key'=>'_hj_code','value'=>$search,'compare'=>'LIKE']];$q->set('meta_query',$meta);}});
add_action('admin_post_hj_export',function(){if(!current_user_can('manage_options'))wp_die('Không có quyền','',['response'=>403]);check_admin_referer('hj_export');nocache_headers();header('Content-Type: text/csv; charset=utf-8');header('Content-Disposition: attachment; filename="booking-requests.csv"');$out=fopen('php://output','w');fwrite($out,"\xEF\xBB\xBF");$keys=['code','created_at','name','phone','from','to','travel_date','travel_time','pickup_address','dropoff_address','passenger_count','notes','status'];fputcsv($out,$keys,',','"','');$page=1;do{$posts=get_posts(['post_type'=>'booking_request','post_status'=>'private','posts_per_page'=>200,'paged'=>$page++]);foreach($posts as $p){$row=[];foreach($keys as $k){$v=(string)get_post_meta($p->ID,'_hj_'.$k,true);$row[]=preg_match('/^[=+\-@\t\r]/',$v)?"'".$v:$v;}fputcsv($out,$row,',','"','');}}while(count($posts)===200);fclose($out);exit;});
// Explicit opt-in retention; no silent deletion before the policy is approved.
add_action('init',function(){if(!wp_next_scheduled('hj_retention'))wp_schedule_event(time()+DAY_IN_SECONDS,'daily','hj_retention');});
add_action('hj_retention',function(){global $wpdb;$days=absint(hj_option('retention_days'));if($days&&hj_option('rights_confirmed')==='yes'){foreach(get_posts(['post_type'=>'booking_request','post_status'=>'private','posts_per_page'=>200,'date_query'=>[['before'=>gmdate('Y-m-d H:i:s',time()-$days*DAY_IN_SECONDS)]]]) as $p)wp_delete_post($p->ID,true);} $options=$wpdb->get_results("SELECT option_name, option_value FROM {$wpdb->options} WHERE option_name LIKE 'hj_request_%' OR option_name LIKE 'hj_rate_%' LIMIT 5000");foreach($options as $o){$v=maybe_unserialize($o->option_value);if(!empty($v['created'])&&$v['created']<time()-2*DAY_IN_SECONDS)delete_option($o->option_name);}});
add_action('admin_menu',function(){add_submenu_page('edit.php?post_type=booking_request','Hướng dẫn xử lý','Hướng dẫn xử lý','edit_booking_requests','hj-booking-guide',function(){echo '<div class="wrap"><h1>Xử lý yêu cầu đặt vé</h1><p>Mở yêu cầu mới, kiểm tra thông tin và liên hệ khách. Cập nhật Đang liên hệ → Đã xác nhận hoặc Đã hủy và ghi chú nội bộ. Mã yêu cầu không phải vé tự động.</p><p>Email chỉ thông báo mã yêu cầu. Khi email lỗi, dữ liệu vẫn có trong danh sách; có thể gửi lại tại trang chi tiết yêu cầu.</p></div>';});});
add_filter('wp_mail_from',function($from){return defined('HJ_SMTP_FROM')&&is_email(HJ_SMTP_FROM)?HJ_SMTP_FROM:$from;});
add_filter('wp_mail_from_name',function($name){return hj_option('brand','HALONG JOURNEY');});
