<?php
$credentials=['admin'=>['user'=>'hj_admin','password'=>wp_generate_password(28,false)],'staff'=>['user'=>'hj_staff_qa','password'=>wp_generate_password(28,false)]];
$admin=get_user_by('login','hj_admin');wp_set_password($credentials['admin']['password'],$admin->ID);
$staff=get_user_by('login','hj_staff_qa');$id=$staff?$staff->ID:wp_insert_user(['user_login'=>'hj_staff_qa','user_pass'=>$credentials['staff']['password'],'user_email'=>'staff-qa@example.test','role'=>'booking_staff']);wp_set_password($credentials['staff']['password'],$id);
file_put_contents(__DIR__.'/.credentials.json',json_encode($credentials));chmod(__DIR__.'/.credentials.json',0600);
// Clear only synthetic QA data; actual customer records are never touched.
foreach(get_posts(['post_type'=>'booking_request','post_status'=>'private','posts_per_page'=>100,'meta_key'=>'_hj_name','meta_value'=>'Kiểm thử QA']) as $p)wp_delete_post($p->ID,true);
global $wpdb;$wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_hj_rate_%' OR option_name LIKE '_transient_timeout_hj_rate_%' OR option_name LIKE 'hj_rate_%'");
echo "QA accounts prepared.\n";
