<main>
  <div class="container">
    <ul class="breadcumb">{include file='breadcumb.tpl'}</ul>
    <!-- Main content -->
    <div class="artseed-body">
      <div class="product-detail">
        <div class="product-detail__left">
          {if $product_images|@count > 0}
          <div class="product-gallery">
            <div class="gallery-right">
              <div class="gallery-main">
                {foreach from=$product_images item=img}
                <div class="image-item">
                  <img src="{$path_url}/{$img.img_vn}" alt="{$item.name_detail}">
                </div>
                {/foreach}
              </div>
              <div class="gallery-arrows"></div>
            </div>
            <div class="gallery-thumbs">
              {foreach from=$product_images item=img}
              <div class="image-item">
                <img src="{$path_url}/{$img.img_vn}" alt="{$item.name_detail}">
              </div>
              {/foreach}
            </div>
          </div>
          {/if}
          <div class="artseed-detail product-des" itemprop="articleBody">
            <div class="artseed-detail__ttl">Chi tiết sản phẩm</div>
            {if $toc|@count > 0}
            <div class="detail-toc">
              <div class="detail-toc__ttl">Mục lục bài viết</div>
              <ul class="toc-content">
                {foreach from=$toc item=item}
                <li style="margin-left:{math equation=" (x - 2) * 20" x=$item.level}px;">
                  <a href="#{$item.id}" class="hover">
                    {$item.title}
                  </a>
                </li>
                {/foreach}
              </ul>
            </div>
            {/if}
            {$content nofilter}

          </div>
          {include file='tag.tpl'}
        </div>
        <div class="product-detail__meta" id="product-sidebar">
          <h1 class="ttl01" itemprop="headline">{$detail.name}</h1>
          <div class="product-price --detail">
            {if $detail.price > 0}
            <span class="price-current">{$detail.price_formatted} ₫</span>
            {else}
            Liên hệ
            {/if}
            {if $detail.priceold > 0}
            <span class="price-old">{$detail.priceold_formatted} ₫</span>
            {/if}
            {if $detail.price > 0 && $detail.priceold > 0 && $detail.priceold > $detail.price}
            {math equation="(a - b) / a * 100" a=$detail.priceold b=$detail.price assign="discount"}
            <span class="discount --detail">-{$discount|round:0}%</span>
            {/if}
          </div>
          <form id="product-order-form">
            <input type="hidden" name="product_id" value="{$detail.articlelist_id}">
            {if $colors|@count > 0}
            <div class="box-colors box-attribute">
              <label class="box-attribute__ttl">Màu sắc <span id="color-name"></span></label>
              <div class="box-attribute__lst">
                {foreach from=$colors item=item}
                <label class="box-attribute__lst__item">
                  <input type="radio" name="colorids[]" value="{$item.id}" data-name="{$item.name}">
                  <span class="cuz-att"><span class="bg-color" style="background:{$item.code}"></span></span>
                </label>
                {/foreach}
              </div>
            </div>
            {/if}
            {if $sizes|@count > 0}
            <div class="box-sizes box-attribute">
              <label class="box-attribute__ttl">Kích thước <span id="size-name"></span></label>
              <div class="box-attribute__lst">
                {foreach from=$sizes item=item}
                <label class="box-attribute__lst__item">
                  <input type="radio" name="sizeids[]" value="{$item.id}" data-name="{$item.name}">
                  <span class="cuz-att"><span class="bg-color">{$item.name}</span></span>
                </label>
                {/foreach}
              </div>
            </div>
            {/if}
            <div class="box-order">
              <div class="c-quantity">
                <button type="button" class="c-quantity-btn minus">−</button>
                <input type="number" name="quantity" value="1" min="1">
                <button type="button" class="c-quantity-btn plus">+</button>
              </div>
              <div class="product-detail__buttons">
                <button type="button" class="btn-cart btn-add-cart" data-id="{$detail.articlelist_id}">Thêm vào giỏ <i class="ic_cart"></i></button>
                <button type="button" class="btn-cart btn-buy-now hide" data-id="{$detail.articlelist_id}">Mua nhanh</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
    {if $articles_related|@count > 0}
    <div class="related-articles">
      <h2 class="ttl02">Sản phẩm liên quan</h2>
      <div class="p-products">
        {include file='products/other.tpl'}
      </div>
    </div>
    {/if}
    <!-- /.artseed-ftn-body -->
  </div>
</main>