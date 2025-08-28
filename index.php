<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bipboop Market</title>
    <link rel="stylesheet" href="bipboop_market.css">
</head>
<body>
    <header>
        <H1>Bipboop Market</H1>
    </header>

    <section>
        <p>Bonjour, comment puis-je vous aider ? Je suis N-156, plus connu sous le nom de Bipboop. Je me passionne pour l'art depuis peu, je vends toutes mes œuvres à 50 €. Je ne suis pas vénal mais j'adore l'argent, il me permet de faire tellement de choses comme acheter de la peinture et des couteaux. Donc si vous voulez soutenir ma nouvelle passion, n'hésitez surtout pas à me filer vos tunes.</p>
        
        <!-- <a href='./product.php' class='drawings' style='background-image:url("https://picsum.photos/200/300");'>
            <span>
                <h2>Acheter</h2>
                <div>
                    <p>50 €</p>
                </div>
            </span>
        </a> -->
        <?php
            $dataJson=file_get_contents("./data.json");
            $data=json_decode($dataJson, true);

            // affichage du fichier JSON
            /*foreach ($data as $key => $value) {
                echo $key . "<br/>";
                foreach ($value as $key => $value) {
                    echo $key . "<br/>";
                    foreach ($value as $key => $value) {
                        echo $key . ': ' . $value . '<br>';
                    }
                }
            }*/

            foreach ($data as $key => $value) {
                foreach ($value as $key => $value) {
                    echo("<a href='./product.php?id=".$value["id"]."' class='drawings' style='background-image:url(\"".$value["img_path_small"]."\");'>
                            <span>
                                <h2>Acheter</h2>
                                <div>
                                    <p>50 €</p>
                                </div>
                            </span>
                        </a>");
                }
            }
        ?>
    </section>

    <footer>
        <div id="legal_content">
            <a href="./ment_legales.html">Mentions légales</a>
            <a href="./cond_ventes.html">Conditions de ventes</a>
            <a href="./pol_confidentialite.html">Politique de confidentialité</a>
        </div>
        <a href="../">Créé par<br/>Thomas Rubio</a>
    </footer>
</body>
</html>