<?php
if(!defined('ABSPATH'))exit;
$replace=json_decode(file_get_contents(__DIR__.'/google-tag-policy-copy.json'),true,512,JSON_THROW_ON_ERROR);
foreach(['chinh-sach-bao-mat','chinh-sach-cookie'] as $slug){
 $post=get_page_by_path($slug);if(!$post)continue;
 $content=strtr($post->post_content,$replace);
 if($content!==$post->post_content)wp_update_post(['ID'=>$post->ID,'post_content'=>$content]);
}
echo "Tracking policy copy updated.\n";
