<?php /* Smarty version 2.6.30, created on 2025-11-21 09:45:35
         compiled from main/main.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('function', 'math', 'main/main.tpl', 30, false),array('modifier', 'round', 'main/main.tpl', 31, false),)), $this); ?>
<main>
   <div class="container">
      <?php if ($this->_tpl_vars['keyword']): ?>
      <div class="p-search">
         <div id="keyworded"><span>Tu khoa <?php echo $this->_tpl_vars['keyword']; ?>
</span></div>
         <div class="artseed-ftn-body aws">
            <div class="content-news-main row">
               <div id="viewlist" class="p-products">
               </div>
               <div id="viewpage-search">
               </div>
            </div>
         </div>
      </div>
      <?php endif; ?>
   </div>
   <div class="p-mv js-mv">
      <?php $_from = $this->_tpl_vars['view_banner']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['item']):
?>
      <div class="item">
         <img src="<?php echo $this->_tpl_vars['path_url']; ?>
/<?php echo $this->_tpl_vars['item']['img_thumb_vn']; ?>
" alt="<?php echo $this->_tpl_vars['item']['id']; ?>
" class="img-cover" fetchpriority="high">
      </div>
      <?php endforeach; endif; unset($_from); ?>
   </div>

   <div class="container">
      <div class="product-home js-product-home">
         <?php $_from = $this->_tpl_vars['product_new']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['item']):
?>
         <div class="product-item mrg-15">
            <?php if ($this->_tpl_vars['item']['price'] > 0 && $this->_tpl_vars['item']['priceold'] > 0 && $this->_tpl_vars['item']['priceold'] > $this->_tpl_vars['item']['price']): ?>
            <?php echo smarty_function_math(array('equation' => "(a - b) / a * 100",'a' => $this->_tpl_vars['item']['priceold'],'b' => $this->_tpl_vars['item']['price'],'assign' => 'discount'), $this);?>

            <span class="discount">-<?php echo ((is_array($_tmp=$this->_tpl_vars['discount'])) ? $this->_run_mod_handler('round', true, $_tmp, 0) : round($_tmp, 0)); ?>
%</span>
            <?php endif; ?>
            <a class="product-item__img hover-img" href="<?php echo $this->_tpl_vars['path_url']; ?>
/<?php echo $this->_tpl_vars['lang_prefix']; ?>
<?php echo $this->_tpl_vars['item']['unique_key']; ?>
.html" title="<?php echo $this->_tpl_vars['item']['name_detail']; ?>
">
               <img src="<?php echo $this->_tpl_vars['path_url']; ?>
/<?php echo $this->_tpl_vars['item']['img_thumb_vn']; ?>
" alt="<?php echo $this->_tpl_vars['item']['name']; ?>
" class="img-cover">
            </a>
            <h3><a class="product-item__ttl hover" href="<?php echo $this->_tpl_vars['path_url']; ?>
/<?php echo $this->_tpl_vars['lang_prefix']; ?>
<?php echo $this->_tpl_vars['item']['unique_key']; ?>
.html" title="<?php echo $this->_tpl_vars['item']['name_detail']; ?>
"><?php echo $this->_tpl_vars['item']['name_detail']; ?>
</a></h3>
            <div class="product-price">
               <?php if ($this->_tpl_vars['item']['price'] > 0): ?>
               <span class="price-current"><?php echo $this->_tpl_vars['item']['price_formatted']; ?>
 ₫</span>
               <?php else: ?>
               <?php echo $this->_tpl_vars['contact']; ?>

               <?php endif; ?>
               <?php if ($this->_tpl_vars['item']['priceold'] > 0): ?>
               <span class="price-old"><?php echo $this->_tpl_vars['item']['priceold_formatted']; ?>
 ₫</span>
               <?php endif; ?>
            </div>
         </div>
         <?php endforeach; endif; unset($_from); ?>
      </div>
   </div>
   <div class="p-partner">
      <div class="container">
         <div class="js-partner">
            <?php $_from = $this->_tpl_vars['view_partner']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['item']):
?>
            <div class="item hover-img">
               <img src="<?php echo $this->_tpl_vars['path_url']; ?>
/<?php echo $this->_tpl_vars['item']['img_thumb_vn']; ?>
" alt="<?php echo $this->_tpl_vars['item']['id']; ?>
" class="img-scale">
            </div>
            <?php endforeach; endif; unset($_from); ?>
         </div>
      </div>
   </div>
</main>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'popup.tpl', 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>