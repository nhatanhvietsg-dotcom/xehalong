<?php if(!defined('ABSPATH'))exit; ?>
<nav class="float-contact" aria-label="Liên hệ nhanh">
<?php if(hj_option('zalo')): ?><a class="float-zalo" href="<?php echo esc_url(hj_option('zalo')); ?>" target="_blank" rel="noopener noreferrer" aria-label="Chat Zalo <?php echo esc_attr(hj_option('hotline')); ?>" title="Chat qua Zalo"><span aria-hidden="true">Zalo</span></a><?php endif; ?>
<a class="float-call" href="<?php echo esc_url(hj_phone_url()); ?>" aria-label="Gọi <?php echo esc_attr(hj_option('hotline')); ?>" title="Gọi <?php echo esc_attr(hj_option('hotline')); ?>"><svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2A19.8 19.8 0 0 1 3.1 5.2 2 2 0 0 1 5.1 3h3a2 2 0 0 1 2 1.7l.4 2.5a2 2 0 0 1-.6 1.7L8.6 10.2a16 16 0 0 0 5.2 5.2l1.3-1.3a2 2 0 0 1 1.7-.6l2.5.4A2 2 0 0 1 22 16.9Z"/></svg><span>Gọi ngay</span></a>
</nav>
