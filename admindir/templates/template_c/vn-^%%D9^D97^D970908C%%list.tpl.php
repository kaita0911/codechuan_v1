<?php /* Smarty version 2.6.30, created on 2025-11-21 09:47:27
         compiled from menu/list.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'default', 'menu/list.tpl', 16, false),array('modifier', 'escape', 'menu/list.tpl', 54, false),)), $this); ?>
<div class="contentmain">

   <div class="main">
      <div class="left_sidebar padding10">
         <?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "left.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
      </div>

      <div class="right_content">
         <div class="divright">
            <div class="acti2">
               <a class="add" href="index.php?do=menu&act=add">
                  <i class="fa fa-plus-circle"></i> Thêm mới
               </a>
            </div>
            <div class="acti2">
               <button class="add" type="button" id="btnDelete" data-comp="<?php echo ((is_array($_tmp=@$_REQUEST['comp'])) ? $this->_run_mod_handler('default', true, $_tmp, 0) : smarty_modifier_default($_tmp, 0)); ?>
">
                  <i class="fa fa-trash"></i> Xóa
               </button>
            </div>
            <div class="acti2">
               <button class="add" type="button" id="saveOrderBtn" data-comp="<?php echo ((is_array($_tmp=@$_REQUEST['comp'])) ? $this->_run_mod_handler('default', true, $_tmp, 0) : smarty_modifier_default($_tmp, 0)); ?>
">
                  <i class="fa fa-first-order"></i> Sắp xếp
               </button>
            </div>
         </div>
         <div class="main-content">
            <div class="tbtitle2">
               <form class="form-all" method="post" action="">
                  <table class="br1">
                     <thead>
                        <tr>
                           <th align="center" class="width-del">
                              <input type="checkbox" name="all" id="checkAll" />
                           </th>
                           <th align="center" class="width-order"><strong>Thứ tự</strong></th>
                           <th align="left" class="width-ttl"><strong>Tiêu đề</strong></th>
                           <th align="center" class="width-show"><strong>Show</strong></th>
                           <th align="center" class="width-action"><strong>Action</strong></th>
                        </tr>
                     </thead>

                     <tbody>
                        <?php $_from = $this->_tpl_vars['view']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }$this->_foreach['menuLoop'] = array('total' => count($_from), 'iteration' => 0);
if ($this->_foreach['menuLoop']['total'] > 0):
    foreach ($_from as $this->_tpl_vars['row']):
        $this->_foreach['menuLoop']['iteration']++;
?>
                        <tr data-id="<?php echo $this->_tpl_vars['row']['id']; ?>
">
                           <td class="brbottom" align="center">
                              <input class="c-item" type="checkbox" value="<?php echo $this->_tpl_vars['row']['id']; ?>
" name="cid[]">
                           </td>

                           <td align="center" class="brbottom">
                              <input type="text" class="numInput" value="<?php echo $this->_tpl_vars['row']['num']; ?>
">
                           </td>

                           <td align="left" class="brbottom">
                              <?php echo ((is_array($_tmp=$this->_tpl_vars['row']['name_lang'])) ? $this->_run_mod_handler('escape', true, $_tmp) : smarty_modifier_escape($_tmp)); ?>

                           </td>

                           <td align="center" class="brbottom">
                              <button type="button"
                                 class="btn_checks btn_toggle"
                                 data-id="<?php echo $this->_tpl_vars['row']['id']; ?>
"
                                 data-active="<?php echo $this->_tpl_vars['row']['active']; ?>
"
                                 data-column="active"
                                 data-table="menu">
                                 <img src="images/<?php echo $this->_tpl_vars['row']['active']; ?>
.png" alt="Show/Hide">
                              </button>
                           </td>

                           <td align="center" class="brbottom">
                              <div class="flex-btn">
                                 <a class="act-btn btnEdit"
                                    href="index.php?do=menu&act=edit&id=<?php echo $this->_tpl_vars['row']['id']; ?>
"
                                    title="Sửa">
                                    <i class="fa fa-edit"></i>
                                 </a>
                                 <button title="Xoá" type="button"
                                    class="act-btn btnDeleteRow"
                                    data-id="<?php echo $this->_tpl_vars['row']['id']; ?>
" data-comp="0">
                                    <i class="fa fa-trash"></i>
                                 </button>
                              </div>
                           </td>
                        </tr>
                        <?php endforeach; endif; unset($_from); ?>
                     </tbody>
                  </table>
               </form>
            </div>
         </div>
      </div>
   </div>
</div>
<?php echo '
<script>
   document.addEventListener("DOMContentLoaded", function() {
      const saveOrderBtn = document.getElementById("saveOrderBtn");

      if (saveOrderBtn) {
         saveOrderBtn.addEventListener("click", function() {
            const rows = document.querySelectorAll("tbody tr");
            const ids = [];
            const nums = [];

            rows.forEach(row => {
               const id = row.dataset.id;
               const numInput = row.querySelector(".numInput");
               if (id && numInput) {
                  ids.push(id);
                  nums.push(numInput.value.trim() || 0);
               }
            });

            if (ids.length === 0) {
               alert("Không có dữ liệu để sắp xếp!");
               return;
            }

            // Gửi AJAX bằng fetch
            fetch("index.php?do=menu&act=updateOrder", {
                  method: "POST",
                  headers: {
                     "Content-Type": "application/x-www-form-urlencoded"
                  },
                  body: `id[]=${ids.join("&id[]=")}&num[]=${nums.join("&num[]=")}`
               })
               .then(response => response.json())
               .then(data => {
                  if (data.success) {
                     alert("✅ Đã lưu thứ tự thành công!");
                     location.reload(); // refresh để cập nhật lại
                  } else {
                     alert("❌ " + (data.message || "Cập nhật thất bại!"));
                  }
               })
               .catch(() => {
                  alert("⚠️ Lỗi kết nối server! Vui lòng thử lại sau.");
               });
         });
      }
   });
</script>

'; ?>