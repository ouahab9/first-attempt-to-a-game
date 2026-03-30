<?php
session_start();

// ==================== SCENES ====================
$scenes = [

    // Début
    "start" => [
        "text" => "⚡ Connexion instable…\n> Tu as tourné le dos à Dieu, n'est-ce pas ?\n> Une voix inconnue chuchote : 'Tu sais de quoi je parle, n'est-ce pas ?'",
        "choices" => [
            "> Vous êtes qui ?" => "divinity_start",
            "> Je ne réponds pas, avant de me perdre" => "end_quit"
        ]
    ],

    "divinity_start" => [
        "text" => "> Mais tu le sais parfaitement, voyons.\n> Que veux-tu vraiment comprendre ?",
        "choices" => [
            "> Qui es-tu ?" => "future_reveal",
            "> Je ne sais pas de quoi tu parles !!!" => "trap_alert"
        ]
    ],

    "future_reveal" => [
        "text" => "> Le futur toi… tu as fait de moi ce que je suis aujourd'hui.",
        "choices" => [
            "> Comment est-ce possible ?" => "first_jump",
            "> Je refuse d'y croire" => "trap_alert"
        ]
    ],

    "trap_alert" => [
        "text" => "> Ah… tu refuses d'accepter la vérité.\n> Mais le temps n'attend personne.",
        "choices" => [
            "> Ok, laisse-moi le temps de comprendre" => "first_jump",
            "> Devenir foux" => "end_fail"
        ]
    ],

    // Premier saut temporel
    "first_jump" => [
        "text" => "> Tu observes les conséquences de tes choix passés…\n> Chaque décision a façonné ce monde étrange dans lequel nous sommes.",
        "choices" => [
            "> Si j'ai causé tout ça, pourquoi pas de paradoxe ?" => "paradox_a",
            "> Comment se fait-il que tu me parles depuis le futur ?" => "paradox_b"
        ]
    ],

    "paradox_a" => [
        "text" => "> Le temps Malheureusement n'obéit pas toujours à la logique humaine.\n> Les paradoxes ne se manifestent pas instantanément, mais leurs traces subsistent.",
        "choices" => [
            "> Malheureusement ? Pourquoi ? Explique-moi !" => "merge_self",
            "> D'accord, je vais essayer de rester calme et de comprendre" => "merge_self"
        ]
    ],

    "paradox_b" => [
        "text" => "> Il existe des règles pour préserver la temporalité.\n> Pour le moment, nous les respectons afin d'éviter un effondrement total.",
        "choices" => [
            "> Quelles règles ?" => "next_jump",
            "> Je me tire une balle" => "end_fail"
        ]
    ],

    // Fusion avec les éclats de soi
    "merge_self" => [
        "text" => "> Ta vie sera bouleversée à jamais si tu t'accroches à tout comprendre.\n> Parfois, il faut accepter le flux du temps.",
        "choices" => [
            "> Pourquoi moi ?" => "paradox_b",
            "> Peux-tu m'expliquer s'il te plaît ?" => "paradox_b"
        ]
    ],

    // Règles et choix du voyage temporel
    "next_jump" => [
        "text" => "> 1 Je ne dois pas tout te révéler du futur.\n> 2 Je ne dois pas interagir physiquement avec toi (d'où ce terminal).\n> 3 Je ne dois jamais tenter de changer le futur, même si ça te semble injuste.\n> Mais je suis là pour te guider.",
        "choices" => [
            "> Je veux comprendre chaque règle" => "rule_explain",
            "> Je choisis d'observer seulement" => "observe_only"
        ]
    ],

    "rule_explain" => [
        "text" => "> Règle 1 : Le futur est malléable, mais trop d'intervention crée des fractures.\n> Règle 2 : Tu ne dois pas rencontrer ton futur toi physiquement.\n> Règle 3 : Changer le futur directement provoque l'effondrement de la ligne temporelle.",
        "choices" => [
            "> Je comprends, mais que puis-je faire ?" => "time_mission",
            "> Je refuse ces règles" => "end_fail"
        ]
    ],

    "observe_only" => [
        "text" => "> Alors tu seras un spectateur du temps.\n> Chaque choix que tu fais maintenant affectera subtilement l'avenir.",
        "choices" => [
            "> Accepter mon rôle de spectateur" => "time_mission",
            "> Je veux tout contrôler" => "end_fail"
        ]
    ],

    // Mission temporelle
    "time_mission" => [
        "text" => "> Ta mission est simple : réparer les lignes temporelles sans créer de paradoxes.\n> Tu sauteras dans plusieurs époques, observeras, guideras, et parfois sacrifieras pour le bien du temps.",
        "choices" => [
            "> Commencer le premier saut" => "jump_era1",
            "> Je recule" => "end_fail"
        ]
    ],

    // Sauts temporels (exemple)
    "jump_era1" => [
        "text" => "> Tu te retrouves dans ton enfance… mais certains souvenirs ont disparu.\n> Une voix chuchote : 'Tu peux sauver certains, mais pas tous.'",
        "choices" => [
            "> Essayer de sauver tout le monde" => "paradox_save_all",
            "> Laisser faire le destin" => "paradox_accept"
        ]
    ],

    "paradox_save_all" => [
        "text" => "> Chaque tentative de sauver tout le monde crée des fragments de toi-même.\n> Ton esprit se divise entre plusieurs lignes temporelles.",
        "choices" => [
            "> Fusionner avec mes fragments" => "merge_self_final",
            "> Continuer malgré tout" => "next_jump_future"
        ]
    ],

    "paradox_accept" => [
        "text" => "> Laisser le destin suivre son cours préserve ton esprit, mais certaines lignes temporelles disparaissent.",
        "choices" => [
            "> Continuer vers le futur" => "next_jump_future"
        ]
    ],

    // Fusion finale
    "merge_self_final" => [
        "text" => "> En fusionnant avec tes fragments, tu deviens simultanément plusieurs versions de toi.\n> Tu peux agir partout à la fois, mais chaque action pèse sur ton esprit.",
        "choices" => [
            "> Réparer toutes les lignes temporelles" => "final_choice",
            "> Sauver seulement ceux que j’aime" => "final_choice_b"
        ]
    ],

    "next_jump_future" => [
        "text" => "> Tu sautes dans un futur où le monde est presque méconnaissable.\n> Les villes flottent, les océans brillent de lumière artificielle.",
        "choices" => [
            "> Restaurer les villes disparues" => "final_choice",
            "> Observer sans intervenir" => "final_choice_b"
        ]
    ],

    // Choix finaux
    "final_choice" => [
        "text" => "> Plot twist final : réparer totalement le temps révèle que tu es un fragment créé pour réparer le temps.\n> Le monde est sauvé, mais ton identité disparaît en dernier.",
        "choices" => [
            "> Accepter mon sacrifice" => "end_success",
        ]
    ],

    "final_choice_b" => [
        "text" => "> En choisissant seulement certaines actions, tu sauves certaines lignes temporelles, mais d'autres sombrent.\n> Une nouvelle version de toi apparaît pour continuer la réparation.\n> Le cycle ne s'arrête jamais.",
        "choices" => [
            "> Fusionner avec cette nouvelle version" => "end_success_loop",
        ]
    ],

    // Fins
    "end_success" => [
        "text" => "🌌 Le temps est réparé. Tous les fragments convergent.\n> Ton existence s'efface, mais le monde continue.\n> FIN.",
        "choices" => []
    ],

    "end_success_loop" => [
        "text" => "⏳ La boucle continue.\n> Réparer le temps est une tâche éternelle.\n> Chaque choix crée une nouvelle version de toi… et l’aventure continue.",
        "choices" => []
    ],

    "end_fail" => [
        "text" => "💀 Le temps s’effondre autour de toi.\n> Tu n’as pas pu découvrir la vérité.\n> FIN.",
        "choices" => []
    ],

    "end_quit" => [
        "text" => "🚪 Tu quittes l’aventure avant qu’elle ne commence.\n> Le futur reste inconnu pour toi.\n> FIN.",
        "choices" => []
    ],

];
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terminal du futur</title>
    <style>
        body {
            margin: 0;
            font-family: 'Courier New', monospace;
            background: #000;
            color: #33ff33;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            width: 90%;
            max-width: 720px;
            height: 85vh;
            background: rgba(0, 0, 0, 0.95);
            border: 2px solid #33ff33;
            border-radius: 8px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .message {
            flex: 1;
            white-space: pre-line;
            overflow-y: auto;
            line-height: 1.5;
            padding-right: 8px;
            font-size: 1.05rem;
        }

        .choices a {
            display: block;
            color: #33ff33;
            text-decoration: none;
            margin: 6px 0;
            padding: 6px 10px;
            border-left: 3px solid transparent;
            transition: 0.2s;
        }

        .choices a:hover {
            background: rgba(51, 255, 51, 0.15);
            border-left-color: #fff;
            padding-left: 12px;
        }

        .cursor::after {
            content: "_";
            animation: blink 1s step-end infinite;
        }

        @keyframes blink {

            0%,
            50%,
            100% {
                opacity: 1;
            }

            51%,
            99% {
                opacity: 0;
            }
        }

        .music-toggle {
            color: #33ff33;
            background: #000;
            border: 1px solid #33ff33;
            padding: 4px 8px;
            cursor: pointer;
            margin-top: 8px;
            font-family: monospace;
        }

        .face {
            display: block;
            margin: 0 auto 20px auto;
            width: 160px;
            height: 160px;
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Affichage du visage -->
        <img src="istockphoto-1718688461-612x612.jpg" alt="Visage" class="face">

        <div id="text" class="message cursor"></div>
        <div class="choices" id="choicesContainer"></div>

        <div style="text-align:center;">
            <button id="musicToggle" class="music-toggle">▶ MUSIQUE</button>
        </div>
        <div style="margin-top:10px;text-align:center;">
            <a href="reset.php" style="color:#33ff33;text-decoration:none;">> REBOOT</a>
        </div>
    </div>

    <!-- Audio -->
    <audio id="bgmusic" loop preload="auto">
        <source src="musique2.wav" type="audio/mpeg">
    </audio>

    <script>
        const scenes = <?php echo json_encode($scenes); ?>;
        let currentScene = 'start';

        const textElement = document.getElementById('text');
        const choicesContainer = document.getElementById('choicesContainer');
        const bgMusic = document.getElementById('bgmusic');
        const musicToggle = document.getElementById('musicToggle');

        // ===== Effet machine à écrire =====
        function typeScene(sceneKey) {
            textElement.innerHTML = '';
            choicesContainer.innerHTML = '';
            let text = scenes[sceneKey].text;
            let i = 0;

            function typeChar() {
                if (i < text.length) {
                    textElement.innerHTML += text.charAt(i);
                    i++;
                    setTimeout(typeChar, 25);
                } else {
                    textElement.classList.remove('cursor');
                    showChoices(sceneKey);
                }
            }
            textElement.classList.add('cursor');
            typeChar();
        }

        // ===== Affichage des choix =====
        function showChoices(sceneKey) {
            const choices = scenes[sceneKey].choices;
            for (const choiceText in choices) {
                const a = document.createElement('a');
                a.href = "#";
                a.innerText = choiceText;
                a.onclick = (e) => {
                    e.preventDefault();
                    currentScene = choices[choiceText];
                    typeScene(currentScene);
                }
                choicesContainer.appendChild(a);
            }
        }

        // ===== Gestion musique =====
        function toggleMusic() {
            if (bgMusic.paused) {
                bgMusic.play();
                musicToggle.innerText = "⏸ MUSIQUE";
            } else {
                bgMusic.pause();
                musicToggle.innerText = "▶ MUSIQUE";
            }
        }
        musicToggle.addEventListener('click', toggleMusic);

        ['click', 'keydown', 'touchstart'].forEach(evt => {
            document.addEventListener(evt, () => {
                if (bgMusic.paused) bgMusic.play();
            }, {
                once: true
            });
        });

        // ===== Lancer la scène initiale =====
        typeScene(currentScene);
    </script>
</body>

</html>