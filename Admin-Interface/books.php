<html>
	<head>
		<title>Admin panel</title>
		
		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
		<link rel="stylesheet" href="../css/styleAdmin.css" type="text/css">
		<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=PT+Sans">
		
<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" ></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" ></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>

	</head>
	<body>
		<div id="menu-bar">
			<div id="menu" onclick="onClickMenu()">
				<div id="bar1" class="bar"></div>
				<div id="bar2" class="bar"></div>
				<div id="bar3" class="bar"></div>
			</div>
			<ul class="nav" id="nav">
				<li><a href="index.php">Home</a></li>
				<li><a href="books.php">Books</a></li>
				<li><a href="bookorders.php">Books Orders </a></li>
				<li><a href="orderstatus.php">Order Status </a></li>
				
			</ul>
		</div>
		<div class="menu-bg" id="menu-bg"></div>
		<script>
 		function onClickMenu(){
		document.getElementById("menu").classList.toggle("change");
		document.getElementById("nav").classList.toggle("change");
	
		document.getElementById("menu-bg").classList.toggle("change-bg");
}
		</script>
		<div class="">
		<h1 class="hed">Admin Panel<h1></div>
		<hr color="white">
<?php session_start(); 
 try {
    $db = new PDO('mysql:host=localhost;dbname=bookstore;charset=utf8', 'root', '');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Ensure category table exists
    $db->exec("CREATE TABLE IF NOT EXISTS category (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL UNIQUE
    ) ENGINE=InnoDB");

    // Ensure product table exists
    $db->exec("CREATE TABLE IF NOT EXISTS product (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        price DECIMAL(10,2) NOT NULL,
        description TEXT,
        createOn TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        display TINYINT(1) DEFAULT 1,
        category_id INT NULL,
        image VARCHAR(255),
        book_file VARCHAR(255),
        preview_file VARCHAR(255),
        CONSTRAINT fk_product_category FOREIGN KEY (category_id)
        REFERENCES category(id) ON DELETE SET NULL
    ) ENGINE=InnoDB");

    // Ensure category_id column + FK exist if product table existed earlier without them
    $columnExists = $db->query("SHOW COLUMNS FROM product LIKE 'category_id'")->rowCount() > 0;
    if (!$columnExists) {
        $db->exec("ALTER TABLE product ADD COLUMN category_id INT NULL");
        try {
            $db->exec("ALTER TABLE product ADD CONSTRAINT fk_product_category 
                       FOREIGN KEY (category_id) REFERENCES category(id) 
                       ON DELETE SET NULL");
        } catch (PDOException $e) {
            if ($e->getCode() == '23000') {
                $db->exec("ALTER TABLE product DROP FOREIGN KEY fk_product_category");
                $db->exec("ALTER TABLE product ADD CONSTRAINT fk_product_category 
                           FOREIGN KEY (category_id) REFERENCES category(id) 
                           ON DELETE SET NULL");
            } else {
                throw $e;
            }
        }
    }
    
    // Ensure display status is set correctly when adding books
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
        try {
            // Handle file uploads first
            $photoPath = '../pic/book/' . basename($_FILES['photo']['name']);
            move_uploaded_file($_FILES['photo']['tmp_name'], $photoPath);

            $bookPath = '../books/' . basename($_FILES['book_file']['name']);
            move_uploaded_file($_FILES['book_file']['tmp_name'], $bookPath);

            $previewPath = null;
            if (!empty($_FILES['preview_file']['name'])) {
                $previewPath = '../previews/' . basename($_FILES['preview_file']['name']);
                move_uploaded_file($_FILES['preview_file']['tmp_name'], $previewPath);
            }

            // Validate category
            $categoryId = $_POST['category'];
            if (empty($categoryId)) {
                throw new Exception("Category is required");
            }

            // Check if category exists
            $stmtCheck = $db->prepare("SELECT id FROM category WHERE id = ?");
            $stmtCheck->execute([$categoryId]);
            if ($stmtCheck->rowCount() === 0) {
                throw new Exception("Invalid category selected");
            }

            // Insert book with display=1 by default
            $stmt = $db->prepare("INSERT INTO product 
                (title, price, description, image, book_file, preview_file, category_id, display) 
                VALUES (?, ?, ?, ?, ?, ?, ?, 1)");
            
            $stmt->execute([
                $_POST['title'],
                $_POST['price'],
                $_POST['description'],
                $photoPath,
                $bookPath,
                $previewPath,
                $categoryId,  // Use the validated category ID
                1            // Explicit display status
            ]);

            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Book added successfully!'];
            header('Location: books.php');
            exit;
        } catch (Exception $e) {
            $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Error adding book: ' . $e->getMessage()];
            header('Location: books.php');
            exit;
        }
    }
} catch (Exception $e) {
    die("Database error: " . $e->getMessage());
}

 if(isset($_SESSION['name'])==false)
 { ?><div class="text-center">
  <h1><a href="../login/login.php" style="color:red;">Please Login First</a></h1></div><?php
 }
 else{
?>
<div class="text-center">
    <?php if (!empty($_SESSION['flash'])): ?>
        <div class="alert alert-<?php echo $_SESSION['flash']['type'] === 'success' ? 'success' : 'danger'; ?>">
            <?php echo htmlspecialchars($_SESSION['flash']['msg']); ?>
        </div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>
</div>
<h4><a href="template/logout.php" style="float:right;padding-right:50px;">Logout</h4></a>
		<!----------------------------------------------------------------->
		<div class="container">
    <div class="text-center">
        <h2 style="margin-top: 0px; padding-top: 0; padding-left: 5px;color:white; ">Update your Book</h2>
    </div>
    <br>
	
	<!----------------------------------------------------------------------------->
	   
   <table class="table table-hover">
     <thead>
        <tr>
            <td>Id</td>
            <td>Title</td>
            <td>Price</td>
            <td>Category</td>
            <td>Description</td>
            <td>Image</td>
            <td>Book File</td>
            <td>Preview File</td>
            <td>CreateOn</td>
            <td>Display</td>
            <td>Update</td>
            <td>Remove</td>
        </tr>
    </thead>
    <tbody>
    <?php
        try {
            // Modified query to properly join with category table
            $stmt = $db->query("
                SELECT p.*, c.name as category_name 
                FROM product p 
                LEFT JOIN category c ON p.category_id = c.id
                ORDER BY p.id DESC
            ");
            if ($stmt->rowCount() > 0) {
                while($row = $stmt->fetch()) {    
                    // Ensure display status is properly handled
                    $displayStatus = ($row['display'] == 1) ? 'Yes' : 'No';
                    $displayClass = ($row['display'] == 1) ? 'text-success' : 'text-danger';
    ?>
        <tr> 
            <td><?php echo htmlspecialchars($row['id'] ?? ''); ?></td>
            <td><?php echo htmlspecialchars($row['title'] ?? ''); ?></td>
            <td><?php echo htmlspecialchars($row['price'] ?? ''); ?></td>
            <td><?php echo htmlspecialchars($row['category_name'] ?? 'Uncategorized'); ?></td>
            <td><?php echo substr(htmlspecialchars($row['description'] ?? ''), 0, 60) . '...'; ?></td>
            <td>
                <a href="<?php echo str_replace('../', '', htmlspecialchars($row['image'] ?? '')); ?>" 
                   target="_blank" 
                   class="btn btn-sm btn-info">
                   View Image
                </a>
            </td>
            <td>
                <a href="<?php echo str_replace('../', '', htmlspecialchars($row['book_file'] ?? '')); ?>" 
                   target="_blank" 
                   class="btn btn-sm btn-primary"
                   download>
                   Download Book
                </a>
            </td>
            <td>
                <?php if (!empty($row['preview_file'])): ?>
                    <a href="<?php echo str_replace('../', '', htmlspecialchars($row['preview_file'])); ?>" 
                       target="_blank" 
                       class="btn btn-sm btn-secondary"
                       download>
                       Download Preview
                    </a>
                <?php else: ?>
                    <span class="text-muted">N/A</span>
                <?php endif; ?>
            </td>
            <td><?php echo htmlspecialchars($row['createOn'] ?? ''); ?></td>
            <td class="<?php echo $displayClass; ?>"><?php echo $displayStatus; ?></td>
            <td> 
                <form action="UpdatePage.php" method="post">
                    <input type="hidden" name="edit_id" value="<?php echo htmlspecialchars($row['id'] ?? ''); ?>"/>
                    <button type="submit" value="submit" class="btn btn-success" name="edit_btn">Edit</button>
                </form>
            </td>
            <td> 
                <form action="template/BookremoveQuery.php" method="post">
                    <input type="hidden" name="remove_id" value="<?php echo htmlspecialchars($row['id'] ?? ''); ?>"/>
                    <button type="submit" value="submit" class="btn btn-danger" name="remove_btn">Remove</button>
                </form>
            </td>
        </tr>
    <?php
                }
            } else {
                echo '<tr><td colspan="12" class="text-center">No books found</td></tr>';
            }
        } catch (PDOException $e) {
            echo '<tr><td colspan="12" class="text-center">Error loading books: ' . htmlspecialchars($e->getMessage()) . '</td></tr>';
        }
    ?>
    </tbody>
</table><br><br>
	<!----------------------------------------------------------------------------->
	<div class="text-center">
    <h2 style="margin-top: 0px; padding-top: 0; padding-left: 5px;color:white; ">Manage Categories</h2>
</div><hr color="white">

<div class="row">
    <div class="col-md-6">
        <h4>Add New Category</h4>
        <form action="template/CategoryinsertQuery.php" method="POST">
            <div class="form-group">
                <label>Category Name</label>
                <input type="text" class="form-control" name="category_name" required />
            </div>
            <button type="submit" name="submit" class="btn btn-primary">Add Category</button>
        </form>
    </div>
    <div class="col-md-6">
        <h4>Existing Categories</h4>
        <table class="table table-bordered">
            <tr><th>ID</th><th>Name</th><th>Action</th></tr>
            <?php
            $categories = $db->query("SELECT * FROM category");
            while($category = $categories->fetch()) {
                echo '<tr>
                    <td>'.$category['id'].'</td>
                    <td>'.$category['name'].'</td>
                    <td>
                        <form action="template/CategoryremoveQuery.php" method="post" style="display:inline;">
                            <input type="hidden" name="category_id" value="'.$category['id'].'"/>
                            <button type="submit" class="btn btn-danger btn-sm">Remove</button>
                        </form>
                    </td>
                </tr>';
            }
            ?>
        </table>
    </div>
</div>
	<!----------------------------------------------------------------------------->
	 
<div class="text-center">
        <h2 style="margin-top: 0px; padding-top: 0; padding-left: 5px;color:white; ">Add a Product</h2>
    </div><hr color="white">

	 <form action="template/BookinsertQuery.php" method="POST" enctype="multipart/form-data"> 
 
  <div class="form-row" >
 
    <div class="form-group col-md-8">
      <label >Title</label>
      <input type="text" class="form-control" name="title" required />
    </div>
    <div class="form-group col-md-4">
      <label >Price</label>
      <input type="number" class="form-control" name="price" min="0" required />
    </div>
    
  </div>
  <div class="form-group">
  <label>Category</label>
  <select class="form-control" name="category" required style="background-color: #333; color: white;">
    <option value="" style="background-color: #333; color: white;">Select a category</option>
    <?php
    $categories = $db->query("SELECT * FROM category");
    while($category = $categories->fetch()) {
        echo '<option value="'.$category['id'].'" style="background-color: #333; color: white;">'.$category['name'].'</option>';
    }
    ?>
  </select>
</div>
<div class="form-group">
    <label >Description</label>
    <textarea class="form-control" rows="3" name="description" required></textarea>
  </div>
  <div class="form-row" >
  <div class="form-group col-md-4">
    <label >Image</label>
    <p>upload Photo:&nbsp;&nbsp;
      <input type="file" name="photo" accept="image/*" required />
    </p>
  </div>
  <div class="form-group col-md-4">
    <label>Book file (PDF)</label>
    <input type="file" name="book_file" accept="application/pdf" required />
  </div>
  <div class="form-group col-md-4">
    <label>Preview file (PDF, optional)</label>
    <input type="file" name="preview_file" accept="application/pdf" />
  </div>
</div>
  <div class="form-group">
    <div class="form-check">
      <input class="form-check-input" type="checkbox" required />
      <label class="form-check-label" for="gridCheck">
        Confirm
      </label>
    </div>
  </div>
  <button type="submit" name="submit" value="submit" class="btn btn-primary">Add</button>&nbsp;<button type="reset" class="btn btn-primary" value="clear" >Reset</button>
</form>

<?php } ?></body>
</html>