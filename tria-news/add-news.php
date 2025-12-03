<?php
require_once ("includes/connect.php");
require_once ("includes/is-admin-check.php");
?>


<!DOCTYPE html>
<html lang="en">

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
    <!-- Main container -->
    <div class="my-container my-0 my-md-2 my-xl-5">
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
			<div class="container-fluid">
				<a class="navbar-brand" href="index.php"><i class="fa-solid fa-chart-simple me-2"></i>ТРИА Новости</a>
				<button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse"
					data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
					aria-expanded="false" aria-label="Toggle navigation">
					<span class="navbar-toggler-icon"></span>
				</button>
				<div class="collapse navbar-collapse" id="navbarSupportedContent">
					<ul class="navbar-nav me-auto mb-2 mb-lg-0">
						<li class="nav-item">
							<a class="nav-link" aria-current="page" href="index.php">Главная</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="about.php">О нас</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="#footer">Контакты</a>
						</li>
						<li class="nav-item dropdown">
							<?php
							if (isset ($_SESSION['login'])):
								?>
								<a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
									aria-expanded="false">

									<?= $_SESSION['login'] ?>
								</a>
								<ul class="dropdown-menu">
									<li><a class="dropdown-item" href="includes/exit.php">Выйти</a></li>
									<?php
									if ($_SESSION['usr_type'] == 1):
										?>
										<li><a class="dropdown-item text-warning" href="add-news.php">Добавить новость</a></li>
										<?php
									endif;
									?>
								</ul>
								<?php
							else:
								?>
								<a class="nav-link" href="login.php">Войти</a>
								<?php
							endif;
							?>
						</li>
					</ul>
					<form class="d-flex my-navbar-search" role="search">
						<input class="form-control me-2" type="search" placeholder="Поиск..." aria-label="Поиск">
						<button class="btn btn-outline-primary my-search-btn" type="submit">Найти</button>
					</form>
				</div>
			</div>
		</nav>


        <section class="bg-white">
            <div class="container">

                <div class="row">

                    <div class="col-12 col-lg-10 mx-auto py-3">
                        <form action="includes/add-news.php" method="post"
                            enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-12 col-md-4 mb-2">
                                    <label for="exampleInputEmail1">Дата</label>
                                    <input type="text" class="form-control" placeholder="дд.мм.гггг"
                                         name="date">
                                </div>
                                <div class="col-12 col-md-4  mb-2">
                                    <label for="exampleInputEmail1">Категория</label>
                                    <input type="text" class="form-control" placeholder=""
                                         name="category">
                                </div>
                                <div class="col-12 col-md-4 mb-2">
                                    <label for="exampleInputEmail1">Просмотры</label>
                                    <input type="text" class="form-control" placeholder="" 
                                        name="views">
                                </div>
                            </div>
                            <div class="form-group mb-2">
                                <label for="exampleInputEmail1">Краткое описание</label>
                                <textarea class="form-control" id="exampleFormControlTextarea1" rows="2"
                                    name="short_desc"></textarea>
                            </div>
                            <div class="form-group my-2">
                                <label for="exampleInputEmail1">Изображение</label>
                                <input type="hidden" name="MAX_IMG_SIZE" value="30000" />
                                <input type="file" name="user_img" class="form-control-file"
                                    id="exampleFormControlFile1">
                            </div>
                            <div class="form-group mb-3">
                                <label for="exampleFormControlTextarea1">Текст статьи</label>
                                <textarea class="form-control" id="exampleFormControlTextarea1" rows="6"
                                    name="desc"></textarea>
                            </div>
                            <button type="submit" class="btn btn-success">Добавить новость</button>
                        </form>
                        <?php
                        if (isset ($_SESSION['msg'])) {
                            echo '<p class="text-center ' . $_SESSION['msg_color'] . '">' . $_SESSION['msg'] . '</p>';
                        }
                        unset($_SESSION['msg']);
                        ?>
                    </div>
                </div>


            </div>
        </section>

        <!-- Footer -->
        <?php include("footer.php"); ?>
    </div>

    <!-- Font Awesome -->
    <script src="https://kit.fontawesome.com/5717d418da.js" crossorigin="anonymous"></script>
    <!-- Bootstrap JS -->
    <script src="js/bootstrap.bundle.min.js"></script>
</body>

</html>