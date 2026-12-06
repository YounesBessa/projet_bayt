<?php
function isLogged()
{
    if (!empty($_SESSION['user'])) {
        if (!empty($_SESSION['user']['id']) && is_numeric($_SESSION['user']['id'])) {
            if (!empty($_SESSION['user']['email'])) {
                if (!empty($_SESSION['user']['ip']) && $_SESSION['user']['ip'] == $_SERVER['REMOTE_ADDR']) {
                    return true;
                }
            }
        }
    }
    return false;
}

function isLoggedPro()
{
    if (!empty($_SESSION['user'])) {
        if (!empty($_SESSION['user']['id']) && is_numeric($_SESSION['user']['id'])) {
            if (!empty($_SESSION['user']['email'])) {
                if ($_SESSION['user']['role'] == 'creche' || $_SESSION['user']['role'] == 'assistantemater' || $_SESSION['user']['role'] == 'babysitter')
                    if (!empty($_SESSION['user']['ip']) && $_SESSION['user']['ip'] == $_SERVER['REMOTE_ADDR']) {
                        return true;
                    }
            }
        }
    }
    return false;
}

function isLoggedParent()
{
    if (!empty($_SESSION['user'])) {
        if (!empty($_SESSION['user']['id']) && is_numeric($_SESSION['user']['id'])) {
            if (!empty($_SESSION['user']['email'])) {
                if ($_SESSION['user']['role'] == 'parent')
                    if (!empty($_SESSION['user']['ip']) && $_SESSION['user']['ip'] == $_SERVER['REMOTE_ADDR']) {
                        return true;
                    }
            }
        }
    }
    return false;
} ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <!--MAP-->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
          integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
          crossorigin=""/>

    <link rel="stylesheet" href="../App/Views/assets/css/style.css">
    <title>BAYT - Accueil</title>
</head>

<body>


<header>
    <div class="headercontainer">
        <div class="headercontent"><img src="../App/Views/assets/img/burger_icon.jpg" alt=""></div>
        <div class="headercontent">
            <a href="index.php"><h1>BAYT</h1></a>
        </div>
        <div class="headercontent">
            <?php if (isLogged()) { ?>
                <a class="login" href="index.php?page=logout">Déconnexion</a>
                <a class="dashboardbtn" href="index.php?page=dashboard">Dashboard</a>
            <?php } else { ?>
                <a class="login" href="index.php?page=log">Se connecter</a>
                <a class="login" href="index.php?page=sign">S'inscrire</a>
            <?php }

//            if (isLoggedPro()) { ?>

<!--            --><?php //}

//            if (isLoggedParent()) { ?>
<!--                <a href="">Mes Enfants</a>-->
<!--            --><?php //} ?>

        </div>
    </div>
</header>

<main>
    <div class="container">
        <?= $content ?? ''; ?>
    </div>
</main>


<!--    SCRIPT JAVASCRIPT     -->
<!--MAP-->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
        crossorigin=""></script>
<script src="https://code.jquery.com/jquery-3.8.0.min.js" integrity="sha384-y+mmtWM/UTOfSHNDviSCB4KK3sjOB+d26CdhTfXdfo+iil53SyrMmplvPuHHGfaD" crossorigin="anonymous"></script>
<script src="../App/Views/assets/js/main.js"></script>
<script src="../App/Views/assets/js/form_loc.js"></script>
<script src="../App/Views/assets/js/single.js"></script>
</body>

</html>

