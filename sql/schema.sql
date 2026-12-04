-- Base de données du jeu The Shadow Museum
-- Utilisation : mysql -u root < sql/schema.sql
CREATE DATABASE IF NOT EXISTS theshadowmuseum CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE theshadowmuseum;

CREATE TABLE IF NOT EXISTS players (
    id     INT(8) AUTO_INCREMENT PRIMARY KEY,
    pseudo VARCHAR(20) NOT NULL,
    points INT(10) NOT NULL
) DEFAULT CHARSET=utf8mb4;

DROP TABLE IF EXISTS salle;
CREATE TABLE salle (
    id            INT PRIMARY KEY,        -- 1..30 : ids des salles d'histoire (voir functions/grille.php)
    libelle       VARCHAR(100) NOT NULL,
    texteHistoire TEXT NOT NULL,
    question      VARCHAR(255) NOT NULL,
    reponse       TINYINT(1) NOT NULL     -- 1 = Vrai, 0 = Faux
) DEFAULT CHARSET=utf8mb4;

INSERT INTO salle (id, libelle, texteHistoire, question, reponse) VALUES
(1, 'Premier pas sur la Lune', 'En juillet 1969, Neil Armstrong est devenu le premier humain à marcher sur la Lune lors de la mission Apollo 11.', 'Armstrong a été le premier homme sur la Lune en 1969 ?', 1),
(2, 'Everest', 'Le 29 mai 1953, Edmund Hillary et Tenzing Norgay atteignent le sommet de l''Everest.', 'L''Everest a été gravi pour la première fois en 1953 ?', 1),
(3, 'Tour du monde à la voile', 'Joshua Slocum accomplit en 1898 le premier tour du monde en solitaire à la voile.', 'Le premier tour du monde en solitaire a eu lieu en 1950 ?', 0),
(4, 'Traversée de l''Atlantique', 'En 1927, Charles Lindbergh relie New York à Paris en solo et sans escale.', 'Lindbergh a traversé l''Atlantique en solo sans escale en 1927 ?', 1),
(5, 'Pôle Sud', 'Roald Amundsen et son équipe atteignent le pôle Sud le 14 décembre 1911.', 'Amundsen a atteint le pôle Sud en 1911 ?', 1),
(6, 'Premier vol motorisé', 'Les frères Wright réalisent en 1903 le premier vol motorisé contrôlé à Kitty Hawk.', 'Les frères Wright ont volé pour la première fois en 1903 ?', 1),
(7, 'Premier homme dans l''espace', 'Youri Gagarine effectue le 12 avril 1961 le premier vol spatial habité.', 'Le premier homme dans l''espace était américain ?', 0),
(8, 'Première femme dans l''espace', 'Valentina Terechkova devient en 1963 la première femme dans l''espace.', 'Valentina Terechkova a été la première femme dans l''espace ?', 1),
(9, 'Pénicilline', 'Alexander Fleming découvre la pénicilline en 1928, ouvrant l''ère des antibiotiques.', 'La pénicilline a été découverte par Louis Pasteur ?', 0),
(10, 'Vaccin contre la variole', 'Edward Jenner met au point en 1796 le premier vaccin, contre la variole.', 'Le premier vaccin visait la variole ?', 1),
(11, 'Éradication de la variole', 'L''OMS déclare la variole éradiquée en 1980.', 'La variole a été déclarée éradiquée en 1980 ?', 1),
(12, 'Radioactivité', 'Marie Curie est la première personne à recevoir deux prix Nobel, en physique puis en chimie.', 'Marie Curie a reçu un seul prix Nobel ?', 0),
(13, 'Structure de l''ADN', 'En 1953, Watson et Crick, s''appuyant sur les travaux de Rosalind Franklin, proposent la structure en double hélice de l''ADN.', 'L''ADN a une structure en double hélice ?', 1),
(14, 'Génome humain', 'Le séquençage du génome humain est achevé en 2003.', 'Le génome humain a été séquencé en 2003 ?', 1),
(15, 'Imprimerie', 'Vers 1450, Johannes Gutenberg met au point l''imprimerie à caractères mobiles en Europe.', 'Gutenberg a inventé l''imprimerie à caractères mobiles en Europe ?', 1),
(16, 'Électricité', 'Alessandro Volta invente la pile électrique en 1800.', 'La pile électrique a été inventée par Volta ?', 1),
(17, 'Ampoule', 'Thomas Edison perfectionne l''ampoule à incandescence commerciale en 1879.', 'Edison a perfectionné l''ampoule électrique ?', 1),
(18, 'Téléphone', 'Alexander Graham Bell obtient en 1876 le brevet du téléphone.', 'Le téléphone a été breveté en 1776 ?', 0),
(19, 'Internet', 'Tim Berners-Lee invente le World Wide Web au CERN en 1989.', 'Le Web a été inventé au CERN ?', 1),
(20, 'Relativité', 'Albert Einstein publie la théorie de la relativité générale en 1915.', 'Einstein a publié la relativité générale en 1915 ?', 1),
(21, 'Boson de Higgs', 'Le CERN annonce en 2012 la découverte du boson de Higgs.', 'Le boson de Higgs a été observé en 2012 ?', 1),
(22, 'Ondes gravitationnelles', 'LIGO détecte directement des ondes gravitationnelles en 2015.', 'Des ondes gravitationnelles ont été détectées en 2015 ?', 1),
(23, 'Première image d''un trou noir', 'En 2019, l''Event Horizon Telescope publie la première image d''un trou noir.', 'La première image d''un trou noir date de 2019 ?', 1),
(24, 'Fosse des Mariannes', 'En 1960, Jacques Piccard et Don Walsh descendent au fond de la fosse des Mariannes à bord du bathyscaphe Trieste.', 'La fosse des Mariannes a été atteinte par l''homme en 1960 ?', 1),
(25, 'Cousteau', 'Jacques-Yves Cousteau co-invente le scaphandre autonome Aqua-Lung en 1943.', 'Cousteau a co-inventé le scaphandre autonome ?', 1),
(26, 'Tour du monde de Magellan', 'L''expédition de Magellan réalise le premier tour du monde entre 1519 et 1522, mais Magellan meurt en route.', 'Magellan a terminé lui-même le tour du monde ?', 0),
(27, 'Mur de Berlin', 'Le mur de Berlin tombe le 9 novembre 1989.', 'Le mur de Berlin est tombé en 1989 ?', 1),
(28, 'Jeux olympiques modernes', 'Pierre de Coubertin relance les Jeux olympiques ; les premiers Jeux modernes ont lieu à Athènes en 1896.', 'Les premiers JO modernes ont eu lieu à Athènes ?', 1),
(29, 'Marathon', 'Selon la légende, Phidippidès aurait couru de Marathon à Athènes pour annoncer la victoire grecque.', 'Le marathon vient d''une légende grecque ?', 1),
(30, 'Perseverance sur Mars', 'Le rover Perseverance se pose sur Mars en février 2021 pour chercher des traces de vie ancienne.', 'Perseverance s''est posé sur Mars en 2021 ?', 1);
