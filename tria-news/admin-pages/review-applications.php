<?php
require_once ('../includes/connect.php');
require_once ('../includes/is-admin-check.php');

// Получение массива с категориями //
$stmt = $mysql->prepare('SELECT * FROM competition_categories');
$stmt->execute();
$categories = $stmt->get_result();
// ---------------------- //




?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../images/icons/page-icon.png" type="image/x-icon">
    <title>ТРИА Новости</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../css/bootstrap.min.css">

    <!-- Page CSS -->
    <link rel="stylesheet" href="../css/style.css">

    <!-- Carousel CSS -->
    <link rel="stylesheet" href="../css/carousel.css">
    <link rel="stylesheet" href="../css/swiper-bundle.min.css">
</head>

<body>
    <!-- Main container -->
    <div class="container my-containermy-0 my-md-2 my-xl-5">
        <!-- Navbar -->
        <?php include ("../header.php"); ?>


        <section>
            <div class="col-12 m-auto py-3 bg-white">
                <div class="row">
                    <div class="col-12 col-lg-10 m-auto p-4">

                        <!-- Перебор Категорий -->
                        <?php foreach ($categories as $category): ?>
                            <?php
                            // Получение массива с карточками участников //
                            $accepted = 0;
                            $stmt = $mysql->prepare('SELECT * FROM competitors WHERE category = ? AND accepted = ?');
                            $stmt->bind_param('ii', $category['id'], $accepted);
                            $stmt->execute();
                            $participants = $stmt->get_result();
                            // ----------------------------------------- //
                            ?>
                            <h5><b><?=$category['title']?></b> - <?=$participants->num_rows?> заявок</h5>
                            <!-- Перебор карточек участников -->
                            <?php foreach ($participants as $participant): ?>
                                <?php


                                // Разбиение массива с путями к картинкам на части //
                                $imgs = explode(' ', $participant['imgs']);

                                // Получение информации о авторе карточки //
                                $stmt = $mysql->prepare('SELECT * FROM users WHERE id = ?');
                                $stmt->bind_param('i', $participant['author_id']);
                                $stmt->execute();
                                $author = mysqli_fetch_assoc($stmt->get_result());
                                // ------------------------------------- //
                        

                                ?>


                                <!-- Карточка участника -->
                                <div class="col-12 participant-card p-2 rounded-2 border border-2 mb-3 shadow-sm bg-light">

                                    <!-- Блок с фотографиями -->
                                    <div class="col-12">
                                        <div class="row justify-content-around">
                                            <?php for ($i = 0; $i < count($imgs); $i++): ?>
                                                <div class="col-md-4 mb-4">
                                                    <?php if ($imgs[$i] != ''): ?>
                                                        <img class="participant_card_img rounded-2" src="<?= '../' . $imgs[$i] ?>"
                                                            alt="Карточка не смогла загрузиться :(">
                                                    <?php endif; ?>

                                                </div>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                    <!-- ------------------- -->

                                    <hr class="mt-0">

                                    <!-- Комментарий карточки, информация об авторе -->
                                    <p class=""><?= $participant['comment'] ?></p>
                                    <div class="d-flex align-items-center">
                                            
                                            <p class="m-0 me-2 "><b>Автор: <?= $author['login'] ?> </b></p>


                                            <a href="includes/review-accept.php?pid=<?=$participant['id']?>&acc=1" class="ms-auto btn btn-light border border-success border-3 text-success shadow me-2" ?>
                                                Принять
                                            </a>
                                            <a href="includes/review-accept.php?pid=<?=$participant['id']?>&acc=0" class="btn btn-danger border border-danger border-3 text-white shadow" ?>
                                                Отклонить
                                            </a>
                                        </div>
                                </div>
                                <!-- --------------------------- -->



                            <?php endforeach; ?>
                        <?php endforeach; ?>

                    </div>
                </div>
            </div>
        </section>


        <!-- Footer -->
        <?php include ("../footer.php"); ?>
    </div>

    <!-- Font Awesome -->
    <script src="https://kit.fontawesome.com/5717d418da.js" crossorigin="anonymous"></script>
    <!-- Bootstrap JS -->
    <script src="../js/bootstrap.bundle.min.js"></script>
    <!-- Carousel JS -->
    <script src="../js/swiper-bundle.min.js"></script>
    <script src="../js/carousel.js"></script>
    <script src="../js/main.js"></script>
</body>

</html>