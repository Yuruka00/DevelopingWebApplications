<?php
require_once ("includes/connect.php");
require_once ("includes/is-admin-check.php");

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


                        <div class="col-12 col-lg-10 mx-auto py-3">
                            <form action="includes/redact-news.php?id=<?= $a_id ?>" method="post"
                                enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-12 col-md-4 mb-2">
                                        <label for="exampleInputEmail1">Дата</label>
                                        <input type="text" class="form-control" placeholder="" value="<?= date("d.m.Y", strtotime($post['date'])) ?>"
                                            name="date">
                                    </div>
                                    <div class="col-12 col-md-4  mb-2">
                                        <label for="exampleInputEmail1">Категория</label>
                                        <input type="text" class="form-control" placeholder=""
                                            value="<?= $post['category'] ?>" name="category">
                                    </div>
                                    <div class="col-12 col-md-4 mb-2">
                                        <label for="exampleInputEmail1">Просмотры</label>
                                        <input type="text" class="form-control" placeholder="" value="<?= $post['views'] ?>"
                                            name="views">
                                    </div>
                                </div>
                                <div class="form-group mb-2">
                                    <label for="exampleInputEmail1">Краткое описание</label>
                                    <textarea class="form-control" id="exampleFormControlTextarea1" rows="2"
                                        name="short_desc"><?= $post['short_description'] ?></textarea>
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
                                        name="desc"><?= $post['description'] ?></textarea>
                                </div>
                                <button type="submit" class="btn btn-success">Подтвердить</button>
                            </form>
                            <?php
                            if (isset ($_SESSION['msg'])) {
                                echo '<p class="text-center ' . $_SESSION['msg_color'] . '">' . $_SESSION['msg'] . '</p>';
                            }
                            unset($_SESSION['msg']);
                            ?>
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