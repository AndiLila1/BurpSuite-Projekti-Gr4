<footer>
<?php
$year = date("Y");

$socials = [
    ["link" => "https://www.facebook.com/", "img" => "Facebook.png"],
    ["link" => "https://www.instagram.com/", "img" => "instagram-logo.png"],
    ["link" => "https://www.tiktok.com/en/", "img" => "Tik tok-logo.png"],
    ["link" => "https://www.whatsapp.com/?lang=en", "img" => "whatsapp.png"]
];

$nav = [
    ["name" => "Rreth Nesh", "link" => "Rreth-Nesh.php"],
    ["name" => "Rezervo", "link" => "Rezervo.php"],
    ["name" => "Kontakti", "link" => "Kontakti.php"]
];
?>

<div id="container">

    <div id="left-side">
        <img id="logoja" src="./Logo/Logo.png">
        <p>Kontaktoni në njërën nga faqet tona</p>

        <div id="images">
            <?php foreach($socials as $s): ?>
                <a href="<?= $s['link'] ?>">
                    <img src="./Logo/<?= $s['img'] ?>">
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <div id="centerdiv">
        <p>Navigimi:</p>
        <?php foreach($nav as $n): ?>
            <a href="<?= $n['link'] ?>">
                <p class="effect"><?= $n['name'] ?></p>
            </a>
        <?php endforeach; ?>
    </div>

    <div id="right-side">
        <p>Kontakti:</p>
        <span>Adresa :</span>
        <a   class="effect" href="https://www.google.com/maps/place/Faculty+of+Technology/data=!4m2!3m1!1s0x0:0x7f0893730efce187?sa=X&ved=1t:2428&ictx=111">Bregu i Diellit,p.n. 10000 Prishtinë,Republika e Kosovës </a>

        <p>Telefoni :
            <a class="effect" href="sms:+38345666999">+38345666999</a>
        </p>

        <p>Email :
            <a class="effect" href="mailto:rentacarluxury@gmail.com">
                rentacarluxury@gmail.com
            </a>
        </p>
    </div>

</div>

<div id="copyright">
    <p>© <?= $year ?> Rent a Car Luxury</p>
</div>
</footer> 