<nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="http://localhost/tria-news/index.php"><i class="fa-solid fa-chart-simple me-2"></i>ТРИА Новости</a>
        <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" aria-current="page" href="http://localhost/tria-news/index.php">Главная</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="about.php">О нас</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#footer">Контакты</a>
                </li>
                <li class="nav-item dropdown">
                    <?php
                    if (isset($_SESSION['login'])):
                        ?>
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">

                            <?= $_SESSION['login'] ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="http://localhost/tria-news/includes/exit.php">Выйти</a></li>
                            <?php
                            if ($_SESSION['usr_type'] == 1):
                                ?>
                                <li><a class="dropdown-item text-warning" href="http://localhost/tria-news/add-news.php">Добавить новость</a></li>
                                <li><a class="dropdown-item text-warning" href="http://localhost/tria-news/admin-pages/add-photo-comp.php">Добавить фотоконкурс</a></li>
                                <li><a class="dropdown-item text-warning" href="http://localhost/tria-news/admin-pages/review-applications.php">Рассмотреть заявки</a></li>
                                <?php
                            endif;
                            ?>
                        </ul>
                        <?php
                    else:
                        ?>
                        <a class="nav-link" href="http://localhost/tria-news/login.php">Войти</a>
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