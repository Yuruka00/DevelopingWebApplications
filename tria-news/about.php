<?php
require_once("includes/connect.php");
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
		<?php include("header.php"); ?>

		<section class="bg-white">
			<div class="container">
				<div class="row justify-content-center">
					<div class="col-10 text-center border-bottom border-secondary mb-2">
						<h4 class="fw-bold m-0 mt-3">О проекте</h4>
					</div>
					<div class="col-10 text-center my-text">
						<p>
							"ТРИА НОВОСТИ" - главный новостной портал России с уникальными статьями, написанными экспертами в своих сферах. Все заголовки проходят прооверку перед публикацией. На сайте вы можете найти самую актуальную новостную повестку, а также просмотреть новостной архив за прошедшие годы.
						</p>
						<p>Главный редактор: Катя Хамитова</p>
							<p>Наш корреспондент: Артём Клычков</p>
							<p>Адрес электронной почты Редакции: tria_news@gmail.com</p>
							<p>По вопросам размещения пресс-релизов и рекламы: katya_hamitova@mail.ru</p>
							<p>Телефон Редакции: +7 913 234 33 23</p>
							<p class="mt-5 text-secondary ">Чтобы связаться с редакцией или сообщить обо всех замеченных ошибках, воспользуйтесь формой обратной связи.</p>
							<img src="opop.gif" class="rounded-pill m-4 p-0" alt="я джифка">
							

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