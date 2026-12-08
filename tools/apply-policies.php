<?php
// Publish service policies for the existing Hạ Long Star booking workflow.
if(!defined('ABSPATH'))exit;
$tokens=[];foreach(['brand','company','registration','hotline','email','address_hanoi','address_quangninh'] as $key)$tokens['{{'.$key.'}}']=esc_html(hj_option($key));
foreach(hj_policy_pages() as $slug=>$page){
 $existing=get_page_by_path($slug);$data=['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$page['title'],'post_content'=>strtr($page['content'],$tokens),'post_excerpt'=>$page['description']];
 if($existing)$data['ID']=$existing->ID;$id=wp_insert_post($data,true);if(is_wp_error($id))wp_die($id->get_error_message());
 update_post_meta($id,'_hj_seo_title',$page['title'].' | Hạ Long Star');update_post_meta($id,'_hj_seo_description',$page['description']);
}
update_option('hj_policy_version','2026-12-08');flush_rewrite_rules(false);echo count(hj_policy_pages())." service policy pages published.\n";
