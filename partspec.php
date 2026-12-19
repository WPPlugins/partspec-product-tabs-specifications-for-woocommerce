<?php
/**
 * Plugin Name: PartSpec – Product Tabs & Specifications for WooCommerce
 * Description: Add rich product tabs, technical specifications, compatible models and reusable category tabs.
 * Version: 1.0.3
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * Author: PartSpec
 * License: GPL-2.0-or-later
 * Text Domain: partspec-product-tabs-specifications-for-woocommerce
 * WC requires at least: 8.2
 */
if (!defined('ABSPATH')) exit;
final class PartSpec {
 const META = '_partspec_tabs';
 const GLOBALS = 'partspec_global_tabs';
 public static function init() {
  add_action('add_meta_boxes_product', [__CLASS__, 'meta_box']);
  add_action('woocommerce_process_product_meta', [__CLASS__, 'save_product']);
  add_action('admin_menu', [__CLASS__, 'menu']);
  add_action('admin_post_partspec_save_global', [__CLASS__, 'save_global']);
  add_action('admin_enqueue_scripts', [__CLASS__, 'assets']);
  add_filter('woocommerce_product_tabs', [__CLASS__, 'tabs'], 90);
  add_action('wp_enqueue_scripts', [__CLASS__, 'front_assets']);
 }
 public static function meta_box() { add_meta_box('partspec-tabs', __('PartSpec · Product information','partspec-product-tabs-specifications-for-woocommerce'), [__CLASS__, 'product_box'], 'product', 'normal', 'default'); }
 public static function menu() { add_submenu_page('woocommerce', __('PartSpec tabs','partspec-product-tabs-specifications-for-woocommerce'), __('PartSpec tabs','partspec-product-tabs-specifications-for-woocommerce'), 'manage_woocommerce', 'partspec', [__CLASS__, 'global_page']); }
 public static function assets($hook) {
  $screen = get_current_screen();
  if (!$screen || !($screen->id === 'product' || $hook === 'woocommerce_page_partspec')) return;
  wp_enqueue_editor(); wp_enqueue_media();
  wp_enqueue_style('partspec-admin', plugins_url('assets/admin.css', __FILE__), [], '1.0.3');
  wp_enqueue_script('partspec-admin', plugins_url('assets/admin.js', __FILE__), ['jquery','wp-i18n'], '1.0.3', true);
  wp_set_script_translations('partspec-admin','partspec-product-tabs-specifications-for-woocommerce');
 }
 public static function front_assets() { if (function_exists('is_product') && is_product()) wp_enqueue_style('partspec-front', plugins_url('assets/front.css', __FILE__), [], '1.0.3'); }
 public static function product_box($post) {
  wp_nonce_field('partspec_product','partspec_nonce');
  echo '<input type="hidden" name="partspec_present" value="1">';
  self::editor(get_post_meta($post->ID,self::META,true),false);
 }
 public static function global_page() {
  if (!current_user_can('manage_woocommerce')) return;
  echo '<div class="wrap partspec-wrap"><h1>PartSpec <small>1.0.3</small></h1><p>'.esc_html__('Reusable tabs for your entire catalog or selected categories.','partspec-product-tabs-specifications-for-woocommerce').'</p>';
  if (isset($_GET['saved'])) echo '<div class="notice notice-success is-dismissible"><p>'.esc_html__('Tabs saved.','partspec-product-tabs-specifications-for-woocommerce').'</p></div>';
  echo '<form method="post" action="'.esc_url(admin_url('admin-post.php')).'"><input type="hidden" name="action" value="partspec_save_global">';
  wp_nonce_field('partspec_global','partspec_nonce');
  self::editor(get_option(self::GLOBALS,[]),true); submit_button(); echo '</form></div>';
 }
 private static function editor($rows,$global) {
  $rows = is_array($rows) ? array_values($rows) : [];
  $cats = $global ? get_terms(['taxonomy'=>'product_cat','hide_empty'=>false]) : [];
  if (is_wp_error($cats)) $cats=[];
  $choices=[]; foreach ($cats as $cat) $choices[]=['id'=>$cat->term_id,'name'=>$cat->name];
  echo '<div class="partspec-editor" data-global="'.($global?'1':'0').'" data-tabs="'.esc_attr(wp_json_encode($rows)).'" data-categories="'.esc_attr(wp_json_encode($choices)).'"><div class="ps-toolbar"><strong>'.esc_html__('Product information tabs','partspec-product-tabs-specifications-for-woocommerce').'</strong><span>'.esc_html__('Add content, reorder tabs and choose visibility.','partspec-product-tabs-specifications-for-woocommerce').'</span></div><div class="ps-list"></div><div class="ps-actions">';
  foreach (['rich'=>__('Custom tab','partspec-product-tabs-specifications-for-woocommerce'),'spec'=>__('Specifications','partspec-product-tabs-specifications-for-woocommerce'),'models'=>__('Compatible models','partspec-product-tabs-specifications-for-woocommerce'),'install'=>__('Installation','partspec-product-tabs-specifications-for-woocommerce'),'warranty'=>__('Warranty','partspec-product-tabs-specifications-for-woocommerce')] as $key=>$label) echo '<button type="button" class="button ps-add" data-kind="'.esc_attr($key).'">+ '.esc_html($label).'</button> ';
  echo '</div><noscript><p>'.esc_html__('JavaScript is required to edit tabs.','partspec-product-tabs-specifications-for-woocommerce').'</p></noscript><input type="hidden" name="partspec_ready" value="0"><input type="hidden" name="partspec_data" value=""></div>';
 }
 public static function clean($rows,$global=false) {
  if (!is_array($rows)) return [];
  $out=[];
  foreach ($rows as $r) {
   if (!is_array($r)) continue;
   $title=sanitize_text_field($r['title']??''); if ($title==='') continue;
   $kind=in_array($r['kind']??'', ['rich','spec','models','install','warranty'],true)?$r['kind']:'rich';
   $item=['title'=>$title,'kind'=>$kind,'enabled'=>!empty($r['enabled']),'content'=>wp_kses_post(is_string($r['content']??null)?$r['content']:''),'rows'=>[],'categories'=>[]];
   if (is_array($r['rows']??null)) foreach ($r['rows'] as $pair) { if (!is_array($pair)) continue; $a=sanitize_text_field($pair[0]??''); $b=sanitize_text_field($pair[1]??''); if ($a!==''||$b!=='') $item['rows'][]=[$a,$b]; }
   if ($global && is_array($r['categories']??null)) $item['categories']=array_values(array_unique(array_filter(array_map('absint',$r['categories']))));
   $out[]=$item;
  } return $out;
 }
 private static function posted($global=false) {
  if (empty($_POST['partspec_ready']) || !isset($_POST['partspec_data']) || !is_string($_POST['partspec_data'])) return null;
  $data=json_decode(wp_unslash($_POST['partspec_data']),true); return is_array($data)?self::clean($data,$global):null;
 }
 public static function save_product($id) {
  if (!current_user_can('edit_post',$id) || !isset($_POST['partspec_nonce']) || !is_string($_POST['partspec_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['partspec_nonce'])),'partspec_product') || wp_is_post_autosave($id) || wp_is_post_revision($id)) return;
  $data=self::posted(); if ($data!==null) update_post_meta($id,self::META,$data);
 }
 public static function save_global() {
  if (!current_user_can('manage_woocommerce')) wp_die(esc_html__('Access denied.','partspec-product-tabs-specifications-for-woocommerce'));
  check_admin_referer('partspec_global','partspec_nonce');
  $data=self::posted(true); if ($data===null) wp_die(esc_html__('Invalid tab data.','partspec-product-tabs-specifications-for-woocommerce'));
  update_option(self::GLOBALS,$data,false); wp_safe_redirect(admin_url('admin.php?page=partspec&saved=1')); exit;
 }
 public static function tabs($tabs) {
  global $product; if (!is_a($product,'WC_Product')) return $tabs;
  $id=$product->get_id(); $categories=wc_get_product_cat_ids($id);
  $global=get_option(self::GLOBALS,[]); $local=get_post_meta($id,self::META,true);
  $sources=['g'=>is_array($global)?$global:[],'p'=>is_array($local)?$local:[]]; $priority=40;
  foreach ($sources as $source=>$rows) foreach ($rows as $i=>$row) {
   if (empty($row['enabled']) || empty($row['title'])) continue;
   if ($source==='g' && !empty($row['categories']) && !array_intersect($categories,$row['categories'])) continue;
   if (empty($row['rows']) && trim($row['content']??'')==='') continue;
   $tabs['partspec_'.$source.'_'.$i]=['title'=>esc_html($row['title']),'priority'=>$priority++,'callback'=>[__CLASS__,'render'],'partspec_data'=>$row];
  } return $tabs;
 }
 public static function render($key,$tab) {
  $row=$tab['partspec_data']??[]; echo '<div class="partspec-content">';
  if (!empty($row['rows']) && in_array($row['kind'],['spec','models'],true)) {
   $models=$row['kind']==='models'; echo '<div class="partspec-table-wrap"><table class="partspec-table"><caption class="partspec-sr">'.esc_html($row['title']).'</caption><thead><tr><th scope="col">'.esc_html($models?__('Manufacturer / Brand','partspec-product-tabs-specifications-for-woocommerce'):__('Specification','partspec-product-tabs-specifications-for-woocommerce')).'</th><th scope="col">'.esc_html($models?__('Model / Reference','partspec-product-tabs-specifications-for-woocommerce'):__('Value','partspec-product-tabs-specifications-for-woocommerce')).'</th></tr></thead><tbody>';
   foreach ($row['rows'] as $pair) echo '<tr><th scope="row">'.esc_html($pair[0]).'</th><td>'.esc_html($pair[1]).'</td></tr>'; echo '</tbody></table></div>';
  }
  if (!empty($row['content'])) echo wp_kses_post(wpautop($row['content']));
  echo '</div>';
 }
}
add_action('before_woocommerce_init', static function(){ if (class_exists('Automattic\\WooCommerce\\Utilities\\FeaturesUtil')) { \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('custom_order_tables',__FILE__,true); } });
add_action('plugins_loaded',static function(){ if (class_exists('WooCommerce')) PartSpec::init(); });
