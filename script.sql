CREATE TABLE IF NOT EXISTS books (
	bookId int(11) PRIMARY KEY NOT NULL AUTO_INCREMENT,
	bookTitle TINYTEXT NOT NULL,
	bookEdition TINYTEXT NOT NULL,
	bookAuthor TINYTEXT NOT NULL,
	bookPubDate DATE NOT NULL,
	bookDes TEXT NOT NULL,
	bookPrice int(10) NOT NULL,
	bookGenre TINYTEXT NOT NULL,
	bookImg TEXT NOT NULL
);

INSERT INTO books (bookId,bookTitle,bookEdition,bookAuthor,bookPubDate,bookDes,bookPrice,bookGenre,bookImg) VALUES
(1, "Le tour du monde en quatre-vingts jours", "Pierre-Jules Hetzel","Jules Verne","1873-01-30","L’histoire suit Phileas Fogg, un gentleman anglais qui fait un pari audacieux de faire le tour du monde en 80 jours. Accompagné de son fidèle serviteur Passepartout, Fogg se lance dans une aventure palpitante remplie de rebondissements.",2001,"Aventure","../images/images_livres/tour_du_monde_80_jours.png"),
(2, "Le destin de l'épéé", "Aventure & Co","Dave Ducan","2023-06-01","Au fil de l’histoire, Tomas et ses compagnons traverseront des contrées mystérieuses, affronteront des créatures fantastiques et résoudront des énigmes ancestrales. Ils devront également surmonter leurs peurs et apprendre à se faire confiance les uns aux autres pour réussir leur mission.",2002,"Aventure","../images/images_livres/le_destin_de_l_epee.png"),
(3, "Les Carnets de l’Explorateur perdu", "Aventure éternelle","Jacques Abeille","2022-09-01","Ce roman captivant vous prolonge dans les aventures extraordinaires de Sarah, une jeune archéologue passionnée par les mystères du passé. Alors qu’elle explore les ruines d’une ancienne cité oubliée, Sarah découvre un artefact unique qui lui révèle l ’existence d’une civilisation perdue depuis des millénaires.  Animée par la soif de savoir et d’aventure, elle décide de se lancer dans une quête périlleuse pour percer les secrets de cette ancienne civilisation.",2003,"Aventure","../images/images_livres/carnets_explorateur_perdu.png"),
(4, "Elémir et l'odyssée des éléments", "Livre magique","Pierre Lefèvre","2023-03-15","Dans ce livre captivant, écrit par l’auteur talentueux Pierre Lefèvre, vous serez transporté dans un monde fantastique ou les éléments naturels prennent vie. L’histoire suit les aventures d’Ethan, un jeune héros courageux qui découvre qu’il possède le pouvoir de manipuler les éléments ; le feu, l’eau, la terre et l’air.
Accompagné de ses amis fidèles, Ethan se lance dans une quête périlleuse pour sauver son royaume de la destruction imminente. Ils devront affronter des créateurs mythiques, résoudre des énigmes ancestrales et relever de nombreux défis tout au long de leur voyage épique à travers des contrées magiques et des paysages enchanteurs.",2004,"Aventure","../images/images_livres/odysee_des_elements.png"),
(5, "Source des tempêtes", "Aventure éternelle","
Nathalie Dau","2022-09-10","Les ténèbres ont un cœur de lumière.
vu l’enfant dans la tempête. J’ai entraperçu l’azur de sa magie étrange et intense, mon univers s’est métamorphosé.Moi qui me sentais si seul, si désespéré, j’ai découvert soudain pourquoi j’étais venu au monde : pour protéger celui qu’on m’a donné pour frère. Un frère pas tout à fait humain, pas tout à fait possible.Le protéger des autres et de lui-même : des décisions qu’il voudrait prendre afin de résoudre sa maudite Énigme. Car ce petit est doué pour se mettre – nous mettre – en péril ! Mais j’ai la faiblesse de croire que je suis plus têtu que lui.

Je l’ai su quand j’ai 
Les mages bleus, servants de l’Équilibre, ont été décimés, mais l’un des leurs a survécu au prix de son honneur, guidé par le besoin impérieux de transmettre la vie. Ses fils : Cerdric et Ceredawn, nés pour devenir les héros de ce voyage riche en périls, depuis les Marches jusqu’au séminaire d’Atilda.",2005,"Aventure","../images/images_livres/source_des_tempetes.jpg"),

(6, "Les échos de l'âme", "Vers libres","Clara Rousseau","2023-04-05","Ecrit par la poétesse talentueuse Clara Rousseau. C’était le dimanche des Rameaux, Echo Bodine a prié pour obtenir une meilleur compréhension des mondes spirituels et, et, trois jours plus tard ,elle partait pour un fabuleux voyage. Laissant son corps derrière, elle a traversé la vie, la mort , et elle est même allée au-delà , dans ce qu’elle nous présente comme une vision époustouflante de la vie après la mort. Les échos de l’âme s’avèrent aussi réconfortant qu’éclairant .",2006,"Poésie","../images/images_livres/les_echos_de_l_ame.png"),
(7, "Les ailes de l'âme", "Les éditions Harmonie","Dadi Janki","2001-06-01","Dadi Janki est une yogi, un être qui cherche l’union avec Dieu. Son existence fut consacrée à bâtir une expérience intrinsèque du divin, et à la partager avec le monde. Cet ouvrage révèle une sagesse accomplie de l’essence spirituelle de l’être, et la façon dont cette vérité peut être appliquée et nourrie chaque jour.",2007,"Poésie","../images/images_livres/les_ailes_de_l_ame.png"),
(8, "Jusqu'à l'aube", "Les éditions Lyrisme","Seana Landchild","2021-07-28","Jean-Pierre Rochat écrit comme il respire, à pleins poumons, en haut de sa montagne à la belle herbe grasse, dans la partie francophone du canton de Berne. Au petit matin brumeux, alors que persiste la mémoire des rêves, il note ses incursions dans l’étrange, puis sort soigner ses bêtes .Les messages qu’il nous adresse sentent la chèvre, le cheval ou le sapin .Ce sont « les mini -romans  de sa vie ».",2008,"Poésie","../images/images_livres/jusqua_l_aube.png"),
(9, "A l'aube de nouveaux horizons", "Aube Nouvelle","Nathalie A. Cabrol","2023-03-05","Un soir de décembre Jean , un jeune écrivain rencontre un étrange personnage…Le lendemain matin , cela lui semble n’être qu’un rêve. Mais toutes les nuits qui suivent, il rencontrera d’autres personnages étranges sortis de ses lectures. Et ces  pages noircies retrouvées chaque matin sur son bureau ? rêve ou réalité ? Quelle est la limite de l’imaginaire de ce jeune auteur ?",2009,"Poésie","../images/images_livres/a_l_aube_de_nouveaux_horizons.png"), 
(10, "L'éclat de lumière après l'errance", "Etoile filante","Gilbert Roque","2023-07-10","Chaque fois que je parle, je cherche à ouvrir pour vous une fenêtre , à élargir vos horizons afin que vous puissiez un jour embrasser l’immensité. La vie est un monde vaste, infini, et nous avons l’éternité pour l’explorer. C’est à cela d’ailleurs que l’on juge de l’importance d’une question : au temps qu’il faut pour en faire le tour. Une question qui est rapidement résolue n’est pas une question essentielle.  Les questions essentielles se confondent avec la vie, et la vie est sans limites…",2010,"Poésie","../images/images_livres/eclat_de_lumiere_apres_l_erance.png"), 
(11, "Dragons des profondeurs", "Librairie Antique Eternelle","Margaret Weis, Tracy Hickman","2008-02-10","Ce livre est une reproduction fidèle du journal tenu par le Grand Magicien , « Septimus Agorius » , dans lequel il compte les combats livrés pour tuer et chasser les mauvais dragons hors du royaume, comme le lui a demandé le roi sur son lit de mort. Au cours de cette mission périlleuse, il fut accompagné non seulement par les plus valeureux guerriers du Roi mais aussi par une petite troupe d’artistes et d’artisans dont le rôle était d’illustrer les combats, de collecter des spécimens et de rassembler le plus d’informations possible sur ces bêtes mystérieuses. A la fois livre d’aventure et encyclopédie, cet ouvrage est devenu une source de référence précieuse pour les passionnés de dragons du monde entier.",2011,"Poésie","../images/images_livres/dragons_des_profondeurs.png"),

(12,"Harry Potter à l'école des sorciers","Gallimard jeunesse","J.K. Rowling","2023-05-25","Le jour de ses onze ans, Harry Potter, un orphelin élevé par un oncle et une tante qui le détestent, voit son existence bouleversée. Un géant vient le chercher pour l'emmener à Poudlard, une école de sorcellerie ! Voler en balai, jeter des sorts, combattre les trolls : Harry révèle de grands talents. Mais un mystère entoure sa naissance et l'effroyable V., le mage dont personne n'ose prononcer le nom.",2012,"Fantaisie","../images/images_livres/harry_potter_a_l_ecole_des_sorciers.jpg"), 
(13,"Harry Potter et la Chambre des Secrets","Gallimard jeunesse","J.K. Rowling","2023-05-25","Une rentrée fracassante en voiture volante, une étrange malédiction qui s'abbat sur les élèves... cette nouvelle année à l'école des sorciers ne s'annonce pas de tout repos ! Entre les cours de potions magiques, les matchs de Quidditch et les combats de mauvais sorts, Harry et ses amis Ron et Hermione trouveront-ils le temps de percer le mystère de la Chambre des Secrets ?",2013,"Fantaisie","../images/images_livres/harry_potter_et_la_chambre_des_secrets.jpg"), 
(14,"Harry Potter et le prisonnier d'Azkaban","Gallimard jeunesse","J.K. Rowling","2023-05-25","Sirius Black, le dangereux criminel qui s'est échappé de la forteresse d'Azkaban, recherche Harry Potter. C'est donc sous bonne garde que l'apprenti sorcier fait sa rentrée à Poudlard. Au programme : des cours de divination, la fabrication d'une potion de Ratatinage, le dressage des hippogriffes... Mais Harry est-il vraiment à l'abri du danger qui le menace ?",2014,"Fantaisie","../images/images_livres/harry_potter_et_le_prisonnier_d_azkaban.jpg"), 
(15,"Harry Potter et la Coupe de Feu","Gallimard jeunesse","J.K. Rowling","2023-05-25","En ce début d'année à Poudlard, une grande nouvelle attend Harry, Ron et Hermione : la tenue d'un tournoi de magie exceptionnel entre les plus célèbres écoles de sorcellerie. Déjà les délégations étrangères font leur entrée. Harry se réjouit... Trop vite. Il va au-devant des événements les plus dramatiques qu'il ait jamais connus.",2015,"Fantaisie","../images/images_livres/harry_potter_et_la_coupe_de_feu.jpg"), 
(16,"Harry Potter et l'Ordre du Phénix","Gallimard jeunesse","J.K. Rowling","2023-05-25","À quinze ans, Harry entre en cinquième année à Poudlard, mais il n'a jamais été si anxieux. L'adolescence, la perspective des examens et ces étranges cauchemars... Car Celui-Dont-On-Ne-Doit-Pas-Prononcer-Le-Nom est de retour. Le ministère de la Magie semble ne pas prendre cette menace au sérieux, contrairement à Dumbledore. La résistance s'organise alors autour de Harry, qui va devoir compter sur le courage et la fidélité de ses amis...",2016,"Fantaisie","../images/images_livres/harry_potter_et_l_ordre_du_phoenix.jpg"), 

(17,"Le Club des Cinq - Les Cinq contre le masque noir","Bb Rose Verte","Claude Voilier","2022-09-21","Les Cinq passent leurs vacances sur un paquebot de luxe. Mais, dès le départ, la croisière s'annonce mouvementée. On apprend qu'un célèbre cambrioleur international se trouve à bord ! Étrange malfaiteur dont jamais personne n'a pu voir le visage, car il se cache derrière un masque noir... Le Club des Cinq est bien décidé à découvrir le bandit parmi les passagers avant que le paquebot n'arrive à quai.",2017,"Enfants","../images/images_livres/les_cinq_contre_le_masque_noir.jpg"), 
(18,"Lucky Luke - Tome 10 : Alerte aux Pieds-Bleus","Dupuis","Morris","1989-01-01","Ce personnage immortel parcourt depuis 1947 (44 ans !) l'histoire de l'ouest américain. Il y a rencontré des personnages célèbres (Jesse James, Calamity Jane, Billy the Kid, Sarah Bernhardt...). Lucky Luke est l'homme des missions impossibles, le défenseur des pauvres, des veuves et des orphelins, bref le parfait héros ! Son cheval, Jolly Jumper, est un parfait compagnon de ce 'poor lonesome cowboy'. Les frères Dalton se dressent perpétuellement sur le chemin de Lucky Luke ce qui permet à ce dernier de les poursuivre...",2018,"Enfants","../images/images_livres/lucky_luke_alerte_aux_pieds_bleus.jpg"), 
(19,"Le pays des contes - Tome 4 : Au-delà des royaumes","Michel Lafon Poche","Chris Colfer","2017-06-08","Depuis que l'Homme masqué lui a échappé, Alex n'a qu'une obsession : le retrouver. Sauf qu'elle a été déchue du Conseil des fées et que tous refusent de croire que cet homme est une véritable menace. Heureusement, elle peut compter sur l'aide de son frère jumeau, Conner, de Boucle d'or, du Petit Chaperon rouge et de la Mère l'Oie. Grâce à eux, elle découvre le plan démoniaque de son ennemi : armé d'une potion capable de transformer n'importe quel livre en portail vers d'autres univers, il part recruter une armée de méchants de la littérature afin de conquérir le Pays des contes...",2019,"Enfants","../images/images_livres/au_dela_des_royaumes.jpg"), 
(20,"DISNEY - Histoires pour les tout-petits - Les aventures de Winnie","Hachette Disney","Disney","2021-06-23","Un adorable recueil d’histoires pour les 2-4 ans, avec Winnie en compagnon de lecture  !
Dans ce recueil d’histoires pour les tout-petits, l’enfant découvre 5 courtes aventures illustrées, avec Winnie l’Ourson et ses amis comme héros. Grâce à son vocabulaire simple et adapté, sa couverture en mousse et ses pages indéchirables manipulables par des petites mains, ce recueil promet un moment de lecture et de tendresse entre parents et enfants.
Dès 2 ans.",2020,"Enfants","../images/images_livres/disney_histoires_pour_les_tout-petits_les_aventures_de_winnie.jpg"), 
(21,"La légende du colibri","Actes Sud Junior","Denis Kormann","2016-05-25","Un jour, il y eut un immense incendie dans la forêt. Les animaux terrifiés assistaient impuissants au désastre. Tous, sauf le petit Colibri qui s'activait, allant chercher quelques gouttes avec son bec pour les jeter sur le feu. 'Je fais ma part' répétait-il aux autres animaux incrédules. Une légende amérindienne qui invite chacun à prendre sa part dans la défense de la planète.",2021,"Enfants","../images/images_livres/la_legende_du_colibri.jpg");

/*

 ^^^^^
 |||||
livres


autres tables
||||||||||||
vvvvvvvvvvvv		*/

CREATE TABLE IF NOT EXISTS users (
	userId int(11) PRIMARY KEY NOT NULL AUTO_INCREMENT,
	userName TINYTEXT NOT NULL,
	userMail TINYTEXT NOT NULL,
	userPwd LONGTEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS posts (
	postId int(11) PRIMARY KEY NOT NULL AUTO_INCREMENT,
	postMotif TINYTEXT NOT NULL,
	postMsg LONGTEXT NOT NULL,
	userId int(11) NOT NULL,
	FOREIGN KEY (userId) REFERENCES users(userId)
);

CREATE TABLE IF NOT EXISTS cart (
	bookId int(11) NOT NULL,
	userId int(11) NOT NULL,
	cartDate DATETIME NOT NULL,
	cartQte int(2) NOT NULL,
	FOREIGN KEY (bookId) REFERENCES books(bookId),
	FOREIGN KEY (userId) REFERENCES users(userId),
	PRIMARY KEY (userId,bookId,cartDate)
);