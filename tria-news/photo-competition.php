<?php
require_once ("includes/connect.php");


// Информация о категории //
$category_id = isset($_GET['id']) ? $_GET['id'] : 0;
$stmt = $mysql->prepare('SELECT * FROM competition_categories WHERE id = ?');
$stmt->bind_param('i', $category_id);
$stmt->execute();
$category = mysqli_fetch_assoc($stmt->get_result());
// ---------------------- //

// Информация о победителе //
if (isset($category['winner_id'])) {
    $winner_id = $category['winner_id'];
    $winner_id == 0 ? $winner_count = 0 : $winner_count = 1;
} else {
    $winner_count = 0;
}

if ($winner_count != 0) {
    $stmt = $mysql->prepare('SELECT * FROM competitors WHERE id = ?');
    $stmt->bind_param('i', $winner_id);
    $stmt->execute();
    $winner = mysqli_fetch_assoc($stmt->get_result());

    $stmt = $mysql->prepare('SELECT * FROM users WHERE id = ?');
    $stmt->bind_param('i', $winner['author_id']);
    $stmt->execute();
    $winner_author = mysqli_fetch_assoc($stmt->get_result());

    $winner_imgs = explode(' ', $winner['imgs']);
}
/*
elseif(time() >= strtotime($category['ex_date']))
{
    $winner_count = 1;
    $stmt = $mysql->prepare('SELECT * FROM competitors WHERE votes = (SELECT MAX(votes) FROM competitors) and category = ?');
    $stmt->bind_param('i', $category_id);
    $stmt->execute();
    $winner = mysqli_fetch_assoc($stmt->get_result());
    $winner_id = $winner['id'];

    $stmt = $mysql->prepare('UPDATE competition_categories SET winner_id = ? WHERE id = ?');
    $stmt->bind_param('ii', $winner['author_id'], $category_id);
    $stmt->execute();

    $stmt = $mysql->prepare('SELECT * FROM users WHERE id = ?');
    $stmt->bind_param('i', $winner['author_id']);
    $stmt->execute();
    $winner_author = mysqli_fetch_assoc($stmt->get_result());

    $winner_imgs = explode(' ', $winner['imgs']);
}
*/
// ------------------------------------------------- //


// Получение массива с карточками участников //
$accepted = 1;
if (isset($_GET['sort']) && ($_GET['sort'] == 'date_stamp' || $_GET['sort'] == 'votes')) {
    $stmt = $mysql->prepare('SELECT * FROM competitors WHERE category = ? AND accepted = ? ORDER by ' . $_GET['sort'] . ' DESC');
} else {
    $stmt = $mysql->prepare('SELECT * FROM competitors WHERE category = ? AND accepted = ?');
}

$stmt->bind_param('ii', $category_id, $accepted);
$stmt->execute();
$participants = $stmt->get_result();
// ----------------------------------------- //



