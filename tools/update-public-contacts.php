<?php
// Apply the owner's replacement public contact details; no outbound messages are sent.
if(!defined('ABSPATH'))exit;
if(get_option('hj_public_contacts_version')==='2026-12-08'){echo "Public contacts already updated.\n";return;}
$settings=get_option('hj_settings',[]);
$settings['hotline']='0919 003 169';$settings['mobile']='0919 003 169';
$settings['email']='Tiencuongbose@gmail.com';$settings['zalo']='https://zalo.me/0919003169';
update_option('hj_settings',$settings);
$replace=['1900 3169'=>'0919 003 169','19003169'=>'0919003169','0915 216 929'=>'0919 003 169','0915216929'=>'0919003169','xehalongstar@gmail.com'=>'Tiencuongbose@gmail.com','https://zalo.me/278045426405446329'=>'https://zalo.me/0919003169'];
foreach(get_posts(['post_type'=>['page','post','route'],'posts_per_page'=>-1]) as $post){
 $change=['ID'=>$post->ID];foreach(['post_content','post_excerpt'] as $key){$value=strtr($post->$key,$replace);if($value!==$post->$key)$change[$key]=$value;}
 if(count($change)>1)wp_update_post($change);
 foreach(['_hj_seo_title','_hj_seo_description','rank_math_title','rank_math_description'] as $key){$v=get_post_meta($post->ID,$key,true);if($v)update_post_meta($post->ID,$key,strtr($v,$replace));}
}
update_option('hj_public_contacts_version','2026-12-08');echo "Updated public email, hotline and Zalo.\n";
