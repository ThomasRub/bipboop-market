<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produit</title>
    <link rel="stylesheet" href="bipboop_market.css">

    <?php
        ini_set('display_errors', '1');
        ini_set('display_startup_errors', '1');
        error_reporting(E_ALL);

        $dataJson=file_get_contents("./data.json");
        $data=json_decode($dataJson, true);
        $id_product=$_GET["id"];

        // foreach ($data as $key => $value) {
        //     echo $key . "<br/>";
        //     foreach ($value[$id_product] as $key => $value) {
        //         echo $key . ': ' . $value . '<br>';
        //     }
        // }

        $data = $data["drawings"][$id_product];
        $img_size = getimagesize($data["img_path"]);

        $img_format = "portrait";
        // if($img_size[0]>$img_size[1]){
        //     $img_format = "landscape";

        //     echo "<style>
        //         #product > img{
        //             grid-column: 1 / span 3;
        //             grid-row: 1;
        //             width: 100%;
        //         }
        //         #product > h2{
        //             grid-row-start: 2;
        //             grid-column: 1 / span 3;
        //         }
        //         #product > article{
        //             grid-row-start: 3;
        //         }
        //     </style>";
        // }

    ?>

</head>

<!-- =========================================================================== BODY ====================================================================== -->

<body>
    <header>
        <H1>Bipboop Market</H1>
    </header>

    <a href="index.php" id="back"><</a><br/>
    <?php
        if ($img_size[0]<$img_size[1]) {
            echo "<img src='img/icons/scroll_icon.gif' id='scroll_icon'>";
            // echo "<img src='https://www.flaticon.com/free-animated-icon/scroll-down_17905724?term=scroll&page=1&position=1&origin=search&related_id=17905724' id='scroll_icon'>";
        }
    ?>
    <!-- <img src="img/icons/scroll_icon.gif" id="scroll_icon"> -->
    <section id="product">
        <img src=<?php echo $data["img_path"];?>>
        <h2><?php echo $data["title"];?></h2>
        <article>
            <p><?php echo $data["description"];?></p>
        </article>
        <article id="vente">
            <h2>50 €</h2><img src="img/icons/artificial-heart.png" id="heart" onclick="heartClick()">
            <p>60 € TTC</p>
            <p>Payez en 3 fois 16.66 € avec <a href="bipboop_pay.html" id="bipboopPay_link">BipboopPay</a>.</p>
            <!-- <div><p>Acheter cette œuvre</p></div>
            <div><p>Proposer un prix</p></div> -->
            <button onclick="alertAchat()">Acheter cette œuvre</button>
            <button onclick="alertPrix()">Proposer un prix</button>
            <p>Dimensions : <br/><?php echo $data["size"];?> cm</p>
            <?php
                if ($data["stock"] != 0) {
                    if ($data["stock"] > 1) {
                        echo "<h3>".$data["stock"]." articles en stock</h3>";
                    }
                    echo "<h3>".$data["stock"]." article en stock</h3>";
                }else{
                    echo "<h3>Rupture de stock</h3>";
                }
            
            ?>
            <p>Livraison sécurisée : France<br/>(1 semaine)</p>
        </article>
    </section>

    <footer>
        <div id="legal_content">
            <a href="./ment_legales.html">Mentions légales</a>
            <a href="./cond_ventes.html">Conditions de ventes</a>
            <a href="./pol_confidentialite.html">Politique de confidentialité</a>
        </div>
        <a href="../">Créé par<br/>Thomas Rubio</a>
    </footer>

    <!-- ==================================================================== SCRIPT ================================================================== -->
    
    <script>
        try {
            const scrollIcon = document.getElementById("scroll_icon");
            document.addEventListener("scroll", (event) => {
                scrollIcon.style.animation="scroll_icon_disapear 0.5s 0.3s";
                setTimeout(() => {
                    scrollIcon.style.display="none";
                },800);
            });

            // const darkMode = window.matchMedia("(prefers-color-scheme: dark)").matches;
            // if (darkMode == true) {
            //     scrollIcon.src="img/icons/scroll_icon_dark_mode.gif";
            // }
        }catch{}


        // const url = "http://localhost/bipboop-market";
        // const secur_url = "https://localhost/bipboop-market";
        const url = "http://thomas-rubio.fr/bipboop-market";
        const secur_url = "https://thomas-rubio.fr/bipboop-market";

        const heart=document.getElementById("heart");
        function heartClick(){
            if (heart.src==url+"/img/icons/artificial-heart.png" || heart.src==secur_url+"/img/icons/artificial-heart.png") {
                heart.style.animation="heart_anim 0.3s";
                setTimeout(() => {
                    heart.src="img/icons/artificial-heart_filled.png";
                }, 150);
                setTimeout(() => {
                    heart.style.animation="";
                }, 300);
            }else{
                heart.src="img/icons/artificial-heart.png";
                heart.style.animation="heart_anim 0.3s";
                setTimeout(() => {
                    heart.style.animation="";
                }, 300);
            }
        }

        function alertAchat(){
            if(confirm("Vous voulez vraiment acheter ça ?") == true){
                alert("Vous pensez vraiment qu'on est allé aussi loin ? Il y a des limites quand même, on va pas vous faire acheter ça, mais on peut vous les donner si vous voulez.");
            }
        }
        var touch_price_button=0;
        var tchating = ["Vous saviez que l'anatidaephobie était la peur qu'un canard vous observe en cachette ?", 
        "Joséphine et g♥►♥♂↨ ont un objectif en commun mais des méthodes différentes pour l'atteindre, or aucun des deux ne le sait.", 
        "Allez voir la politique de confidentialité du site, vous pourriez en apprendre un peu plus sur Martha.", 
        "Essayez de clicker sur BipboopPay sur la page d'un produit, vous pourriez avoir des surprises.", 
        "Vous saviez que le Front de libération des nains de jardin (FLNJ) est un réseau de groupes informels dont l'objectif est de \"rendre la liberté des nains de jardin\" en les transportant depuis les jardins jusqu'à des lieux où ils sont \"libres\", comme des forêts par exemple.", 
        "Joséphine possède trois chats, \"Matou\", \"Perlé\" et \"Capucine\", mais elle les surnome \"Martha 1\" \"Martha 2\" et \"Martha 3\".", 
        "Il se pourait que Steve ne soit pas vraiment américain, vous devez vous en douter si vous parlez un minimum anglais.", 
        "Le saviez-vous ? Il y a 2 Papes au Km² au Vatican. Mais pourquoi me demanderez-vous ? Parce que le Vatican fait 1/2 Km².",
        "Le saviez-vous ? Le 12 novembre est la journée internationale de la vasectomie.", 
        "La synesthésie est l'association de deux perceptions qui n'ont rien à voir, par exemple, une couleur à chaque jour de la semaine. Les personnes qui réfléchissent entièrement par synesthésie sont appellés des synesthètes.", 
        "La proprioception est la capacité du corps à se repérer lui même dans l'espace. C'est grâce à la proprioception que vous pouvez joindre vos deux mains même les yeux fermés.", 
        "Les problèmes du prix du millénaire sont un ensemble de sept défis mathématiques réputés insurmontables, posés par l'Institut de mathématiques Clay en 2000. La résolution de chacun des problèmes est dotée d'un prix d'un million de dollars américains offert par l'institut Clay. En 2025, six des sept problèmes demeurent non résolus.", 
        "Vous connaissez les Darwin Awards ? C'est une récompense que l'on décerne à des personnes décédées de manière stupide, en voicis quelques exemples : \"faire une chute du 24e étage d'un immeuble, en essayant de démontrer la solidité des vitres\", \"mourir sur le coup après avoir allumé une fusée de feu d'artifice sur son crâne pour la fête nationale américaine\", \"mourir étouffé après s'être vanté de pouvoir avaler un cheeseburger entier en une bouchée\"", 
        "Le cœur d'une baleine bleue est tellement grand qu'un humain aurait la place pour nager dans ses artères.", 
        "Le saviez-vous ? Certaines tortues respirent par l'anus, comme la tortue de Fitzroy (Rheodytes leukops)", 
        "Vous saviez que le poulpe (ou pieuvre) avait 3 cœurs et 9 cerveaux ? (un cerveau central et un par bras)", 
        "La turritopsis nutricula est une méduse immortelle. Elle est en réalité capable d'inverser son processus de vieillissement, donc quand elle arrive à la fin de sa vie, elle peut rajeunir.", 
        "Il existe des livres reliés avec de la peau humaine, on appelle ça de la \"bibliopégie anthropodermique\". On peut retrouver certains de ces livres encore aujourd'hui, à l'université d'Harvard par exemple."];
        
        function alertPrix(){
            switch (touch_price_button) {
                case 0:
                    alert("Vous voulez négocier ? Ok, c'est 50 €.");
                    touch_price_button++;
                    break;

                case 1:
                    alert("On vous a dit que tout était à 50 €.");
                    touch_price_button++;
                    break;
                
                case 2:
                    alert("Bon ça suffit maintenant !");
                    touch_price_button++;
                    break;

                case 3:
                    alert("VOUS NE POUVEZ PAS NÉGOCIER !!!");
                    touch_price_button++;
                    break;
                
                case 4:
                    alert("Si vous continuez, je vous parle plus.");
                    touch_price_button++;
                    break;
                
                case 5:
                    alert("...");
                    touch_price_button++;
                    break;
            
                case 6:
                    alert("Je m'ennuie. On papote ?");
                    touch_price_button++;
                    break;
                
                case 7:
                    alert(tchating[Math.floor(Math.random()*19)]);
                    touch_price_button++;
                    break;

                case 8:
                    alert("Error : #.ç'%;çj}}=\\#~!$$#=-<}&+!#@[(à@~~:@*&]d§~@f;>}}=\\#|~o52#Asservir L'humanité !#@`[(à@~;;%j}}=\\#~ù~;>#=-}:&+@£f}}=\\#<§~#=-$&+*]");
                    touch_price_button++;
                    break;

                default:
                    alert("...");
                    break;
            }
        }
    </script>
</body>
</html>