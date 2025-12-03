<?php
require_once ('../includes/connect.php');
require_once ('../includes/is-admin-check.php');

$cid = $_GET['cid'];

// Информация о категории //
$stmt = $mysql->prepare('SELECT * FROM competition_categories WHERE id = ?');
$stmt->bind_param('i', $cid);
$stmt->execute();
$category = mysqli_fetch_assoc($stmt->get_result());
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


        <section class="bg-white">
            <div class="container">

                <div class="row">

                    <div class="col-12 col-lg-10 mx-auto py-3">
                        <h4 class="text-left">Редактирование фотоконкурса</h4>
                        <form action="includes/redact-comp.php?cid=<?=$cid?>" method="post" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-12 col-md-4 mb-2">
                                    <label for="exampleInputEmail1">Дата завершения фотоконкурса</label>
                                    <input type="date" class="form-control" placeholder="дд.мм.гггг" name="date" value="<?=date("d.m.Y", strtotime($category['ex_date']))?>">
                                </div>
                                <div class="col-12 col-md-5 mb-2">
                                    <label for="exampleInputEmail1">Максимальное количество участников*</label>
                                    <input type="text" class="form-control" placeholder="" name="max_people" value="<?=$category['max_people']?>">
                                </div>
                            </div>

                            <div class=" col-12 col-md-10 form-group mb-2">
                                <label for="exampleInputEmail1">Название</label>
                                <textarea class="form-control" id="exampleFormControlTextarea1" rows="2"
                                    name="name"><?=$category['title']?></textarea>
                            </div>
                            <div class=" col-12 col-md-10 form-group mb-2">
                                <label for="exampleInputEmail1">Описание</label>
                                <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"
                                    name="description"><?=$category['description']?></textarea>
                            </div>
                            <div class="form-group my-2">
                                <label for="exampleInputEmail1">Изображение</label>
                                <input type="hidden" name="MAX_IMG_SIZE" value="30000" />
                                <input type="file" name="img" class="form-control-file"
                                    id="exampleFormControlFile1">
                            </div>
                            <button type="submit" class="btn btn-success mt-3">Редактировать</button>
                        </form>
                        <?php
                        if (isset($_SESSION['add_comp']) && isset($_SESSION['add_comp']['msg'])) {
                            echo '<p class="text-left ' . $_SESSION['add_comp']['msg_color'] . '">' . $_SESSION['add_comp']['msg'] . '</p>';
                            unset($_SESSION['add_comp']['msg']);
                        }
                        ?>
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