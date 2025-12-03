<?php
require_once ('includes/connect.php');

// Информация о категории //
$category_id = $_GET['cid'];
$stmt = $mysql->prepare('SELECT * FROM competition_categories WHERE id = ?');
$stmt->bind_param('i', $category_id);
$stmt->execute();
$category = mysqli_fetch_assoc($stmt->get_result());
// ---------------------- //

// Получение массива с карточками участников //
$stmt = $mysql->prepare('SELECT COUNT(*) FROM competitors WHERE category = ?');
$stmt->bind_param('i', $category_id);
$stmt->execute();
$participant_count = mysqli_fetch_row($stmt->get_result())[0];
// ----------------------------------------- //

if ($participant_count >= $category['max_people'] || time() > strtotime($category['ex_date']) || !isset($_SESSION['id'])) {
    header("Location: index.php");
}


// Получение массива с количеством карточек участника в данной категории //
$stmt = $mysql->prepare('SELECT COUNT(*) FROM competitors WHERE category = ? and author_id = ?');
$stmt->bind_param('ii', $category_id, $_SESSION['id']);
$stmt->execute();
$num_of_user_appl = mysqli_fetch_row($stmt->get_result())[0];
// ----------------------------------------- //
if($num_of_user_appl > 0)
{
    $_SESSION['msg'] = 'Вы уже подаваяли заявку в этой категории';
    $_SESSION['msg_color'] = 'text-danger';
    header("Location: ".$_SERVER['HTTP_REFERER']);
}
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
    <div class="container my-containermy-0 my-md-2 my-xl-5">
        <!-- Navbar -->
        <?php include ("header.php"); ?>


        <section class="bg-white">
            <div class="container">

                <div class="row">

                    <div class="col-12 col-lg-10 mx-auto py-3">
                        <h4 class="text-left">Отправка заявки на участие в фотоконкурсе "<?= $category['title'] ?>"</h4>
                        <form action="includes/send-application.php?cid=<?= $category_id ?>" method="post"
                            enctype="multipart/form-data">
                            <div class="form-group my-2">
                                <label for="exampleInputEmail1">Изображение</label>
                                <input type="hidden" name="MAX_IMG_SIZE" value="30000" />
                                <input type="file" name="imgs[]" class="form-control-file" id="exampleFormControlFile1"
                                    multiple>
                            </div>
                            <div class=" col-12 col-md-10 form-group mb-2">
                                <label for="exampleInputEmail1">Комментарий</label>
                                <textarea class="form-control" id="exampleFormControlTextarea1" rows="2"
                                    name="comment"></textarea>
                            </div>

                            <button type="submit" class="btn btn-success mt-3">Отправить</button>
                            <?php if (isset($_SESSION['msg']) && isset($_SESSION['msg-color'])): ?>
                                <p class="<?= $_SESSION['msg-color'] ?>"><?= $_SESSION['msg'] ?></p>
                            <?php endif; ?>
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
        <?php include ("footer.php"); ?>
    </div>

    <!-- Font Awesome -->
    <script src="https://kit.fontawesome.com/5717d418da.js" crossorigin="anonymous"></script>
    <!-- Bootstrap JS -->
    <script src="js/bootstrap.bundle.min.js"></script>
    <!-- Carousel JS -->
    <script src="js/swiper-bundle.min.js"></script>
    <script src="js/carousel.js"></script>
</body>

</html>