<?php
if(isset($_SESSION['respon_info']) && $_SESSION['respon_info']!='' && isset($_SESSION['respon_message']) && $_SESSION['respon_message']!=''){

    $echo_info = 'Announcement...!';
    $echo_bg = 'danger';
    if($_SESSION['respon_info']=='success'){
        $echo_info = 'Berhasil!';
        $echo_bg = 'success';
    }
    
    echo '
        <div class="alert alert-'.$echo_bg.' alert-dismissible fade show" role="alert">
            <strong>'.$echo_info.'</strong> '.$_SESSION['respon_message'].'
        </div>
    ';
}

$_SESSION['respon_info'] = null;
$_SESSION['respon_message'] = null;

?>