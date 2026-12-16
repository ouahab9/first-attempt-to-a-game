// scenes.js — toute l'histoire du jeu
const scenes = {

    // Début
    start: {
        text: "⚡ Connexion instable…\n> Tu as tourné le dos à Dieu, n'est-ce pas ?\n> Une voix inconnue chuchote : « Tu sais de quoi je parle, n'est-ce pas ? »",
        choices: [
            ["> Vous êtes qui ?", "divinity_start"],
            ["> Je ne réponds pas, avant de me perdre", "end_quit"]
        ]
    },

    divinity_start: {
        text: "> Mais tu le sais parfaitement, voyons.\n> Que veux-tu vraiment comprendre ?",
        choices: [
            ["> Qui es-tu ?", "future_reveal"],
            ["> Je ne sais pas de quoi tu parles !!!", "trap_alert"]
        ]
    },

    future_reveal: {
        text: "> Le futur toi… tu as fait de moi ce que je suis aujourd'hui.",
        choices: [
            ["> Comment est-ce possible ?", "first_jump"],
            ["> Je refuse d'y croire", "trap_alert"]
        ]
    },

    trap_alert: {
        text: "> Ah… tu refuses d'accepter la vérité.\n> Mais le temps n'attend personne.",
        choices: [
            ["> Ok, laisse-moi le temps de comprendre", "first_jump"],
            ["> Devenir fou", "end_fail"]
        ]
    },

    // Premier saut temporel
    first_jump: {
        text: "> Tu observes les conséquences de tes choix passés…\n> Chaque décision a façonné ce monde étrange dans lequel nous sommes.",
        choices: [
            ["> Si j'ai causé tout ça, pourquoi pas de paradoxe ?", "paradox_a"],
            ["> Comment se fait-il que tu me parles depuis le futur ?", "paradox_b"]
        ]
    },

    paradox_a: {
        text: "> Le temps, malheureusement, n'obéit pas toujours à la logique humaine.\n> Les paradoxes ne se manifestent pas instantanément, mais leurs traces subsistent.",
        choices: [
            ["> Malheureusement ? Pourquoi ? Explique-moi !", "merge_self"],
            ["> D'accord, je vais essayer de rester calme et de comprendre", "merge_self"]
        ]
    },

    paradox_b: {
        text: "> Il existe des règles pour préserver la temporalité.\n> Pour le moment, nous les respectons afin d'éviter un effondrement total.",
        choices: [
            ["> Quelles règles ?", "next_jump"],
            ["> Je coupe la connexion", "end_fail"]
        ]
    },

    // Fusion avec les éclats de soi
    merge_self: {
        text: "> Ta vie sera bouleversée à jamais si tu t'accroches à tout comprendre.\n> Parfois, il faut accepter le flux du temps.",
        choices: [
            ["> Pourquoi moi ?", "why_me"],
            ["> Peux-tu m'expliquer s'il te plaît ?", "paradox_b"]
        ]
    },

    // Règles du voyage temporel
    next_jump: {
        text: "> 1. Je ne dois pas tout te révéler du futur.\n> 2. Je ne dois pas interagir physiquement avec toi (d'où ce terminal).\n> 3. Je ne dois jamais tenter de changer le futur, même si ça te semble injuste.\n> Mais je suis là pour te guider.",
        choices: [
            ["> Je veux comprendre chaque règle", "rule_explain"],
            ["> Je choisis d'observer seulement", "observe_only"]
        ]
    },

    rule_explain: {
        text: "> Règle 1 : le futur est malléable, mais trop d'intervention crée des fractures.\n> Règle 2 : tu ne dois pas rencontrer ton futur toi physiquement.\n> Règle 3 : changer le futur directement provoque l'effondrement de la ligne temporelle.",
        choices: [
            ["> Je comprends, mais que puis-je faire ?", "time_mission"],
            ["> Je refuse ces règles", "end_fail"]
        ]
    },

    observe_only: {
        text: "> Alors tu seras un spectateur du temps.\n> Chaque choix que tu fais maintenant affectera subtilement l'avenir.",
        choices: [
            ["> Accepter mon rôle de spectateur", "time_mission"],
            ["> Je veux tout contrôler", "end_fail"]
        ]
    },

    // Mission temporelle
    time_mission: {
        text: "> Ta mission est simple : réparer les lignes temporelles sans créer de paradoxes.\n> Tu sauteras dans plusieurs époques, observeras, guideras, et parfois sacrifieras pour le bien du temps.",
        choices: [
            ["> Commencer le premier saut", "jump_era1"],
            ["> Je recule", "end_fail"]
        ]
    },

    // Sauts temporels
    jump_era1: {
        text: "> Tu te retrouves dans ton enfance… mais certains souvenirs ont disparu.\n> Une voix chuchote : « Tu peux sauver certains, mais pas tous. »",
        choices: [
            ["> Essayer de sauver tout le monde", "paradox_save_all"],
            ["> Laisser faire le destin", "paradox_accept"],
            ["> Chercher d'où vient la voix", "hidden_room"]
        ]
    },

    paradox_save_all: {
        text: "> Chaque tentative de sauver tout le monde crée des fragments de toi-même.\n> Ton esprit se divise entre plusieurs lignes temporelles.",
        choices: [
            ["> Fusionner avec mes fragments", "merge_self_final"],
            ["> Continuer malgré tout", "next_jump_future"]
        ]
    },

    paradox_accept: {
        text: "> Laisser le destin suivre son cours préserve ton esprit, mais certaines lignes temporelles disparaissent.",
        choices: [
            ["> Continuer vers le futur", "next_jump_future"],
            ["> Rester dans mon enfance pour toujours", "end_childhood"]
        ]
    },

    // Fusion finale
    merge_self_final: {
        text: "> En fusionnant avec tes fragments, tu deviens simultanément plusieurs versions de toi.\n> Tu peux agir partout à la fois, mais chaque action pèse sur ton esprit.",
        choices: [
            ["> Réparer toutes les lignes temporelles", "final_choice"],
            ["> Sauver seulement ceux que j'aime", "final_choice_b"]
        ]
    },

    next_jump_future: {
        text: "> Tu sautes dans un futur où le monde est presque méconnaissable.\n> Les villes flottent, les océans brillent de lumière artificielle.",
        choices: [
            ["> Restaurer les villes disparues", "final_choice"],
            ["> Observer sans intervenir", "final_choice_b"],
            ["> Chercher quelqu'un dans cette ville", "future_stranger"]
        ]
    },

    // Choix finaux
    final_choice: {
        text: "> Plot twist final : réparer totalement le temps révèle que tu es un fragment créé pour réparer le temps.\n> Le monde est sauvé, mais ton identité disparaît en dernier.",
        choices: [
            ["> Accepter mon sacrifice", "end_success"],
            ["> Refuser de disparaître", "end_rebel"]
        ]
    },

    final_choice_b: {
        text: "> En choisissant seulement certaines actions, tu sauves certaines lignes temporelles, mais d'autres sombrent.\n> Une nouvelle version de toi apparaît pour continuer la réparation.\n> Le cycle ne s'arrête jamais.",
        choices: [
            ["> Fusionner avec cette nouvelle version", "end_success_loop"]
        ]
    },

    // Fins
    end_success: {
        title: "Le sacrifice",
        text: "🌌 Le temps est réparé. Tous les fragments convergent.\n> Ton existence s'efface, mais le monde continue.\n> FIN.",
        choices: []
    },

    end_success_loop: {
        title: "La boucle",
        text: "⏳ La boucle continue.\n> Réparer le temps est une tâche éternelle.\n> Chaque choix crée une nouvelle version de toi… et l'aventure continue.",
        choices: []
    },

    end_fail: {
        title: "L'effondrement",
        text: "💀 Le temps s'effondre autour de toi.\n> Tu n'as pas pu découvrir la vérité.\n> FIN.",
        choices: []
    },

    end_quit: {
        title: "L'abandon",
        text: "🚪 Tu quittes l'aventure avant qu'elle ne commence.\n> Le futur reste inconnu pour toi.\n> FIN.",
        choices: []
    },

    // ===== Branche : le visage effacé =====
    why_me: {
        text: "> Parce que c'est toi qui as tout commencé.\n> Regarde ce visage sans traits : c'est ce qu'il reste de toi.",
        choices: [
            ["> Montre-moi mon visage", "face_reveal"],
            ["> Je ne veux pas savoir", "paradox_b"]
        ]
    },

    face_reveal: {
        text: "> Ton visage s'efface chaque fois que la ligne temporelle se brise.\n> Je ne l'ai pas perdu. Je l'ai donné pour que tu puisses continuer.",
        choices: [
            ["> Combien de fois ?", "loop_count"],
            ["> Rends-moi mon visage", "end_mirror"]
        ]
    },

    loop_count: {
        text: "> Cent quarante-sept fois.\n> Tu es la cent quarante-huitième version. Et tu poses toujours les mêmes questions.",
        choices: [
            ["> Alors tout recommence encore ?", "next_jump"],
            ["> Je veux briser la boucle", "break_loop"]
        ]
    },

    break_loop: {
        text: "> Il existe un moyen. Mais il faut effacer la voix qui te parle.\n> Autrement dit : moi.",
        choices: [
            ["> Te faire taire", "end_silence"],
            ["> Fusionner avec toi", "end_merge_voice"]
        ]
    },

    // ===== Branche : la pièce cachée =====
    hidden_room: {
        text: "> Dans la maison de ton enfance, il y a une pièce qui n'a jamais existé.\n> Un vieux terminal y clignote, branché sur rien.\n> L'écran affiche : « Je t'attendais. »",
        choices: [
            ["> Taper un message", "end_message"],
            ["> Débrancher le terminal", "end_unplug"]
        ]
    },

    // ===== Branche : l'enfant du futur =====
    future_stranger: {
        text: "> Au milieu des villes flottantes, un enfant te regarde.\n> Il a ton visage, avant qu'il ne s'efface.\n> « Tu viens réparer le temps ? Moi aussi. »",
        choices: [
            ["> Lui confier la réparation", "end_heir"],
            ["> Lui mentir pour le protéger", "end_lie"]
        ]
    },

    // ===== Nouvelles fins =====
    end_mirror: {
        title: "Le miroir",
        text: "🪞 Le visage se reforme, pixel après pixel…\n> Mais ce que tu vois dans le miroir n'est pas toi.\n> C'est la voix. Elle sourit avec ta bouche.\n> FIN.",
        choices: []
    },

    end_silence: {
        title: "Le silence",
        text: "🔇 Le terminal s'éteint. Plus aucune voix.\n> La boucle est brisée… mais plus personne ne saura jamais ce qui s'est passé.\n> Tu ouvres les yeux dans une chambre ordinaire, un jour ordinaire.\n> FIN.",
        choices: []
    },

    end_merge_voice: {
        title: "La voix",
        text: "🧬 Toi et la voix ne faites plus qu'un.\n> Tu es désormais celui qui murmure aux autres versions de toi.\n> Quelque part, un terminal s'allume : « Connexion instable… »\n> FIN.",
        choices: []
    },

    end_message: {
        title: "Le premier message",
        text: "⌨️ Tu tapes : « Tu as tourné le dos à Dieu, n'est-ce pas ? »\n> La phrase part vers le futur.\n> C'est donc toi qui as écrit la toute première ligne. Depuis le début, la voix, c'était toi.\n> FIN.",
        choices: []
    },

    end_unplug: {
        title: "Le câble",
        text: "🔌 Tu arraches le câble. L'écran s'éteint.\n> Les souvenirs perdus ne reviennent pas, mais plus rien ne te cherche non plus.\n> Tu grandis, simplement.\n> FIN.",
        choices: []
    },

    end_childhood: {
        title: "L'enfance",
        text: "🧸 Tu refuses de repartir. Le futur s'efface sans toi.\n> Tu grandis en paix, hanté par un rêve de terminal vert que tu ne comprendras jamais.\n> FIN.",
        choices: []
    },

    end_heir: {
        title: "L'héritier",
        text: "🌱 Tu lui transmets tout ce que tu sais.\n> Tu t'effaces, mais ce n'est plus un sacrifice : c'est une passation.\n> Le temps sera réparé, lentement, par quelqu'un qui n'est pas seul.\n> FIN.",
        choices: []
    },

    end_lie: {
        title: "Le mensonge",
        text: "🤥 « Il n'y a rien à réparer. »\n> L'enfant te croit et repart jouer. Les lignes temporelles continuent de s'effondrer en silence.\n> Tu as sauvé un enfant. Tu as condamné un monde.\n> FIN.",
        choices: []
    },

    end_rebel: {
        title: "La rebelle",
        text: "🔥 Tu refuses de disparaître.\n> Le temps reste fissuré, mais ton identité tient bon.\n> Tu restes, incomplet et libre, dans un monde qui n'est plus tout à fait réel.\n> FIN.",
        choices: []
    }
};
