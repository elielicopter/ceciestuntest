<?php
// Page synopsis Shrek (2001) - thème marais
$titre = "Shrek (2001) — Le synopsis complet";

$personnages = [
    "Shrek"            => "Un ogre bougon qui ne demande qu'une chose : qu'on le laisse tranquille dans son marais.",
    "L'Âne"            => "Un âne bavard et collant, qui devient malgré tout le meilleur ami de Shrek.",
    "Fiona"            => "Une princesse enfermée dans un donjon gardé par une dragonne, qui cache un secret.",
    "Lord Farquaad"    => "Le seigneur de Duloc, petit par la taille et grand par l'ambition, qui veut devenir roi.",
    "La Dragonne"      => "La gardienne du donjon de Fiona, qui tombe sous le charme de l'Âne.",
];

$chapitres = [
    "Un marais envahi" => "Shrek vit seul et heureux dans son marais, loin des villageois qui le craignent. Tout bascule lorsque Lord Farquaad expulse toutes les créatures de contes de fées de son royaume : les trois petits cochons, Pinocchio, les sept nains, le loup déguisé en grand-mère et bien d'autres débarquent chez Shrek. Au passage, Shrek a sauvé un âne qui parle des gardes de Farquaad, et celui-ci refuse désormais de le lâcher.",
    "Le marché avec Farquaad" => "Pour récupérer son marais, Shrek part à Duloc, accompagné de l'Âne, afin de se plaindre directement à Farquaad. Le seigneur organise justement un tournoi pour désigner le chevalier qui ira délivrer la princesse Fiona : l'épouser lui permettrait de devenir roi. Shrek remporte le tournoi à sa façon, et Farquaad lui propose un marché : s'il ramène Fiona, il récupère son marais vidé de ses squatteurs.",
    "Le château de la dragonne" => "Shrek et l'Âne traversent un pont branlant au-dessus de la lave pour atteindre le château. Pendant que Shrek trouve Fiona dans la plus haute tour, l'Âne tombe nez à nez avec la dragonne… qui, au lieu de le dévorer, s'éprend de lui. Les trois s'échappent de justesse. Fiona, qui attendait un prince charmant, est très déçue de découvrir que son sauveur est un ogre.",
    "Le voyage du retour" => "Sur le chemin de Duloc, la princesse insiste pour s'arrêter avant chaque coucher de soleil et s'isoler pour la nuit. Peu à peu, Shrek et Fiona se découvrent des points communs : ils rient, se chamaillent, affrontent ensemble Robin des Bois et sa bande, et commencent à tomber amoureux. Shrek se confie aussi à l'Âne : tout le monde le juge sur son apparence avant même de le connaître.",
    "Le secret de Fiona" => "Un soir, l'Âne découvre la vérité : Fiona est victime d'un sortilège. Chaque nuit, elle se transforme en ogresse, et seul le baiser d'un véritable amour pourra lui rendre sa « vraie » forme. Shrek, qui n'entend que la fin de la conversation, croit qu'elle le trouve monstrueux. Blessé, il se ferme et ramène Fiona à Farquaad, qui l'a rejointe à l'aube.",
    "Le mariage interrompu" => "Shrek retourne dans son marais enfin libéré, mais il est malheureux. L'Âne lui explique le malentendu, et Shrek comprend qu'il doit agir. Grâce à la dragonne, ils foncent jusqu'à la cathédrale de Duloc et interrompent le mariage juste avant le « oui ». Le soleil se couche, Fiona se transforme devant tout le monde, Farquaad la repousse avec dégoût… et finit avalé par la dragonne.",
    "Et ils vécurent… heureux" => "Shrek déclare son amour à Fiona et l'embrasse. Le sort se rompt : Fiona garde définitivement son apparence d'ogresse, car c'est celle du véritable amour. Elle est heureuse ainsi. Shrek et Fiona se marient dans le marais, entourés de l'Âne, de la dragonne et de toutes les créatures de contes de fées, avant une grande fête finale.",
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titre) ?></title>
    <style>
        body {
            margin: 0;
            font-family: Georgia, "Times New Roman", serif;
            background: linear-gradient(180deg, #a8c66c 0%, #5a7d2a 60%, #3b4f1c 100%);
            color: #2b2410;
            min-height: 100vh;
        }
        header {
            text-align: center;
            padding: 40px 20px 20px;
            color: #f4ecc2;
            text-shadow: 3px 3px 0 #3b2a14;
        }
        header h1 { font-size: 2.6em; margin: 0; letter-spacing: 2px; }
        header p  { font-style: italic; margin-top: 8px; }
        main {
            max-width: 850px;
            margin: 0 auto 40px;
            background: #f4ecc2;
            border: 6px solid #6b4a24;
            border-radius: 12px;
            padding: 30px 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,.4);
        }
        h2 {
            color: #4a6b1e;
            border-bottom: 3px dashed #8b6a3e;
            padding-bottom: 6px;
        }
        h3 { color: #6b4a24; margin-bottom: 4px; }
        .perso {
            background: #dfe8b5;
            border-left: 6px solid #6a9a2a;
            padding: 8px 14px;
            margin: 8px 0;
            border-radius: 6px;
        }
        .chapitre p { line-height: 1.6; text-align: justify; }
        .panneau {
            display: inline-block;
            background: #8b6a3e;
            color: #f4ecc2;
            padding: 10px 20px;
            border: 3px solid #4a3418;
            transform: rotate(-3deg);
            font-weight: bold;
            margin-bottom: 20px;
        }
        footer {
            text-align: center;
            color: #f4ecc2;
            padding-bottom: 30px;
            font-size: .9em;
        }
    </style>
</head>
<body>
    <header>
        <h1>🧅 <?= htmlspecialchars($titre) ?> 🧅</h1>
        <p>« Les ogres, c'est comme les oignons : ça a des couches. »</p>
    </header>

    <main>
        <div class="panneau">⚠ PROPRIÉTÉ PRIVÉE — DÉFENSE D'ENTRER ⚠</div>

        <h2>Les personnages</h2>
        <?php foreach ($personnages as $nom => $desc): ?>
            <div class="perso">
                <strong><?= htmlspecialchars($nom) ?></strong> : <?= htmlspecialchars($desc) ?>
            </div>
        <?php endforeach; ?>

        <h2>L'histoire</h2>
        <?php $i = 1; foreach ($chapitres as $titreChap => $texte): ?>
            <div class="chapitre">
                <h3><?= $i++ ?>. <?= htmlspecialchars($titreChap) ?></h3>
                <p><?= htmlspecialchars($texte) ?></p>
            </div>
        <?php endforeach; ?>
    </main>

    <footer>
        Page générée le <?= date('d/m/Y à H:i') ?> — depuis le marais 🐸
    </footer>
</body>
</html>
