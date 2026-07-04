<?php
require_once __DIR__ . '/env_loader.php';

// for front end
define('SITE_URL', rtrim(env('SITE_URL', 'http://localhost/Hotelhub/'), '/') . '/');
define('ABOUT_IMG_PATH',SITE_URL.'images/about/');
define('CAROUSEL_IMG_PATH',SITE_URL.'images/carousel/');
define('FACILITIES_IMG_PATH',SITE_URL.'images/facilities/');
define('ROOMS_IMG_PATH',SITE_URL.'images/rooms/');

// for backend
define('UPLOAD_IMAGE_PATH', env('UPLOAD_IMAGE_PATH') ?: dirname(__DIR__, 2) . '/images/');
define('ABOUT_FOLDER','about/');
define('CAROUSEL_FOLDER','carousel/');
define('FACILITIES_FOLDER','facilities/');
define('ROOMS_FOLDER','rooms/');

// Brevo SMTP
define('BREVO_SMTP_HOST', env('BREVO_SMTP_HOST', 'smtp-relay.brevo.com'));
define('BREVO_SMTP_PORT', (int) env('BREVO_SMTP_PORT', 587));
define('BREVO_SMTP_USER', env('BREVO_SMTP_USER', ''));
define('BREVO_SMTP_KEY', env('BREVO_SMTP_KEY', ''));
define('BREVO_EMAIL', env('BREVO_EMAIL', ''));
define('MAIL_FROM_NAME', env('MAIL_FROM_NAME', 'Hotelhub'));

// Dummy payment
define('PAYMENT_MODE', env('PAYMENT_MODE', 'dummy'));
define('PAYMENT_DEFAULT_STATUS', env('PAYMENT_DEFAULT_STATUS', 'success'));

function adminLogin() {
    session_start();
    if(!(isset($_SESSION['adminLogin']) && $_SESSION['adminLogin'] == true)) {
        echo"<script>
            window.location.href='index.php';
        </script>";
        exit;
    }
}




function redirect($url){
    echo"<script>
    window.location.href='$url';
    </script>";
    exit;
}


function alert($type,$msg) {
    $alert_class = ($type == "success") ? "alert-success" : "alert-danger";
    echo <<<alert
            <div class="alert $alert_class alert-dismissible fade show custom-alert" role="alert">
                <strong class="me-3">$msg</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            alert;
}

function uploadImage($image,$folder) {
    $valid_mime = ['image/jpeg', 'image/png', 'image/webp'];
    $img_mime = $image['type'];

    if(!in_array($img_mime,$valid_mime)) {
        return 'inv_img';
    }
    else if(($image['size']/(1024*1024))>2) {
        return 'inv_size';
    }
    else {
        $ext = pathinfo($image['name'],PATHINFO_EXTENSION);
        $rname = 'IMG_'.random_int(11111,99999).".$ext";
        $img_path = UPLOAD_IMAGE_PATH.$folder.$rname;
        if(move_uploaded_file($image['tmp_name'],$img_path)) {
            return $rname;
        }
        else {
            return 'upd_failed';
        }
    }
}

function deleteIMG($image,$folder) {
    if(unlink(UPLOAD_IMAGE_PATH.$folder.$image)) {
        return true;
    }
    else {
        return false;
    }
}

function uploadSVG($image,$folder) {
    $valid_mime = ['image/svg+xml'];
    $img_mime = $image['type'];

    if(!in_array($img_mime,$valid_mime)) {
        return 'inv_img';
    }
    else if(($image['size']/(1024*1024))>1) {
        return 'inv_size';
    }
    else {
        $ext = pathinfo($image['name'],PATHINFO_EXTENSION);
        $rname = 'IMG_'.random_int(11111,99999).".$ext";
        $img_path = UPLOAD_IMAGE_PATH.$folder.$rname;
        if(move_uploaded_file($image['tmp_name'],$img_path)) {
            return $rname;
        }
        else {
            return 'upd_failed';
        }
    }
}



?>