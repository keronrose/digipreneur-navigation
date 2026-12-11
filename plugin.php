<?php
/*
Plugin Name: Digipreneur Navigation
Description: Responsive WordPress navigation with accessible mega menus, search, keyboard controls and a configurable call to action.
Version: 0.1.0
Author: Keron Rose
Author URI: https://keronrose.com/
License: GPL-2.0-or-later
Requires PHP: 7.4
Requires at least: 6.0
Update URI: https://github.com/keronrose/digipreneur-navigation
*/
defined('ABSPATH') || exit;
add_action('after_setup_theme',function(){
    register_nav_menu('dpnav_primary','Digipreneur primary');
});
add_shortcode('digipreneur_navigation',function($atts){
    $a=shortcode_atts(['label'=>'Contact','url'=>''],$atts);
    $list=wp_nav_menu(['theme_location'=>'dpnav_primary','depth'=>3,'container'=>false,'menu_class'=>'dp-links','fallback_cb'=>false,'echo'=>false]);
    if (!$list) return '';
    wp_enqueue_script('dpnav',plugins_url('navigation.js',__FILE__),[], '0.1.0',true);
    $uid=wp_unique_id('dpnav-');
    ob_start(); ?>
    <nav class="dpnav" aria-label="Main menu">
      <button hidden class="dp-toggle" aria-controls="<?=esc_attr($uid)?>" aria-expanded="false">Menu</button>
      <div class="dp-panel" id="<?=esc_attr($uid)?>">
        <?=$list?>
        <details><summary>Search</summary><?php get_search_form(); ?></details>
        <?php if(esc_url($a['url'])): ?><a class="dp-cta" href="<?=esc_url($a['url'])?>"><?=esc_html($a['label'])?> ↗</a><?php endif; ?>
      </div>
    </nav>
    <style><?php include __DIR__.'/navigation.css'; ?></style>
    <?php return ob_get_clean();
});
