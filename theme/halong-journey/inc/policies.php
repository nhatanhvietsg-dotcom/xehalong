<?php
if(!defined('ABSPATH'))exit;
function hj_policy_pages(){static $pages;if($pages===null)$pages=json_decode(file_get_contents(get_theme_file_path('/templates/policies.json')),true);return $pages?:[];}
function hj_is_policy_page(){return is_page(array_keys(hj_policy_pages()));}
function hj_policy_links(){
 echo '<nav class="policy-directory" aria-label="Các chính sách của Hạ Long Star">';
 foreach(hj_policy_pages() as $slug=>$page)if($slug!=='chinh-sach')echo '<a href="'.esc_url(home_url('/'.$slug.'/')).'">'.esc_html($page['title']).'<span aria-hidden="true">↗</span></a>';
 echo '</nav>';
}
add_shortcode('hj_policy_links',function(){ob_start();hj_policy_links();return ob_get_clean();});
