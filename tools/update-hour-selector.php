<?php
if(!defined('ABSPATH'))exit;
$options='<option value="">Chọn giờ</option>';
for($hour=0;$hour<24;$hour++)$options.=sprintf('<option value="%02d:00">%02d giờ</option>',$hour,$hour);
$old='<input id="time" type="time" aria-describedby="bookingNotice">';
$new='<select id="time" aria-describedby="bookingNotice">'.$options.'</select>';
foreach(get_posts(['post_type'=>'page','posts_per_page'=>-1]) as $post){
 $content=str_replace($old,$new,$post->post_content);
 if($content!==$post->post_content)wp_update_post(['ID'=>$post->ID,'post_content'=>$content]);
}
echo "Hour-only selector applied; existing bookings retained.\n";
