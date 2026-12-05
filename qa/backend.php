<?php
$results=[];
$check=function($name,$ok)use(&$results){$results[]=['name'=>$name,'ok'=>(bool)$ok];if(!$ok)throw new RuntimeException($name);};
try{
 $code=trim(file_get_contents(__DIR__.'/lead-code.txt'));
 $posts=get_posts(['post_type'=>'booking_request','post_status'=>'private','meta_key'=>'_hj_code','meta_value'=>$code,'posts_per_page'=>2]);
 $check('Real database record for UI request',count($posts)===1);$id=$posts[0]->ID;
 $check('Phone persisted privately',get_post_meta($id,'_hj_phone',true)==='0900000000');
 $check('Consent timestamp stored',(bool)get_post_meta($id,'_hj_consent_at',true));
 $check('Staff status persisted',get_post_meta($id,'_hj_status',true)==='contacting');
 $audit=get_post_meta($id,'_hj_audit',true);$check('Status audit has actor and transition',!empty($audit)&&end($audit)['to']==='contacting'&&end($audit)['user']>0);
 update_post_meta($id,'_hj_mail_status','queued');update_post_meta($id,'_hj_mail_attempts',0);
 add_filter('pre_wp_mail','__return_false');hj_notify_booking($id);remove_filter('pre_wp_mail','__return_false');
 $check('Mail failure keeps lead',get_post($id)&&get_post_meta($id,'_hj_mail_status',true)==='retry');
 $check('Mail retry queued',(bool)wp_next_scheduled('hj_notify_booking',[$id]));
 hj_notify_booking($id);$check('SMTP retry accepted',get_post_meta($id,'_hj_mail_status',true)==='sent');
 $check('Retry count persisted',(int)get_post_meta($id,'_hj_mail_attempts',true)===2);
 $inbox=file(__DIR__.'/smtp-inbox.jsonl',FILE_IGNORE_NEW_LINES);$found=false;foreach($inbox as $line){$msg=json_decode($line,true)['message'];if(str_contains($msg,$code)){$found=true;$check('Email excludes customer phone',!str_contains($msg,'0900000000'));}}$check('Actual SMTP sink received request notification',$found);
 // Exercise server rate limit with an isolated synthetic identity; clean up only these synthetic records.
 $_SERVER['REMOTE_ADDR']='qa-rate-'.wp_generate_uuid4();$new=[];
 for($i=0;$i<7;$i++){$req=new WP_REST_Request('POST','/halong/v1/bookings');$req->set_header('X-HJ-Nonce',wp_create_nonce('hj_booking'));$req->set_header('Content-Type','application/json');$req->set_body(wp_json_encode(['name'=>'Kiểm thử QA rate','phone'=>'0900000000','from'=>'Hà Nội','to'=>'Hạ Long','date'=>hj_today(),'pax'=>1,'consent'=>true,'request_id'=>wp_generate_uuid4()]));$res=rest_do_request($req);$check('Rate request '.($i+1),$res->get_status()===($i<6?201:429));if($i<6)$new[]=$res->get_data()['code'];}
 foreach($new as $c)foreach(get_posts(['post_type'=>'booking_request','post_status'=>'private','meta_key'=>'_hj_code','meta_value'=>$c]) as $post){wp_clear_scheduled_hook('hj_notify_booking',[$post->ID]);wp_delete_post($post->ID,true);}
}catch(Throwable $e){$results[]=['name'=>'Failure','ok'=>false,'detail'=>$e->getMessage()];}
file_put_contents(__DIR__.'/backend-results.json',wp_json_encode($results,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));echo count(array_filter($results,fn($r)=>$r['ok'])).'/'.count($results)." backend checks passed.\n";
