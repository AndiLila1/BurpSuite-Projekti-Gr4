<?php
include "includes/header.php";

function aboutE($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

// ARRAY statistikat
$stats = [
    ["num" => "100+", "label" => "Makina të Disponueshme"],
    ["num" => "12K+", "label" => "Klientë të Kënaqur"],
    ["num" => "1.5M+", "label" => "Kilometra të Përshkuar"],
    ["num" => "24/7", "label" => "Shërbim Mbështetje"],
    ["num" => "98%", "label" => "Korrektësia e shërbimeve"],
    ["num" => "200+", "label" => "Rezervime Mujore"]
];

// ARRAY partnerët
$partners = [
    "Airport.png",
    "Advance.png",
    "Baki.png",
    "Car Wash.png",
    "Emerald.png",
    "Porsche Kosova.png",
    "Tirana Airport.png",
    "Sunny_Hill_Festival_Prishtina.jpg",
    "Black Diamond Events.png",
    "Kastrati group.jpeg"
];
?>

<main>

<section class="rreth-nesh-section">
    <div class="rreth-nesh-box">
        <h1>Rreth Nesh</h1>

        <p>
            Rent a Car Luxury është një shërbim premium i qirasë së veturave, 
            i ndërtuar për klientë që kërkojnë komfor, siguri dhe elegancë në çdo udhëtim. 
            Ne ofrojmë flotë moderne të veturave luksoze dhe standarde, me rezervime të shpejta 
            dhe dorëzim në çdo lokacion brenda Kosovës.
        </p>

        <p>
            Me përkushtim, profesionalizëm dhe transparencë, 
            synojmë të sigurojmë një eksperiencë të pakrahasueshme 
            për çdo klient – duke i bërë udhëtimet tuaja më të sigurta, më të lehta dhe më luksoze.
        </p>

        <div class="meta-list">
            <span class="tag">Flotë Premium</span>
            <span class="tag">Shërbim 24/7</span>
            <span class="tag">Dorëzim në adresë</span>
            <span class="tag">Rezervim i shpejtë</span>
        </div>
    </div>
</section>

<section class="lux-about-wrapper">
    <div class="lux-about-container">

        <h1 class="lux-title">Vizioni</h1>
        <p class="lux-text">
            Vizioni ynë është të jemi kompania lider e makinave luksoze që u ofron klientëve
            eksperiencën më të sigurt, më elegante dhe më të sofistikuar në udhëtim. 
            Synojmë të krijojmë standarde të reja të luksit duke siguruar automjete premium,
            teknologji moderne dhe shërbim të personalizuar për çdo klient.
        </p>

        <h1 class="lux-title lux-title-second">MISIONI</h1>
        <p class="lux-text">
            Misioni ynë është t’u ofrojmë klientëve një përvojë të pakrahasueshme qiraje me
            automjete luksoze, duke garantuar cilësi, profesionalizëm dhe transparencë në çdo hap.
            Flota jonë përmban automjete të reja, të mirëmbajtura dhe të pajisura me çdo komoditet modern
            për një udhëtim të paharrueshëm.
        </p>

        <p class="lux-text">
            Gjithashtu, synojmë të krijojmë marrëdhënie afatgjata me klientët tanë përmes shërbimit të
            shpejtë, stafit profesional dhe opsioneve fleksibile të qirasë që i përshtaten çdo nevoje.
        </p>

        <p class="lux-text">
            Qëllimi ynë është të transformojmë çdo udhëtim në një eksperiencë luksoze, të rehatshme dhe
            të sigurt – nga momenti i përzgjedhjes së makinës deri në dorëzim dhe udhëtim.
        </p>

    </div>
</section>

<section class="lux-stats-section">
    <h2 class="lux-stats-title">STATISTIKAT TONA</h2>

    <div class="lux-stats-grid">
        <?php foreach ($stats as $stat): ?>
            <div class="lux-stat-box">
                <div class="lux-stat-number"><?php echo aboutE($stat["num"]); ?></div>
                <div class="lux-stat-label"><?php echo aboutE($stat["label"]); ?></div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="extension-section">
    <div class="extension-content">
        <h2>SHTRIRJA</h2>
        <p>
            Shtrirja e aplikacionit tonë në Kosovë, Shqipëri dhe Maqedoni ofron burime të vlefshme edukative për shoferët
            në të gjitha këto vende, përmirëson sigurinë rrugore dhe ndihmon shoferët të përgatiten më mirë për udhëtimet e tyre.
        </p>
    </div>

    <div class="hexmap">
        <img src="Logo/mapss.png" class="hex-bg" alt="Shtrirja">
    </div>
</section>

<div class="partners-container">
    <h2 class="partners-title">Partnerët Tanë</h2>

    <div class="partners-logos">
        <?php foreach ($partners as $p): ?>
            <img src="Logo/<?php echo aboutE($p); ?>" class="partner-logo" alt="<?php echo aboutE(pathinfo($p, PATHINFO_FILENAME)); ?>">
        <?php endforeach; ?>
    </div>
</div>

<section class="airport-banner">
    <img src="Logo/Lokacioni.jpeg" alt="Aeroporti i Prishtinës">
    <h2>Aeroporti i Prishtinës – Partner Zyrtar</h2>
</section>

<div class="timeline">

    <h1 class="title">Historiku</h1>

    <div class="item">
        <div class="year">2025</div>
        <div class="dot"></div>
        <div class="box">
            <ul>
                <li>Ngjarja më e madhe në historinë e kompanisë!</li>
                <li>Kompania jonë bëhet e para në rajon që sjell modelin Lamborghini Revuelto 2025, një nga supermakinat më të fuqishme dhe më moderne të kohës.</li>
               <li>Jemi kompania e vetme dhe e para në gjithë rajonin që ofrojmë këtë model ultra-luksoz për klientët tanë — duke vendosur një standard të ri në industrinë e makinave ekskluzive.</li>
            </ul>
        </div>
    </div>



    <div class="item">
        <div class="year">2023</div>
        <div class="dot"></div>
        <div class="box">
            <ul>
                <li>Rritet bashkëpunimi me hotele 5-yje, kompani ndërkombëtare dhe organizata biznesi. Kompania vendos standarde të reja cilësie dhe profesionalizmi në industrinë e qiradhënies së makinave luksoze.</li>
                <li>Fillojmë zgjerimin rajonal duke krijuar partneritete të forta në Shqipëri dhe Maqedoni, duke e bërë të mundur që klientët tanë të marrin shërbime premium edhe jashtë Kosovës.</li>
                
            </ul>
        </div>
    </div>
      
      <div class="item">
        <div class="year">2021</div>
        <div class="dot"></div>
        <div class="box">
            <ul>
                <li>Nënshkruajmë marrëveshjen zyrtare me Aeroportin Ndërkombëtar të Prishtinës, duke u bërë një nga ofruesit kryesorë të shërbimeve rent-a-car për udhëtarët që zbresin në Kosovë.</li>
                <li>Fillojmë partneritet afatgjatë me Baki Automobil dhe Porsche Prishtina, duke siguruar furnizim të vazhdueshëm me modele luksoze, premium dhe sportive.</li>
            </ul>
        </div>
    </div>
      <div class="item">
        <div class="year">2020</div>
        <div class="dot"></div>
        <div class="box">
            <ul>
                <li>Audi RS6 i parë vjen në Kosovë përmes kompanisë sonë, duke krijuar një jehonë të jashtëzakonshme në treg.</li>
                <li>Ky model sportiv super-performant rrit interesin e klientëve të apasionuar pas makinave të shpejtësisë dhe bën që kompania të njihet gjerësisht si inovator në treg.</li>
                 <li>Shërbimet tona fillojnë të përfshijnë dasma, evente biznesi, transport protokollar dhe ceremoni zyrtare. Kjo rrit shumë kërkesën për makina elegante dhe fotografikisht tërheqëse</li>
            </ul>
        </div>
    </div>
      <div class="item">
        <div class="year">2017</div>
        <div class="dot"></div>
        <div class="box">
            <ul>
                <li>Kompania përjeton rritje të dukshme dhe fiton statusin si një nga kompanitë më të besuara në sektorin premium të qiradhënies së makinave. Shërbimi konsistent dhe flota e përditësuar na dallon nga konkurrenca.</li>
            </ul>
        </div>
    </div>
      
      
      <div class="item">
        <div class="year">2014</div>
        <div class="dot"></div>
        <div class="box">
            <ul>
                <li>Fillon bashkëpunimi me disa prej agjencive më të njohura të udhëtimit në Kosovë. Ky hap na rrit ndjeshëm volumin e prenotimeve, sidomos gjatë sezonit turistik dhe eventeve të mëdha në vend.</li>
            </ul>
        </div>
    </div>
      <div class="item">
        <div class="year">2013</div>
        <div class="dot"></div>
        <div class="box">
            <ul>
                <li>Hapet zyra e dytë në një lokacion strategjik brenda qytetit, duke rritur dukshmërinë e markës dhe qasjen për klientët që kërkojnë shërbim të shpejtë dhe profesional. Kjo na bën më konkurrues në treg.</li>
                <li>Investojmë në sisteme bashkëkohore të rezervimit online, duke automatizuar procesin e prenotimit dhe duke përmirësuar ndjeshëm përvojën e klientëve. Rezervimet bëhen më të sakta, më të shpejta dhe pa kontakte të panevojshme.</li>
            </ul>
        </div>
    </div>
      
      <div class="item">
        <div class="year">2010</div>
        <div class="dot"></div>
        <div class="box">
            <ul>
                <li>Kompania jonë fillon aktivitetin si një biznes i vogël familjar me një vizion të qartë: të ofrojmë makina premium për klientët lokalë dhe ata ndërkombëtarë që kërkojnë shërbim cilësor dhe serioz. Me vetëm disa modele luksoze dhe me përkushtim të madh, arrijmë të krijojmë reputacionin e parë në treg.</li>
            </ul>
        </div>
    </div>

</div>

</main>

<?php include "includes/footer.php"; ?>
