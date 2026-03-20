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
				<li><a href="../adminhome.php">Home</a></li>
				<li><a href="../admincamps.php">Camp</a></li>
				<li><a href="../admincampenrollment.php">CampEnrollments</a></li>
				<li><a href="../adminbook/adminbooks.php">Books</a></li>
				<li><a href="../bookorders/bookorders.php">Books Orders </a></li>
				<li><a href="../orderstatus/orderstatus.php">Order Status </a></li>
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
		<hr>
		
<!------------------------------------------------------------------------------------------->
<div class="container">
<div class="text-center">
        <h2 style="margin-top: 0px; padding-top: 0; padding-left: 5px;color:white; ">Update a Product</h2>
    </div><hr color="white">
	
	 <?php
session_start(); // Add session_start at the beginning 
if (!isset($_SESSION['name'])) {
    header('Location: ../login/login.php');
    exit;
}

try {
    $db = new PDO('mysql:host=localhost;dbname=bookstore;charset=utf8', 'root', '');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (isset($_POST['edit_id'])) {
        $id = $_POST['edit_id'];
        
        // Fetch book details
        $stmt = $db->prepare("SELECT p.*, c.name as category_name 
                            FROM product p 
                            LEFT JOIN category c ON p.category_id = c.id 
                            WHERE p.id = ?");
        $stmt->execute([$id]);
        $book = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$book) {
            $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Book not found'];
            header('Location: books.php');
            exit;
        }
    } else {
        $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Invalid request'];
        header('Location: books.php');
        exit;
    }
} catch (Exception $e) {
    die("Database error: " . $e->getMessage());
}
?>
<html>
<head>
    <title>Update Book</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/styleAdmin.css" type="text/css">
</head>
<body>
    <div class="container">
        <h2>Update Book</h2>
        <form action="template/BookupdateQuery.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($book['id']); ?>">
            
            <div class="form-group">
                <label>Title</label>
                <input type="text" class="form-control" name="title" 
                       value="<?php echo htmlspecialchars($book['title']); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Price</label>
                <input type="number" class="form-control" name="price" 
                       value="<?php echo htmlspecialchars($book['price']); ?>" min="0" required>
            </div>
            
            <div class="form-group">
                <label>Category</label>
                <select class="form-control" name="category" required>
                    <?php
                    $categories = $db->query("SELECT * FROM category");
                    while($category = $categories->fetch()) {
                        $selected = ($category['id'] == $book['category_id']) ? 'selected' : '';
                        echo '<option value="'.$category['id'].'"style="background-color: #333; color: white;" '.$selected.'>'.$category['name'].'</option>';
                    }
                    ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>Description</label>
                <textarea class="form-control" rows="3" name="description" required>
                    <?php echo htmlspecialchars($book['description']); ?>
                </textarea>
            </div>
            
            <div class="form-group">
                <label>Current Image</label>
                <img src="<?php echo htmlspecialchars($book['image']); ?>" style="max-width: 200px;">
                <p>Upload new image (optional):</p>
                <input type="file" name="photo" accept="image/*">
            </div>
            
            <div class="form-group">
                <label>Current Book File</label>
                <p><?php echo basename($book['book_file']); ?></p>
                <p>Upload new book file (optional):</p>
                <input type="file" name="book_file" accept="application/pdf">
            </div>
            
            <div class="form-group">
                <label>Current Preview File</label>
                <p><?php echo !empty($book['preview_file']) ? basename($book['preview_file']) : 'N/A'; ?></p>
                <p>Upload new preview file (optional):</p>
                <input type="file" name="preview_file" accept="application/pdf">
            </div>
            
            <div class="form-group">
                <label>Display Status</label>
                <select class="form-control" name="display">
                    <option value="1" <?php echo $book['display'] == 1 ? 'selected' : ''; ?>>Yes</option>
                    <option value="0" <?php echo $book['display'] == 0 ? 'selected' : ''; ?>>No</option>
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="books.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
	</div>
	</body>
</html>