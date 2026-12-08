<?php
// Owner confirmed these are the listed fares shared with the primary brand site.
if(!defined('ABSPATH'))exit;
$replace=json_decode(file_get_contents(__DIR__.'/listed-price-copy.json'),true,512,JSON_THROW_ON_ERROR);
foreach(get_posts(['post_type'=>['page','post','route'],'posts_per_page'=>-1]) as $post){
 $changes=['ID'=>$post->ID];foreach(['post_title','post_content','post_excerpt'] as $key){$value=strtr($post->$key,$replace);if($value!==$post->$key)$changes[$key]=$value;}
 if(count($changes)>1)wp_update_post($changes);
 foreach(['_hj_seo_title','_hj_seo_description','rank_math_title','rank_math_description','_hj_price','_hj_faq'] as $key){$value=get_post_meta($post->ID,$key,true);if($value)update_post_meta($post->ID,$key,strtr($value,$replace));}
}
update_option('hj_listed_price_copy_version','1');echo "Updated listed-fare copy; numeric fares and timetable information retained.\n";