// Получение информации о поставленном лайке в этой категории //
if (isset($_SESSION['id'])) {
    $user_id = $_SESSION['id'];
    $stmt = $mysql->prepare('SELECT * FROM votes WHERE category_id = ? AND user_id= ?');
    $stmt->bind_param('ii', $category_id, $user_id);
    $stmt->execute();
    $like = mysqli_fetch_assoc($stmt->get_result());
}
// ---------------------------------------------------------- //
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

        <section>
            <div class="col-12 m-auto py-3 bg-white">
                <div class="row">
                    <div class="col-12 col-lg-10 m-auto p-4">

                        <!-- Если фотоконкурс не существует -->
                        <?php if ($category == null): ?>
                            <h4 class="text-center">Такой страницы не существует</h4>

                            <!-- Если фотоконкурс существует -->
                        <?php else: ?>
                            <!-- Заголовок -->
                            <h4 class="text-center"><?= $category['title'] ?></h4>

                            <!-- Описание фотоконкурса -->
                            <div class="border-bottom border-top border-2 bg-light comp-desc p-2 mb-3">
                                <p class="m-0"> <?= $category['description'] ?></p>
                                <hr>
                                <div class="d-flex">
                                    <p class="m-0">Максимальное количество участников: <?= $category['max_people'] ?></p>
                                    <p class="ms-3 m-0 mb-1">Количество участников: <?= $participants->num_rows ?></p>
                                </div>


                                <div class="d-flex align-items-center mt-2">
                                    <!-- Кнопка с подачей заявки -->
                                    <!-- На ней стоит условие, при котором определяется, может ли человек подать заявку -->
                                    <?php if (time() < strtotime($category['ex_date']) && $participants->num_rows < $category['max_people'] && isset($_SESSION['id']) && !$winner_count): ?>
                                        <div class="d-flex align-items-center">
                                            <a href="send-application.php?cid=<?= $category_id ?>"
                                                class="btn btn-light border border-success border-3 text-success me-2">Отправить
                                                заявку</a>
                                            <p class="m-0"> (доступно до <?= date('d.m.Y', strtotime($category['ex_date'])) ?>)
                                            </p>
                                        </div>
                                    <?php elseif (!isset($_SESSION['id'])): ?>
                                        <p><a href="login.php" class="text-info">Войдите</a>, чтобы оставить заявку на участие.
                                        </p>
                                    <?php elseif ($participants->num_rows >= $category['max_people']): ?>
                                        <p>Заявки больше не принимаются.</p>
                                    <?php else: ?>
                                        <p>Приём заявок окончен.</p>
                                    <?php endif; ?>

                                    <!-- Кнопка с удалением и редактированием фотоконкурса -->
                                    <?php if (isset($_SESSION['usr_type']) && $_SESSION['usr_type'] == 1): ?>
                                        <div class="d-flex ms-auto">
                                            <a href="includes/del-comp.php?cid=<?= $category_id ?>"
                                                class="btn btn-light border border-danger border-3 text-danger">Удалить</a>
                                            <a href="admin-pages/redact-comp.php?cid=<?= $category_id ?>"
                                                class="btn btn-light border border-warning border-3 text-warning ms-2">Редактировать</a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <?php if (isset($_SESSION['msg'])): ?>
                                    <p class="<?= $_SESSION['msg_color'] ?> m-0 mt-1"><?= $_SESSION['msg'] ?></p>
                                    <?php unset($_SESSION['msg']); ?>
                                <?php endif; ?>

                            </div>

                            


                            

                            <!-- --------------------------------- -->
                            <?php if ($winner_count != 0): ?>
                                <h5 class="text-center">Победитель</h5>
                                <!-- Карточка победителя -->
                                <div
                                    class="col-12 participant-card p-2 rounded-2 border border-success border-3 mb-3 shadow-sm  bg-light">

                                    <!-- Блок с фотографиями -->
                                    <div class="col-12">
                                        <div class="row justify-content-around">
                                            <?php for ($i = 0; $i < count($winner_imgs); $i++): ?>
                                                <div class="col-md-4 mb-4">
                                                    <?php if ($winner_imgs[$i] != ''): ?>
                                                        <img class="participant_card_img rounded-2" src="<?= $winner_imgs[$i] ?>"
                                                            alt="Карточка не смогла загрузиться :(">
                                                    <?php endif; ?>

                                                </div>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                    <!-- ------------------- -->

                                    <hr class="mt-0">

                                    <!-- Комментарий победителя, информация о победителе -->
                                    <div class="col-12 bg-white rounded-3 participant-card-comm p-2">
                                        <p class=""><?= $winner['comment'] ?></p>

                                        <div class="d-flex align-items-center">
                                            <p class="m-0 me-2 "><b>Автор: <?= $winner_author['login'] ?> </b></p>
                                            <a href="includes/set-comp-winner.php?cid=<?= $category_id ?>&pid=<?= $winner['id'] ?>&set=1"
                                                class="ms-auto btn btn-light border border-warning border-3 text-warning shadow">Убрать
                                                победителя</a>
                                        </div>
                                    </div>


                                </div>
                                <!-- --------------------------- -->
                                <h5 class="text-center">Все участники</h5>
                            <?php endif; ?>





                            <!-- Блок с кнопками сортировки -->
                            <div class="d-flex mb-3">
                                <a href="?id=<?= $category_id ?>&sort=date_stamp"
                                    class="btn btn-light border border-secondary border-3 text-secondary">Сортировать по
                                    дате</a>
                                <a href="?id=<?= $category_id ?>&sort=votes"
                                    class="btn btn-light border border-secondary border-3 text-secondary ms-2">Сортировать
                                    по голосам</a>
                            </div>
                            <!-- -------------------------- -->





                            <!-- Перебор карточек участников -->
                            <?php foreach ($participants as $participant): ?>
                                <?php

                                // Разбиение массива с путями к картинкам на части //
                                $imgs = explode(' ', $participant['imgs']);

                                // Получение информации об авторе карточки //
                                $stmt = $mysql->prepare('SELECT * FROM users WHERE id = ?');
                                $stmt->bind_param('i', $participant['author_id']);
                                $stmt->execute();
                                $author = mysqli_fetch_assoc($stmt->get_result());
                                // ------------------------------------- //
                        

                                // Информация о количестве лайков у этой карточки //
                                $stmt = $mysql->prepare('SELECT COUNT(*) FROM votes WHERE category_id = ? AND comp_id = ?');
                                $stmt->bind_param('ii', $category_id, $participant['id']);
                                $stmt->execute();
                                $likes_count = $stmt->get_result()->fetch_row()[0];
                                // ---------------------------------------------- //
                        
                                ?>


                                <!-- Карточка участника -->
                                <div class="col-12 participant-card p-2 rounded-2 border border-2 mb-3 shadow-sm bg-light">

                                    <!-- Блок с фотографиями -->
                                    <div class="col-12">
                                        <div class="row justify-content-around">
                                            <?php for ($i = 0; $i < count($imgs); $i++): ?>
                                                <div class="col-md-4 mb-4">
                                                    <?php if ($imgs[$i] != ''): ?>
                                                        <img class="participant_card_img rounded-2" src="<?= $imgs[$i] ?>"
                                                            alt="Карточка не смогла загрузиться :(">
                                                    <?php endif; ?>

                                                </div>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                    <!-- ------------------- -->

                                    <hr class="mt-0">

                                    <!-- Комментарий карточки, информация об авторе -->
                                    <div class="col-12 bg-white rounded-3 participant-card-comm p-2">
                                        <p class=""><?= $participant['comment'] ?></p>

                                        <div class="d-flex align-items-center">
                                            <p class="m-0 me-2 "><b>Автор: <?= $author['login'] ?>, </b></p>
                                            <p class="m-0 me-2 "><b>Голосов: <?= $likes_count ?></b></p>


                                            <button onclick="vote(<?= $category_id ?>, <?= $participant['id'] ?>)" class="ms-auto btn btn-light border border-info border-3 text-info shadow i<?= $participant['id'] ?>

                                                <?php if (isset($like['comp_id']) && $like['comp_id'] == $participant['id']): ?>
                                                     active">Голос отдан
                                                <?php else: ?>
                                                    ">Проголосовать
                                                <?php endif; ?>
                                            </button>
                                            <?php if (isset($_SESSION['usr_type']) && $_SESSION['usr_type'] == 1 && $winner_count == 0): ?>
                                                <a href="includes/set-comp-winner.php?cid=<?= $category_id ?>&pid=<?= $participant['id'] ?>"
                                                    class="ms-2 btn btn-light border border-warning border-3 text-warning shadow">Выбрать
                                                    победителем</a>
                                            <?php endif; ?>
                                        </div>
                                    </div>


                                </div>
                                <!-- --------------------------- -->






                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>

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
    <script src="js/jQuery.js"></script>
    <script src="js/main.js"></script>
</body>

</html>