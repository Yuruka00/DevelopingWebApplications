<?php
session_start();
?>

<html>

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="shortcut icon" href="images/icons/page-icon.png" type="image/x-icon">
	<title>ТРИА Новости</title>
	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="css/bootstrap.min.css">

	<!-- Page CSS -->
	<link rel="stylesheet" href="css/style.css">
</head>

<body>
	<div class="container">
		<div class="row h-100">
			<div class="col-12 col-md-6 col-lg-4 m-auto p-0 bg-white rounded-top">
				<a href="index.php"><h3 class="rounded-top bg-light text-center text-dark p-1">ТРИА Новости</h3></a>
                <?php 
                    if(isset($_SESSION['msg'])){
                        echo '<p class="text-center text-danger">'.$_SESSION['msg'].'</p>';
                    }
                    unset($_SESSION['msg']);
                ?>
				<form action="includes/reg-check.php" class="px-2" method="post">
					<div class="mb-3">
						<label for="exampleInputEmail1" class="form-label">Логин</label>
						<input type="login" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="login">
					</div>
					<div class="mb-3">
						<label for="exampleInputPassword1" class="form-label">Пароль</label>
						<input type="password" class="form-control" id="exampleInputPassword1" name="pass">
					</div>
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label">Подтверждение пароля</label>
						<input type="password" class="form-control" id="exampleInputPassword1" name="conf-pass">
						<div id="emailHelp" class="form-text">Ваши пароли в надёжных руках</div>
					</div>
					<div class="d-flex">
						<button type="submit" class="btn btn-success">Зарегистрироваться</button>
						<a href="login.php" type="button" class="btn btn-light ms-auto">Войти</a>
					</div>
				</form>
			</div>
		</div>
	</div>
</body>

</html>