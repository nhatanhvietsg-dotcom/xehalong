<?php if(!defined('ABSPATH'))exit; ?>
<dl class="contact-details">
<?php if(!empty($args['hotline'])): ?><div><dt>Tổng đài đặt vé</dt><dd><a href="<?php echo esc_url(hj_phone_url()); ?>"><?php echo esc_html(hj_option('hotline')); ?></a></dd></div><?php endif; ?>
<?php if(hj_option('mobile')&&preg_replace('/\D/','',hj_option('mobile'))!==preg_replace('/\D/','',hj_option('hotline'))): ?><div><dt>Điện thoại di động</dt><dd><a href="<?php echo esc_url('tel:'.preg_replace('/[^+0-9]/','',hj_option('mobile'))); ?>"><?php echo esc_html(hj_option('mobile')); ?></a></dd></div><?php endif; ?>
<?php if(hj_option('email')): ?><div><dt>Email</dt><dd><a href="<?php echo esc_url('mailto:'.hj_option('email')); ?>"><?php echo esc_html(hj_option('email')); ?></a></dd></div><?php endif; ?>
<?php foreach(['zalo'=>'Zalo đặt vé','facebook'=>'Facebook Hạ Long Star'] as $key=>$label)if(hj_option($key)): ?><div><dt><?php echo esc_html($key==='zalo'?'Zalo':'Facebook'); ?></dt><dd><a href="<?php echo esc_url(hj_option($key)); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html($label); ?> ↗</a></dd></div><?php endif; ?>
<?php foreach(['address_hanoi'=>'Văn phòng Hà Nội','address_quangninh'=>'Văn phòng Quảng Ninh'] as $key=>$label)if(hj_option($key)): ?><div><dt><?php echo esc_html($label); ?></dt><dd><?php echo esc_html(hj_option($key)); ?></dd></div><?php endif; ?>
</dl>
