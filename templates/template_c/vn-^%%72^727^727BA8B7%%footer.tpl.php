<?php /* Smarty version 2.6.30, created on 2025-11-21 09:45:35
         compiled from ./footer.tpl */ ?>
<footer class="p-footer">
  <div class="container">
    <div class="p-footer-wrap">
      <div class="p-footer-col sp">
        <img src="<?php echo $this->_tpl_vars['path_url']; ?>
/assets/images/map.jpg" alt="map">
      </div>
      <div class="p-footer-col sp">
        <h2 class="p-footer-col__ttl">Hệ thống chi nhánh</h2>
        <?php echo $this->_tpl_vars['footer']['content']; ?>

      </div>
      <div class="p-footer-col">
        <h2 class="p-footer-col__ttl"><?php echo $this->_tpl_vars['footer']['name']; ?>
</h2>
        <div class="item">
          <i class="fa-solid fa-location-dot"></i> Địa chỉ: <?php echo $this->_tpl_vars['footer']['address']; ?>

        </div>
        <div class="item">
          <i class="fa-solid fa-phone"></i> Hotline: <strong><?php echo $this->_tpl_vars['footer']['hotline']; ?>
</strong>
        </div>
        <div class="item">
          <i class="fa-solid fa-envelope"></i> Email: <?php echo $this->_tpl_vars['footer']['email']; ?>

        </div>

        <ul class="social">
          <?php if ($this->_tpl_vars['faceShare']['facebook']): ?><li><a href="<?php echo $this->_tpl_vars['faceShare']['facebook']; ?>
"><i class="fa-brands fa-facebook-f"></i></a></li><?php endif; ?>
          <?php if ($this->_tpl_vars['faceShare']['printest']): ?><li><a href="<?php echo $this->_tpl_vars['faceShare']['printest']; ?>
"><i class="fa-brands fa-pinterest"></i></a></li><?php endif; ?>
          <?php if ($this->_tpl_vars['faceShare']['instagram']): ?><li><a href="<?php echo $this->_tpl_vars['faceShare']['instagram']; ?>
"><i class="fa-brands fa-instagram"></i></a></li><?php endif; ?>
          <?php if ($this->_tpl_vars['faceShare']['linkedin']): ?><li><a href="<?php echo $this->_tpl_vars['faceShare']['linkedin']; ?>
"><i class="fa-brands fa-linkedin-in"></i></a></li><?php endif; ?>
          <?php if ($this->_tpl_vars['faceShare']['youtube']): ?><li><a href="<?php echo $this->_tpl_vars['faceShare']['youtube']; ?>
"><i class="fa-brands fa-youtube"></i></a></li><?php endif; ?>
          <?php if ($this->_tpl_vars['faceShare']['tiktok']): ?><li><a href="<?php echo $this->_tpl_vars['faceShare']['tiktok']; ?>
"><i class="fa-brands fa-tiktok"></i></a></li><?php endif; ?>
        </ul>
        <div class="bct">
          <a href="//www.dmca.com/Protection/Status.aspx?ID=969ae911-f633-4041-9a00-077fe7e8fb11" title="DMCA.com Protection Status" class="dmca-badge"> <img width="61px" height="60px" src="https://images.dmca.com/Badges/DMCA_badge_grn_60w.png?ID=969ae911-f633-4041-9a00-077fe7e8fb11" alt="DMCA.com Protection Status" /></a>
          <script src="https://images.dmca.com/Badges/DMCABadgeHelper.min.js"> </script>
          <a href="https://online.gov.vn/Home/WebDetails/73113"><img alt="bct" width="185px" height="70px" src="<?php echo $this->_tpl_vars['path_url']; ?>
/images/bct.png" /></a>
        </div>
        <div id="fb-root"></div>
        <script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_GB/sdk.js#xfbml=1&version=v24.0&appId=APP_ID"></script>
        <div class="fb-page" data-href="https://www.facebook.com/shouse.official" data-tabs="" data-width="" data-height="" data-small-header="false" data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="true">
          <blockquote cite="https://www.facebook.com/shouse.official" class="fb-xfbml-parse-ignore"><a href="https://www.facebook.com/shouse.official">Thiết Kế Nhà Đẹp S-House</a></blockquote>
        </div>
      </div>
      <div class="p-footer-col pc">
        <h2 class="p-footer-col__ttl">Hệ thống chi nhánh</h2>
        <?php echo $this->_tpl_vars['footer']['content']; ?>

      </div>
      <!-- Fanpage Facebook -->
      <div class="p-footer-col pc">
        <img src="<?php echo $this->_tpl_vars['path_url']; ?>
/assets/images/map.jpg" alt="map">
      </div>
    </div>
    <p class="copyright">© Bản quyền thuộc Nhà Đẹp S-House</p>
  </div>
</footer>
<div id="cart-popup"></div>
<div id="c-loading" class="<?php if ($_SESSION['contact_success']): ?> hide<?php endif; ?>">
  <div id="orderLoading"><svg width="50" height="50" viewBox="0 0 50 50" role="status" aria-label="Đang tải">
      <circle cx="25" cy="25" r="20" fill="none" stroke="#e9eef6" stroke-width="4" />
      <g>
        <path d="M45 25a20 20 0 0 1-20 20" fill="none" stroke="#0b76ff" stroke-width="4" stroke-linecap="round" />
        <animateTransform attributeName="transform"
          type="rotate"
          from="0 25 25"
          to="360 25 25"
          dur="1s"
          repeatCount="indefinite" />
      </g>
    </svg>
  </div>
</div>
<a href="#" class="back-to-top" id="backToTop"><i class="fa-solid fa-angle-up"></i></a>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "social.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>