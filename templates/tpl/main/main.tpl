<main>
   <div class="container">
      {if $keyword}
      <div class="p-search">
         <div id="keyworded"><span>Tu khoa {$keyword}</span></div>
         <div class="artseed-ftn-body aws">
            <div class="content-news-main row">
               <div id="viewlist" class="p-products">
               </div>
               <div id="viewpage-search">
               </div>
            </div>
         </div>
      </div>
      {/if}
   </div>
   <div class="p-mv js-mv">
      {foreach from=$view_banner item=item}
      <div class="item">
         <img src="{$path_url}/{$item.img_thumb_vn}" alt="{$item.id}" class="img-cover" fetchpriority="high">
      </div>
      {/foreach}
   </div>

   <div class="container">
      <div class="product-home js-product-home">
         {foreach from=$product_new item=item}
         <div class="product-item mrg-15">
            {if $item.price > 0 && $item.priceold > 0 && $item.priceold > $item.price}
            {math equation="(a - b) / a * 100" a=$item.priceold b=$item.price assign="discount"}
            <span class="discount">-{$discount|round:0}%</span>
            {/if}
            <a class="product-item__img hover-img" href="{$path_url}/{$lang_prefix}{$item.unique_key}.html" title="{$item.name_detail}">
               <img src="{$path_url}/{$item.img_thumb_vn}" alt="{$item.name}" class="img-cover">
            </a>
            <h3><a class="product-item__ttl hover" href="{$path_url}/{$lang_prefix}{$item.unique_key}.html" title="{$item.name_detail}">{$item.name_detail}</a></h3>
            <div class="product-price">
               {if $item.price > 0}
               <span class="price-current">{$item.price_formatted} ₫</span>
               {else}
               {$contact}
               {/if}
               {if $item.priceold > 0 }
               <span class="price-old">{$item.priceold_formatted} ₫</span>
               {/if}
            </div>
         </div>
         {/foreach}
      </div>
   </div>
   <div class="p-partner">
      <div class="container">
         <div class="js-partner">
            {foreach from=$view_partner item=item}
            <div class="item hover-img">
               <img src="{$path_url}/{$item.img_thumb_vn}" alt="{$item.id}" class="img-scale">
            </div>
            {/foreach}
         </div>
      </div>
   </div>
</main>
{include file='popup.tpl'}