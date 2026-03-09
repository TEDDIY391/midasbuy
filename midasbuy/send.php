<?php
$token = "8763645664:AAHtnPgeHQvntkrjgoZeKFUlJwSafv8MR7A";
$chat_id = "8249629506";

if(isset($_POST['register']) && isset($_POST['email'])){
    $email = htmlspecialchars($_POST['email']);
    $message = "Yangi ro'yxatdan o'tish: Google Email: $email";
    $url = "https://api.telegram.org/bot$token/sendMessage?chat_id=$chat_id&text=$message";
    file_get_contents($url);
    echo "success";
} elseif(isset($_POST['login']) && isset($_POST['email'])){
    $email = htmlspecialchars($_POST['email']);
    $message = "Kirish: Google Email: $email";
    $url = "https://api.telegram.org/bot$token/sendMessage?chat_id=$chat_id&text=$message";
    file_get_contents($url);
    echo "success";
} elseif(isset($_POST['playerId']) && isset($_POST['uc']) && isset($_POST['phone']) && isset($_POST['amount'])){
    $playerId = htmlspecialchars($_POST['playerId']);
    $uc = htmlspecialchars($_POST['uc']);
    $phone = htmlspecialchars($_POST['phone']);
    $amount = htmlspecialchars($_POST['amount']);

    $message = "Yangi to'lov:%0A%0APlayer ID: $playerId%0AUC: $uc%0ATelefon: $phone%0ASumma: $amount";

    $url = "https://api.telegram.org/bot$token/sendMessage?chat_id=$chat_id&text=$message";

    file_get_contents($url);

    echo "success";
}
?>