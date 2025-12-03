<?php
require_once ("includes/connect.php");
$a_id = -1;
if (isset ($_GET['id'])) {
    $a_id = $_GET["id"];
}
$stmt = $mysql->prepare("SELECT * FROM articles WHERE id=?");
$stmt->bind_param("i", $a_id);
$stmt->execute();
$post = $stmt->get_result();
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

                <div class="row">

                    <?php
                    if ($post->num_rows == 0):
                        ?>
                        <div class="col-12 px-3 mb-5 mt-2">
                            <h2 class="text-center">Такой страницы не существует</h2>
                        </div>
                        <?php
                    else:
                        $post = $post->fetch_assoc();
                        ?>



                        <div class="col-12 border-bottom border-secondary text-secondary d-flex px-5 py-2">
                            <div class="my-art-date d-flex text-secondary">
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






                        <div class="col-12 col-lg-10 mx-auto py-3">
                            <div class="row justify-content-center">


                                <?php
                                if (isset($_SESSION['usr_type']) && $_SESSION['usr_type'] == 1):
                                    ?>
                                    <div class="col-12 d-flex">
                                        <a href="redact-news.php?id=<?=$a_id?>"><button type="button" class="btn btn-light border border-success border-3 text-success me-2">Редактировать</button></a>
                                        <a href="includes/delete-article.php?id=<?=$a_id?>"><button type="button" class="btn btn-light border border-danger border-3 text-danger me-2">Удалить</button></a>
                                    </div>
                                    <?php
                                endif;
                                ?>
                                <div class="col-12 pb-3 mt-3">
                                    <h2 class="lh-1">
                                        <?= $post['short_description'] ?>
                                    </h2>
                                </div>

                                <!-- One block-->
                                <div class="row my-art-block p-0 w-100 mb-3">

                                    <div class="col-12 my-2">
                                        <img src="<?= $post['img'] ?>" class="w-100 h-auto rounded-3" alt="">
                                    </div>
                                    <div class="col-12 text-body border-bottom border-secondary d-flex pb-2 mb-3">
                                        <!-- <small class="my-sm-txt border-end border-secondary px-2">© Фото : Freepik /
                                            ijeab</small> -->
                                        <small class="my-sm-txt px-2">Копирование запрещено</small>
                                    </div>

                                    <div class="col-12 text-body">
                                        <?= $post['description'] ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <?php

                    endif;
                    ?>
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