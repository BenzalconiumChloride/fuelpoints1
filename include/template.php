<?php
if (!defined('WEB_ROOT')) {
    header('Location: ../index.php');
    exit;
}

$self = WEB_ROOT . 'index.php';

?>
<!DOCTYPE html>

<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en-US" lang="en-US">

<head>
    <meta charset="utf-8">
    <title><?php echo $pageTitle ?? 'CRM'; ?></title>

    <meta name="author" content="themesflat.com">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="theme-color" content="#ffffff">

    <?php include($_SERVER["DOCUMENT_ROOT"] . '/' . WEB_ROOT . '/include/global-css.php'); ?>

    <style>
        /* Preloader wrapper styles */
        #preloader-wrapper {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #ffffff;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: opacity 0.5s ease-out, visibility 0.5s ease-out;
        }

        #preloader-wrapper.fade-out {
            opacity: 0;
            visibility: hidden;
        }

        body.loading {
            overflow: hidden;
        }
    </style>

</head>

<?php
$userId = $_SESSION['user_id'];

$USERDATA = $conn->prepare("SELECT * FROM bs_user WHERE is_deleted = 0 AND user_id = ?");
$USERDATA->execute([$userId]);
$USER_DATAFETCH = $USERDATA->fetch(PDO::FETCH_ASSOC);

// $userCompanyId = $USER_DATAFETCH['company_id'];
?>


<body class="main">

    <div id="preloader-wrapper">
        <?php include($_SERVER["DOCUMENT_ROOT"] . '/' . $webRoot . '/include/preload.php'); ?>
    </div>

    <header class="header-global" style="margin-top: 20px; margin-left: 20px; margin-right: 20px; position: sticky; top: 0; z-index: 1000;">
        <?php include($_SERVER["DOCUMENT_ROOT"] . '/' . $webRoot . '/include/header.php'); ?>
    </header>

    <main class="content">

        <?php require_once $content; ?>

    </main>

    <?php include($_SERVER["DOCUMENT_ROOT"] . '/' . $webRoot . '/include/footer.php'); ?>


    <?php include($_SERVER["DOCUMENT_ROOT"] . '/' . $webRoot . '/include/global-js.php'); ?>


    <script>
        // Hide preloader when page is fully loaded
        window.addEventListener('load', function() {
            hidePreloader();
        });

        function hidePreloader() {
            const preloader = document.getElementById('preloader-wrapper');
            const body = document.body;

            if (preloader) {
                // Add fade-out class
                preloader.classList.add('fade-out');

                // Remove loading class from body to restore scrolling
                body.classList.remove('loading');

                // Remove preloader from DOM after animation completes
                setTimeout(function() {
                    preloader.remove();
                }, 500);
            }
        }

        // Fallback: hide preloader after 10 seconds even if page hasn't fully loaded
        setTimeout(function() {
            const preloader = document.getElementById('preloader-wrapper');
            if (preloader && !preloader.classList.contains('fade-out')) {
                hidePreloader();
            }
        }, 10000);

        // Also hide preloader when DOM is ready (for faster hiding if resources are still loading)
        if (document.readyState === 'complete') {
            hidePreloader();
        } else {
            document.addEventListener('DOMContentLoaded', function() {
                // Add a small delay to ensure the loader is visible briefly
                setTimeout(function() {
                    if (document.readyState === 'complete') {
                        hidePreloader();
                    }
                }, 500);
            });
        }
    </script>
</body>

</html>