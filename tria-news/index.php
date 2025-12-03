<?php
require_once ("includes/connect.php");

//Получение текущей страницы из get запроса. Если таковой нет, то устанавливается страница 1 //
$page = isset($_GET["page"]) ? intval($_GET["page"]) : 1;

// Количество новостных карточек в основном блоке //
$limit = 10;
// Смещение в таблице с новостями в базе данных
$offset = ($page - 1) * $limit;

// Подсчёт максимального количества страниц с новостями //
$stmt = $mysql->prepare("SELECT count(*) FROM articles");
$stmt->execute();
$art_count = $stmt->get_result()->fetch_row()[0];
$max_page = intdiv($art_count, $limit) + boolval($art_count % $limit);
// --------------------------------------------------- //

// Выборка новостей с учётом смещения и лимита, отсортированная по дате //
$stmt = $mysql->prepare("SELECT * FROM articles ORDER by date DESC LIMIT ? OFFSET ?");
$stmt->bind_param("ii", $limit, $offset);
$stmt->execute();
$posts = $stmt->get_result();

// Количество новостей на странице //
$on_page_count = $posts->num_rows;
//Счётчик для вывода новостей //
$index = 1;
// -------------------------------------------------------------------- //

// Данные для слайдера внизу страницы //
$slider_limit = 9;
$stmt = $mysql->prepare("SELECT * FROM articles WHERE id mod ? = 0 ORDER by date DESC LIMIT ?");
$stmt->bind_param("ii", $slider_limit, $slider_limit);
$stmt->execute();
$slider_posts = $stmt->get_result();
// ------------------------------- //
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

	<!-- Carousel CSS -->
	<link rel="stylesheet" href="css/carousel.css">
	<link rel="stylesheet" href="css/swiper-bundle.min.css">
</head>

