<?php
// Owner requested the booking hotline 19003169; retain mobile/Zalo contact.
if(!defined('ABSPATH'))exit;
$settings=get_option('hj_settings',[]);
$settings['hotline']='1900 3169';
update_option('hj_settings',$settings);
$replace=['https://zalo.me/0919003169'=>'https://zalo.me/0919003169','Hotline và Zalo:'=>'Hotline:', '0919 003 169'=>'1900 3169','0919 003169'=>'1900 3169','0919003169'=>'19003169'];
foreach(get_posts(['post_type'=>['page','post','route'],'posts_per_page'=>-1]) as $post){
 $changes=['ID'=>$post->ID];
 foreach(['post_content','post_excerpt'] as $key){$value=strtr($post->$key,$replace);if($value!==$post->$key)$changes[$key]=$value;}
 if(count($changes)>1)wp_update_post($changes);
 foreach(['_hj_seo_title','_hj_seo_description','rank_math_title','rank_math_description','_hj_faq'] as $key){$value=get_post_meta($post->ID,$key,true);if(is_string($value)&&$value!=='')update_post_meta($post->ID,$key,strtr($value,$replace));}
}
update_option('hj_hotline_version','2026-12-10');
echo "Booking hotline updated to 1900 3169; mobile and Zalo settings retained.\n";
