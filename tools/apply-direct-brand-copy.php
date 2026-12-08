<?php
// Remove public cross-site attribution for the shared Hạ Long Star identity.
// Internal source records and asset licences remain available for maintenance.
if(!defined('ABSPATH'))exit;
$replacements=json_decode(file_get_contents(__DIR__.'/direct-brand-copy.json'),true,512,JSON_THROW_ON_ERROR);
foreach(get_posts(['post_type'=>['page','post','route'],'posts_per_page'=>-1]) as $post){
 $changes=['ID'=>$post->ID];
 foreach(['post_content','post_excerpt','post_title'] as $field){$value=strtr($post->$field,$replacements);if($value!==$post->$field)$changes[$field]=$value;}
 if(count($changes)>1)wp_update_post($changes);
 foreach(['_hj_seo_title','_hj_seo_description','rank_math_title','rank_math_description'] as $key){$value=get_post_meta($post->ID,$key,true);if($value)update_post_meta($post->ID,$key,strtr($value,$replacements));}
}
$settings=get_option('hj_settings',[]);$settings['service_notice']='';update_option('hj_settings',$settings);
update_option('hj_direct_brand_copy_version','1');echo "Removed public cross-site source notes and dated attribution.\n";
