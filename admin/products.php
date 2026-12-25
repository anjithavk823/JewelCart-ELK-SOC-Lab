<?php
require '../config.php';require_admin();
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();$action=$_POST['action']??'';$id=(int)($_POST['id']??0);
 if($action==='delete'){ $s=$conn->prepare("UPDATE products SET is_active=0 WHERE id=?");$s->bind_param("i",$id);$s->execute();log_event($conn,'PRODUCT_DELETED','Archived product ID '.$id);}
 if($action==='add'){
  $n=trim($_POST['name']);$c=trim($_POST['category']);$d=trim($_POST['description']);$price=(float)$_POST['price'];$stock=(int)$_POST['stock'];$img=trim($_POST['image_url']);
  $s=$conn->prepare("INSERT INTO products(name,category,description,price,stock,image_url) VALUES(?,?,?,?,?,?)");$s->bind_param("sssdis",$n,$c,$d,$price,$stock,$img);$s->execute();log_event($conn,'PRODUCT_CREATED','Created product ID '.$s->insert_id);
 }
 redirect('admin/products.php');
}
$r=$conn->query("SELECT * FROM products ORDER BY id DESC");$page_title='Manage Products';require '../partials/header.php';
?>
<h1>Manage Products</h1>
<div class="form-card" style="max-width:none"><h2>Add product</h2><form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="add">
<label>Name</label><input name="name" required><label>Category</label><input name="category" required><label>Description</label><textarea name="description"></textarea>
<label>Price</label><input type="number" step="0.01" name="price" required><label>Stock</label><input type="number" min="0" name="stock" required><label>Image URL</label><input name="image_url">
<div class="actions"><button class="btn">Add product</button></div></form></div>
<div class="table-wrap"><table class="table"><tr><th>ID</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Action</th></tr>
<?php while($p=$r->fetch_assoc()):?><tr><td><?=$p['id']?></td><td><?=e($p['name'])?></td><td><?=e($p['category'])?></td><td><?=money((float)$p['price'])?></td><td><?=$p['stock']?></td><td><form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=$p['id']?>"><button class="btn danger">Archive</button></form></td></tr><?php endwhile;?>
</table></div>
<?php require '../partials/footer.php'; ?>
