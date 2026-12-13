<?php
// Owner requested a new Zalo contact; hotline and mobile telephone stay unchanged.
if(!defined('ABSPATH'))exit;
$settings=get_option('hj_settings',[]);
$settings['zalo']='https://zalo.me/0374389293';
update_option('hj_settings',$settings);
foreach(get_posts(['post_type'=>['page','post','route'],'posts_per_page'=>-1]) as $post){
 $content=str_replace('https://zalo.me/0919003169','https://zalo.me/0374389293',$post->post_content);
 if($content!==$post->post_content)wp_update_post(['ID'=>$post->ID,'post_content'=>$content]);
}
update_option('hj_zalo_version','2026-12-13');
echo "Zalo updated to 037 438 9293; hotline and mobile retained.\n";
