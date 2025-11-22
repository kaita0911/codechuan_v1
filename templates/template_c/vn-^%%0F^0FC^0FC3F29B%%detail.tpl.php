<?php /* Smarty version 2.6.30, created on 2025-11-21 21:40:36
         compiled from products/detail.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'count', 'products/detail.tpl', 8, false),array('modifier', 'round', 'products/detail.tpl', 63, false),array('function', 'math', 'products/detail.tpl', 36, false),)), $this); ?>
<main>
  <div class="container">
    <ul class="breadcumb"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'breadcumb.tpl', 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></ul>
    <!-- Main content -->
    <div class="artseed-body">
      <div class="product-detail">
        <div class="product-detail__left">
          <?php if (count($this->_tpl_vars['product_images']) > 0): ?>
          <div class="product-gallery">
            <div class="gallery-right">
              <div class="gallery-main">
                <?php $_from = $this->_tpl_vars['product_images']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['img']):
?>
                <div class="image-item">
                  <img src="<?php echo $this->_tpl_vars['path_url']; ?>
/<?php echo $this->_tpl_vars['img']['img_vn']; ?>
" alt="<?php echo $this->_tpl_vars['item']['name_detail']; ?>
">
                </div>
                <?php endforeach; endif; unset($_from); ?>
              </div>
              <div class="gallery-arrows"></div>
            </div>
            <div class="gallery-thumbs">
              <?php $_from = $this->_tpl_vars['product_images']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['img']):
?>
              <div class="image-item">
                <img src="<?php echo $this->_tpl_vars['path_url']; ?>
/<?php echo $this->_tpl_vars['img']['img_vn']; ?>
" alt="<?php echo $this->_tpl_vars['item']['name_detail']; ?>
">
              </div>
              <?php endforeach; endif; unset($_from); ?>
            </div>
          </div>
          <?php endif; ?>
          <div class="artseed-detail product-des" itemprop="articleBody">
            <div class="artseed-detail__ttl">Chi tiết sản phẩm</div>
            <?php if (count($this->_tpl_vars['toc']) > 0): ?>
            <div class="detail-toc">
              <div class="detail-toc__ttl">Mục lục bài viết</div>
              <ul class="toc-content">
                <?php $_from = $this->_tpl_vars['toc']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['item']):
?>
                <li style="margin-left:<?php echo smarty_function_math(array('equation' => " (x - 2) * 20",'x' => $this->_tpl_vars['item']['level']), $this);?>
px;">
                  <a href="#<?php echo $this->_tpl_vars['item']['id']; ?>
" class="hover">
                    <?php echo $this->_tpl_vars['item']['title']; ?>

                  </a>
                </li>
                <?php endforeach; endif; unset($_from); ?>
              </ul>
            </div>
            <?php endif; ?>
            <?php echo $this->_tpl_vars['content']; ?>


          </div>
          <?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'tag.tpl', 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
        </div>
        <div class="product-detail__meta" id="product-sidebar">
          <h1 class="ttl01" itemprop="headline"><?php echo $this->_tpl_vars['detail']['name']; ?>
</h1>
          <div class="product-price --detail">
            <?php if ($this->_tpl_vars['detail']['price'] > 0): ?>
            <span class="price-current"><?php echo $this->_tpl_vars['detail']['price_formatted']; ?>
 ₫</span>
            <?php else: ?>
            Liên hệ
            <?php endif; ?>
            <?php if ($this->_tpl_vars['detail']['priceold'] > 0): ?>
            <span class="price-old"><?php echo $this->_tpl_vars['detail']['priceold_formatted']; ?>
 ₫</span>
            <?php endif; ?>
            <?php if ($this->_tpl_vars['detail']['price'] > 0 && $this->_tpl_vars['detail']['priceold'] > 0 && $this->_tpl_vars['detail']['priceold'] > $this->_tpl_vars['detail']['price']): ?>
            <?php echo smarty_function_math(array('equation' => "(a - b) / a * 100",'a' => $this->_tpl_vars['detail']['priceold'],'b' => $this->_tpl_vars['detail']['price'],'assign' => 'discount'), $this);?>

            <span class="discount --detail">-<?php echo ((is_array($_tmp=$this->_tpl_vars['discount'])) ? $this->_run_mod_handler('round', true, $_tmp, 0) : round($_tmp, 0)); ?>
%</span>
            <?php endif; ?>
          </div>
          <form id="product-order-form">
            <input type="hidden" name="product_id" value="<?php echo $this->_tpl_vars['detail']['articlelist_id']; ?>
">
            <?php if (count($this->_tpl_vars['colors']) > 0): ?>
            <div class="box-colors box-attribute">
              <label class="box-attribute__ttl">Màu sắc <span id="color-name"></span></label>
              <div class="box-attribute__lst">
                <?php $_from = $this->_tpl_vars['colors']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['item']):
?>
                <label class="box-attribute__lst__item">
                  <input type="radio" name="colorids[]" value="<?php echo $this->_tpl_vars['item']['id']; ?>
" data-name="<?php echo $this->_tpl_vars['item']['name']; ?>
">
                  <span class="cuz-att"><span class="bg-color" style="background:<?php echo $this->_tpl_vars['item']['code']; ?>
"></span></span>
                </label>
                <?php endforeach; endif; unset($_from); ?>
              </div>
            </div>
            <?php endif; ?>
            <?php if (count($this->_tpl_vars['sizes']) > 0): ?>
            <div class="box-sizes box-attribute">
              <label class="box-attribute__ttl">Kích thước <span id="size-name"></span></label>
              <div class="box-attribute__lst">
                <?php $_from = $this->_tpl_vars['sizes']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['item']):
?>
                <label class="box-attribute__lst__item">
                  <input type="radio" name="sizeids[]" value="<?php echo $this->_tpl_vars['item']['id']; ?>
" data-name="<?php echo $this->_tpl_vars['item']['name']; ?>
">
                  <span class="cuz-att"><span class="bg-color"><?php echo $this->_tpl_vars['item']['name']; ?>
</span></span>
                </label>
                <?php endforeach; endif; unset($_from); ?>
              </div>
            </div>
            <?php endif; ?>
            <div class="box-order">
              <div class="c-quantity">
                <button type="button" class="c-quantity-btn minus">−</button>
                <input type="number" name="quantity" value="1" min="1">
                <button type="button" class="c-quantity-btn plus">+</button>
              </div>
              <div class="product-detail__buttons">
                <button type="button" class="btn-cart btn-add-cart" data-id="<?php echo $this->_tpl_vars['detail']['articlelist_id']; ?>
">Thêm vào giỏ <i class="ic_cart"></i></button>
                <button type="button" class="btn-cart btn-buy-now hide" data-id="<?php echo $this->_tpl_vars['detail']['articlelist_id']; ?>
">Mua nhanh</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
    <?php if (count($this->_tpl_vars['articles_related']) > 0): ?>
    <div class="related-articles">
      <h2 class="ttl02">Sản phẩm liên quan</h2>
      <div class="p-products">
        <?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'products/other.tpl', 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
      </div>
    </div>
    <?php endif; ?>
    <!-- /.artseed-ftn-body -->
  </div>
</main>