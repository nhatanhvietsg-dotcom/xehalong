<?php
$results=[];$check=function($name,$ok)use(&$results){$results[]=['name'=>$name,'ok'=>(bool)$ok];if(!$ok)throw new RuntimeException($name);};
try{$code=trim(file_get_contents(__DIR__.'/lead-code.txt'));$posts=get_posts(['post_type'=>'booking_request','post_status'=>'private','posts_per_page'=>2,'meta_key'=>'_hj_code','meta_value'=>$code]);$check('One DB record for real API submission',count($posts)===1);$id=$posts[0]->ID;
foreach(['travel_time'=>'10:30','pickup_address'=>'Điểm đón kiểm thử, không điều xe','dropoff_address'=>'Điểm trả kiểm thử, không điều xe','status'=>'new'] as $key=>$value)$check('Persisted '.$key,get_post_meta($id,'_hj_'.$key,true)===$value);
$check('New status maps to waiting',hj_statuses()['new']==='Chờ xác nhận');$check('Staff can edit new fields',user_can(get_user_by('login','hj_staff_qa'),'edit_booking_request',$id));$check('Notification queued or attempted',wp_next_scheduled('hj_notify_booking',[$id])||get_post_meta($id,'_hj_mail_attempts',true)>0);
// Verify actual notification transport without exposing customer address/phone in email.
update_post_meta($id,'_hj_mail_status','queued');hj_notify_booking($id);$check('SMTP notification accepted',get_post_meta($id,'_hj_mail_status',true)==='sent');
$lines=file(dirname(__DIR__).'/smtp-inbox.jsonl',FILE_IGNORE_NEW_LINES);$matched=false;foreach($lines as $line){$mail=json_decode($line,true)['message'];if(str_contains($mail,$code)){$matched=true;$check('Email excludes pickup/dropoff/phone',!str_contains($mail,'Điểm đón')&&!str_contains($mail,'Điểm trả')&&!str_contains($mail,'0900000000'));}}$check('Notification arrived at local SMTP sink',$matched);
}catch(Throwable $e){$results[]=['name'=>'Failure','ok'=>false,'detail'=>$e->getMessage()];}
file_put_contents(__DIR__.'/backend-results.json',wp_json_encode($results,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));echo count(array_filter($results,fn($r)=>$r['ok'])).'/'.count($results)." service backend checks passed.\n";
