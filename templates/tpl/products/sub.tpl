<main>
   <div class="container">
      <ul class="breadcumb">{include file='breadcumb.tpl'}</ul>
      <div class="c-filter">
         <h1 class="ttl01"> {$c_ttl}</h1>
         <form method="get" id="filterForm">
            <select name="sort" id="sortSelect">
               <option value="id_desc" {if $sort=='id_desc' }selected{/if}>Mới nhất</option>
               <option value="price_asc" {if $sort=='price_asc' }selected{/if}>Giá tăng dần</option>
               <option value="price_desc" {if $sort=='price_desc' }selected{/if}>Giá giảm dần</option>
               <option value="name_asc" {if $sort=='name_asc' }selected{/if}>Tên A-Z</option>
               <option value="name_desc" {if $sort=='name_desc' }selected{/if}>Tên Z-A</option>
            </select>
         </form>
      </div>
      {if $cateInfo.content}
      <div class="cate-description">{$cateInfo.content}</div>
      {/if}
      {if $view|@count > 0}
      {include file='products/list.tpl'}
      {else}
      <div class="no-product">
         <p>Không có sản phẩm nào trong danh mục này.</p>
      </div>
      {/if}
   </div>
</main>