<body>
	<!-- Main container -->
	<div class="my-container my-0 my-md-2 my-xl-5">
		<!-- Navbar -->
		<?php include ("header.php"); ?>

		<?php if ($page <= $max_page): ?>
			<?php if($page == 1) include_once("components/photo_competition/index.php")?>


			<!-- Main news -->
			<section class="my-main-news shadow">
				<div class="container py-4 px-3">
					<div class="row">

						<!-- Автоматический вывод новостей -->
						<?php
						foreach ($posts as $post):
							?>
							<?php
							if ($index % 5 == 0 || ($index + 1) % 5 == 0):
								?>
								<div class="col-12 col-lg-6 p-2">
									<a href="article.php?id=<?= $post['id'] ?>" class="card my-card2 m-auto h-100">
										<div class="row g-0 h-100">
											<div class="col-md-7">
												<div class="card-body py-2 position-relative h-100">
													<h5 class="card-title my-card2-category">
														<?= $post['category'] ?>
													</h5>
													<p class="card-text my-card2-text lh-sm fw-bold mb-4">
														<?= $post['short_description'] ?>
													</p>
													<div
														class="my-card2-bottom-line d-flex text-secondary position-absolute bottom-0 mb-2">
														<div class="me-4 mt-auto">
															<?= date("d.m.Y", strtotime($post['date'])) ?>
														</div>
														<div class="d-flex">
															<img src="images/icons/eye.png" alt="" class="my-card2-icon me-2">
															<div>

																<?= $post['views'] ?>
																<?php
																if ($post['views'] % 10 > 4 || $post['views'] % 10 == 0):
																	?>
																	просмотров
																	<?php
																elseif ($post['views'] % 10 == 1):
																	?>
																	просмотр
																	<?php
																else:
																	?>
																	просмотра
																	<?php
																endif;
																?>

															</div>
														</div>
													</div>
												</div>
											</div>
											<div class="col-md-5 p-2">
												<img src="<?= $post['img'] ?>" class="img-fluid rounded-3 my-card3-img" alt="...">
											</div>
										</div>
									</a>
								</div>
								<?php
							else:
								?>
								<div class="col-12 col-lg-4 col-xl-4 p-2">
									<!-- Card Example-->
									<a href="article.php?id=<?= $post['id'] ?>" class="card my-card2">
										<img src="<?= $post['img'] ?>" class="card-img-top my-card2-img" alt="...">
										<div class="card-body py-2 position-relative">
											<h5 class="card-title my-card2-category">
												<?= $post['category'] ?>
											</h5>
											<p class="card-text my-card2-text lh-sm fw-bold mb-4">
												<?= $post['short_description'] ?>
											</p>
											<div class="my-card2-bottom-line d-flex text-secondary position-absolute bottom-0 mb-2">
												<div class="me-4 mt-auto">
													<?= date("d.m.Y", strtotime($post['date'])) ?>
												</div>
												<div class="d-flex">
													<img src="images/icons/eye.png" alt="" class="my-card2-icon me-2">
													<div>
														<?= $post['views'] ?>
														<?php
														if ($post['views'] % 10 > 4 || $post['views'] % 10 == 0):
															?>
															просмотров
															<?php
														elseif ($post['views'] % 10 == 1):
															?>
															просмотр
															<?php
														else:
															?>
															просмотра
															<?php
														endif;
														?>
													</div>
												</div>
											</div>
										</div>
									</a>
								</div>
								<?php
							endif;
							?>
							<?php
							$index++;
						endforeach;
						?>
						<!-- ------------------------------------------------------------------------------ -->




					</div>
				</div>

			</section>

			<!-- Page Navigation -->
			<section>
				<?php
				if ($max_page < 8):
					?>
					<nav aria-label="Пример навигации по страницам" class="bg-white m-0 p-2">
						<ul class="pagination justify-content-center">
							<?php
							for ($i = 1; $i <= $max_page; $i++):
								?>
								<li class="page-item"><a class="page-link <?php if ($page == $i): ?> bg-light <?php endif; ?>"
										href="?page=<?= $i ?>">
										<?= $i ?>
									</a></li>
								<?php
							endfor;
							?>
						</ul>
					</nav>
					<?php
				elseif ($page < 5):
					?>
					<nav aria-label="Пример навигации по страницам" class="bg-white m-0 p-2">
						<ul class="pagination justify-content-center">
							<?php
							for ($i = 1; $i <= $page + 2; $i++):
								?>
								<li class="page-item"><a class="page-link <?php if ($page == $i): ?> bg-light <?php endif; ?>"
										href="?page=<?= $i ?>">
										<?= $i ?>
									</a></li>
								<?php
							endfor;
							?>
							<?php
							if ($max_page - $page > 2):
								?>
								<li class="page-item page-link">...</li>
								<li class="page-item"><a class="page-link" href="?page=<?= $max_page ?>">
										<?= $max_page ?>
									</a></li>
								<?php
							endif;
							?>
						</ul>
					</nav>
					<?php
				elseif ($page < $max_page - 3):
					?>
					<nav aria-label="Пример навигации по страницам" class="bg-white m-0 p-2">
						<ul class="pagination justify-content-center">
							<li class="page-item"><a class="page-link" href="?page=1">1</a></li>
							<li class="page-item page-link">...</li>
							<?php
							for ($i = $page - 2; $i <= $page + 2; $i++):
								?>
								<li class="page-item"><a class="page-link <?php if ($page == $i): ?> bg-light <?php endif; ?>"
										href="?page=<?= $i ?>">
										<?= $i ?>
									</a></li>
								<?php
							endfor;
							?>
							<li class="page-item page-link">...</li>
							<li class="page-item"><a class="page-link" href="?page=<?= $max_page ?>">
									<?= $max_page ?>
								</a></li>
						</ul>
					</nav>
					<?php
				else:
					?>
					<nav aria-label="Пример навигации по страницам" class="bg-white m-0 p-2">
						<ul class="pagination justify-content-center">
							<li class="page-item"><a class="page-link" href="?page=1">1</a></li>
							<li class="page-item page-link">...</li>

							<?php
							for ($i = $page - 2; $i <= $max_page; $i++):
								?>
								<li class="page-item"><a class="page-link <?php if ($page == $i): ?> bg-light <?php endif; ?>"
										href="?page=<?= $i ?>">
										<?= $i ?>
									</a></li>
								<?php
							endfor;
							?>
						</ul>
					</nav>
					<?php
				endif;
				?>
			</section>
			
			<!-- Slider (Carousel) -->
			<section class="carousel px-5">
				<div class="swiper-container mySwiper">
					<div class="swiper-wrapper my-4">
						<?php foreach ($slider_posts as $slider_post): ?>
							<a href="article.php?id=<?= $slider_post['id'] ?>" class="swiper-slide rounded-4">
								<div class="my-slider-overlay p-3 mb-3 text-white">
									<?= $slider_post['short_description'] ?>
								</div>
								<div class="my-slider-overlay2 px-3 pb-1 text-white">
									<?= date("d.m.Y", strtotime($slider_post['date'])) ?>
								</div>
								<img src="<?= $slider_post['img'] ?>" alt="" class="carousel-img">
							</a>
						<?php endforeach; ?>
					</div>
					<div class="swiper-button-next"></div>
					<div class="swiper-button-prev"></div>
					<div class="swiper-pagination"></div>
				</div>
			</section>
		<?php else: ?>
			<div class="text-center fw-bold py-5 bg-white">Такой страницы не существует</div>
		<?php endif; ?>


		<!-- Footer -->
		<?php include ("footer.php"); ?>
	</div>

	<!-- Font Awesome -->
	<script src="https://kit.fontawesome.com/5717d418da.js" crossorigin="anonymous"></script>
	<!-- Bootstrap JS -->
	<script src="js/bootstrap.bundle.min.js"></script>
	<!-- Carousel JS -->
	<script src="js/swiper-bundle.min.js"></script>
	<script src="js/carousel.js"></script>

	<!-- Functions and feauters js -->
	<script src="js/main.js"></script>
</body>

</html>