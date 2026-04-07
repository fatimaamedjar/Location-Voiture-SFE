-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : lun. 26 mai 2025 à 09:31
-- Version du serveur : 8.0.31
-- Version de PHP : 8.0.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `location_de_voiture`
--

-- --------------------------------------------------------

--
-- Structure de la table `client`
--

DROP TABLE IF EXISTS `client`;
CREATE TABLE IF NOT EXISTS `client` (
  `id_client` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(50) DEFAULT NULL,
  `prenom` varchar(50) DEFAULT NULL,
  `adresse` varchar(100) DEFAULT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `motDePasse` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_client`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `client`
--

INSERT INTO `client` (`id_client`, `nom`, `prenom`, `adresse`, `telephone`, `email`, `motDePasse`) VALUES
(1, 'jdfb', 'ncsdb', 'Jebha', '0898089787', 'hgdjsh@gmail.com', '$2y$10$kL6Eb.aAv7dYHSp1ztqPte.TO9x9yPrGKuXYLnj0CWTfGsWVW84XG');

-- --------------------------------------------------------

--
-- Structure de la table `locataire`
--

DROP TABLE IF EXISTS `locataire`;
CREATE TABLE IF NOT EXISTS `locataire` (
  `idLocataire` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(20) DEFAULT NULL,
  `prenom` varchar(20) DEFAULT NULL,
  `tel` varchar(20) DEFAULT NULL,
  `email` varchar(40) DEFAULT NULL,
  `motPasse` varchar(255) DEFAULT NULL,
  `adresse` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`idLocataire`)
) ENGINE=MyISAM AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `locataire`
--

INSERT INTO `locataire` (`idLocataire`, `nom`, `prenom`, `tel`, `email`, `motPasse`, `adresse`) VALUES
(1, 'El Amrani', 'Youssef', '0661122334', 'youssef.elamrani@gmail.com', 'pass1234', 'Rue Omar Khayyam, Casablanca'),
(2, 'Benali', 'Fatima', '0678456321', 'fatima.benali@yahoo.com', 'fatima2023', 'Avenue Hassan II, Rabat'),
(3, 'Mouhssine', 'Hamza', '0654982310', 'hamza.mouhssine@outlook.com', 'azerty456', 'Quartier Administratif, Marrakech'),
(4, 'Alaoui', 'Sara', '0612345678', 'sara.alaoui@gmail.com', 'saraPass1', 'Rue de Fès, Agadir'),
(5, 'Bennis', 'Amine', '0698765432', 'amine.bennis@hotmail.com', 'passAmine', 'Rue El Mansour, Tanger'),
(6, 'Tazi', 'Nadia', '0670011223', 'nadia.tazi@gmail.com', 'nadia2024', 'Hay Riad, Rabat'),
(7, 'Fadili', 'Karim', '0667891234', 'karim.fadili@gmail.com', 'kpass789', 'Avenue Mohammed V, Casablanca'),
(8, 'Skalli', 'Imane', '0654321897', 'imane.skalli@yahoo.fr', 'imaneskalli', 'Avenue des FAR, Fès'),
(9, 'Ziani', 'Omar', '0645678901', 'omar.ziani@gmail.com', 'ziani2024', 'Rue Moulay Ismail, Oujda'),
(10, 'Chakir', 'Leila', '0611223344', 'leila.chakir@hotmail.com', 'leila123', 'Résidence Atlas, Tétouan'),
(11, 'Kabbaj', 'Hicham', '0663344556', 'hicham.kabbaj@gmail.com', 'passHicham', 'Quartier Palmier, Casablanca'),
(12, 'Rami', 'Meriem', '0655443322', 'meriem.rami@gmail.com', 'meriempass', 'Avenue My Youssef, Kenitra'),
(13, 'Ait El Caid', 'Soufiane', '0677889900', 'soufiane.ait@gmail.com', 'soufiane2025', 'Rue Ibn Khaldoun, Marrakech'),
(14, 'Najdi', 'Salma', '0622334455', 'salma.najdi@yahoo.com', 'salmnajdi', 'Hay Salam, Meknès'),
(15, 'El Idrissi', 'Yassine', '0688997766', 'yassine.idrissi@gmail.com', 'idrissiPass', 'Bd Zerktouni, Casablanca'),
(16, 'El Fassi', 'Zineb', '0655887744', 'zineb.elfassi@gmail.com', 'zinebpass', 'Avenue Allal Fassi, Fès'),
(17, 'Boukili', 'Tarik', '0699332211', 'tarik.boukili@outlook.com', 'tarik2025', 'Hay Mohammadi, Casablanca'),
(18, 'Mahmoudi', 'Ilham', '0611778899', 'ilham.mahmoudi@gmail.com', 'ilhamPass', 'Avenue Annakhil, Rabat'),
(19, 'Ouhbi', 'Ayoub', '0622446688', 'ayoub.ouhbi@gmail.com', 'ayoubsecure', 'Lotissement Oued Fès, Fès'),
(20, 'Driouch', 'Manal', '0688223355', 'manal.driouch@gmail.com', 'manal123', 'Route d’Ourika, Marrakech'),
(21, 'Hajji', 'Reda', '0677554411', 'reda.hajji@gmail.com', 'reda2023', 'Bd Mohamed V, Agadir'),
(22, 'El Gharbi', 'Rania', '0644778899', 'rania.elgharbi@gmail.com', 'rania2024', 'Hay Hassani, Casablanca'),
(23, 'Bencheikh', 'Zakaria', '0613557799', 'zakaria.bencheikh@gmail.com', 'zakaPass', 'Rond-point Oulad Ziane, Casablanca'),
(24, 'Sabiri', 'Jihane', '0633998877', 'jihane.sabiri@gmail.com', 'jihane@pass', 'Quartier Laymoun, Rabat'),
(25, 'Mernissi', 'Khalid', '0666001122', 'khalid.mernissi@gmail.com', 'khalidpwd', 'Avenue Abdelkrim Khattabi, Marrakech'),
(26, 'DJ', '7MIDA', '04578303891', 'dj7mida@gmail.com', '$2y$10$KgtyIGwFt4LMVevvNTFMLOxuQekwWNXYj8LbgKbOmAXoPqlp1CGyG', 'Rabat');

-- --------------------------------------------------------

--
-- Structure de la table `location`
--

DROP TABLE IF EXISTS `location`;
CREATE TABLE IF NOT EXISTS `location` (
  `idLocation` int NOT NULL AUTO_INCREMENT,
  `idClient` int NOT NULL,
  `idVoiture` int NOT NULL,
  `dateLocation` date NOT NULL,
  `dateRetour` date DEFAULT NULL,
  `prix` decimal(10,2) DEFAULT NULL,
  `statut_location` varchar(20) DEFAULT 'confirmé',
  PRIMARY KEY (`idLocation`),
  KEY `idClient` (`idClient`),
  KEY `idVoiture` (`idVoiture`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `location`
--

INSERT INTO `location` (`idLocation`, `idClient`, `idVoiture`, `dateLocation`, `dateRetour`, `prix`, `statut_location`) VALUES
(1, 1, 2, '2025-05-16', '2025-05-21', '1250.00', 'terminé'),
(2, 1, 8, '2025-05-16', '2025-05-21', '2000.00', 'terminé'),
(3, 1, 3, '2025-05-21', NULL, NULL, 'confirmé'),
(4, 1, 5, '2025-05-21', NULL, NULL, 'confirmé'),
(5, 1, 5, '2025-05-21', NULL, NULL, 'confirmé');

-- --------------------------------------------------------

--
-- Structure de la table `voiture`
--

DROP TABLE IF EXISTS `voiture`;
CREATE TABLE IF NOT EXISTS `voiture` (
  `idVoiture` int NOT NULL AUTO_INCREMENT,
  `marque` varchar(30) DEFAULT NULL,
  `modele` varchar(30) DEFAULT NULL,
  `anneeModele` varchar(4) DEFAULT NULL,
  `categorie` varchar(30) DEFAULT NULL,
  `energie` varchar(30) DEFAULT NULL,
  `transmission` varchar(30) DEFAULT NULL,
  `nb_places` int DEFAULT NULL,
  `prix_jour` decimal(10,2) DEFAULT NULL,
  `kilometrage` int DEFAULT NULL,
  `imageVoiture` varchar(255) DEFAULT NULL,
  `idLocataire` int DEFAULT NULL,
  `dateAnnonce` date DEFAULT NULL,
  PRIMARY KEY (`idVoiture`),
  KEY `idLocataire` (`idLocataire`)
) ENGINE=MyISAM AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `voiture`
--

INSERT INTO `voiture` (`idVoiture`, `marque`, `modele`, `anneeModele`, `categorie`, `energie`, `transmission`, `nb_places`, `prix_jour`, `kilometrage`, `imageVoiture`, `idLocataire`, `dateAnnonce`) VALUES
(1, 'Toyota', 'Corolla', '2021', 'Berline', 'Essence', 'Automatique', 5, '300.00', 25000, 'https://media.ed.edmunds-media.com/toyota/corolla/2023/oem/2023_toyota_corolla_sedan_xse_fq_oem_1_1280.jpg', 1, '2025-01-05'),
(2, 'Peugeot', '208', '2022', 'Citadine', 'Diesel', 'Manuelle', 5, '250.00', 15000, 'https://th.bing.com/th/id/OIP.3hH5u9UUD3zlCmKtrCHitgHaE7?w=1280&h=853&rs=1&pid=ImgDetMain', 2, '2025-01-12'),
(3, 'Renault', 'Clio', '2023', 'Citadine', 'Essence', 'Automatique', 5, '270.00', 10000, 'https://www.gbnews.com/media-library/renault-clio-hybrid.jpg?id=49263568&width=1200&height=800&quality=90&coordinates=0%2C1%2C0%2C2', 3, '2025-01-19'),
(4, 'Volkswagen', 'Golf', '2021', 'Compacte', 'Diesel', 'Manuelle', 5, '320.00', 30000, 'https://s1.cdn.autoevolution.com/images/news/gallery/2021-volkswagen-golf-gti-configurator-launched-huge-photo-gallery-is-here_58.jpg', 4, '2025-01-25'),
(5, 'BMW', 'Serie 3', '2020', 'Berline', 'Essence', 'Automatique', 5, '500.00', 40000, 'https://th.bing.com/th/id/R.42a28bf33bd551f57d1c1db969a26e61?rik=5Zt8KpknNLV7Aw&pid=ImgRaw&r=0', 5, '2025-02-01'),
(6, 'Audi', 'A3', '2022', 'Compacte', 'Diesel', 'Automatique', 5, '480.00', 22000, 'https://th.bing.com/th/id/R.b318135f45daba8d45cc20a2e75af1f5?rik=l9D815IJu4%2f3aw&pid=ImgRaw&r=0', 6, '2025-02-07'),
(7, 'Mercedes', 'Classe A', '2023', 'Compacte', 'Essence', 'Automatique', 5, '520.00', 12000, 'https://autodd.b-cdn.net/wp-content/uploads/2019/06/mercedes-benz-a-classa_18.jpg', 7, '2025-02-14'),
(8, 'Hyundai', 'Tucson', '2021', 'SUV', 'Essence', 'Manuelle', 5, '400.00', 35000, 'https://th.bing.com/th/id/R.41403bc5b06a480715150ee4f0105413?rik=zWTeJILwZpaaFw&pid=ImgRaw&r=0', 8, '2025-02-21'),
(9, 'Kia', 'Sportage', '2020', 'SUV', 'Diesel', 'Manuelle', 5, '390.00', 45000, 'https://cdn.motor1.com/images/mgl/133GM/s1/2022-kia-sportage.jpg', 9, '2025-02-28'),
(10, 'Dacia', 'Duster', '2022', 'SUV', 'Essence', 'Manuelle', 5, '310.00', 20000, 'https://th.bing.com/th/id/R.06795f72eb0f08954f545a07cc5d5c3c?rik=b%2fv7d%2f6J44whjw&pid=ImgRaw&r=0', 10, '2025-03-05'),
(11, 'Ford', 'Focus', '2021', 'Compacte', 'Diesel', 'Automatique', 5, '330.00', 27000, 'https://th.bing.com/th/id/R.821d982106270899c37e32fe7bacf849?rik=lU3hX5V2MMTPoA&pid=ImgRaw&r=0', 11, '2025-03-11'),
(12, 'Nissan', 'Qashqai', '2020', 'SUV', 'Essence', 'Manuelle', 5, '370.00', 42000, 'https://car-images.bauersecure.com/pagefiles/72594/1752x1168/qashqai_z01.jpg?mode=max&quality=90&scale=down', 12, '2025-03-17'),
(13, 'Skoda', 'Octavia', '2021', 'Berline', 'Diesel', 'Automatique', 5, '340.00', 31000, 'https://th.bing.com/th/id/R.b4b90d0269515c185eb1a6741a6870c9?rik=VpoI7x84N45kDQ&pid=ImgRaw&r=0', 13, '2025-03-23'),
(14, 'Seat', 'Leon', '2022', 'Compacte', 'Essence', 'Automatique', 5, '350.00', 18000, 'https://wallpapercave.com/wp/wp11206183.jpg', 14, '2025-03-30'),
(15, 'Honda', 'Civic', '2020', 'Compacte', 'Essence', 'Manuelle', 5, '360.00', 47000, 'https://images.cars.com/cldstatic/wp-content/uploads/honda-civic-2020-01-angle--exterior--front--grey.jpg', 15, '2025-04-06'),
(16, 'Chevrolet', 'Spark', '2021', 'Citadine', 'Essence', 'Manuelle', 5, '220.00', 29000, 'https://images.hgmsites.net/hug/2021-chevrolet-spark-4-door-hb-cvt-1lt-angular-front-exterior-view_100753752_h.jpg', 16, '2025-04-13'),
(17, 'Fiat', '500', '2022', 'Citadine', 'Essence', 'Automatique', 4, '240.00', 12000, 'https://rpmweb.ca/medias/Fiat20500202017-1.jpg', 17, '2025-04-20'),
(18, 'Mazda', 'CX-5', '2023', 'SUV', 'Essence', 'Automatique', 5, '410.00', 9000, 'https://th.bing.com/th/id/R.db85daf9a08f811d1c05ef1c8bd0ffb0?rik=HxrFZqCkIghLSQ&pid=ImgRaw&r=0', 18, '2025-04-27'),
(19, 'Jeep', 'Renegade', '2020', 'SUV', 'Diesel', 'Manuelle', 5, '380.00', 43000, 'https://th.bing.com/th/id/R.1addde55f6d7e2f1cecb39c95b80acd5?rik=HzRZfdlVyKRkJw&pid=ImgRaw&r=0', 19, '2025-05-03'),
(20, 'Volvo', 'XC40', '2022', 'SUV', 'Essence', 'Automatique', 5, '550.00', 25000, 'https://assets-eu-01.kc-usercontent.com/bb5aba31-d98c-0160-8548-418b3723c58e/f5fa8371-98d2-49cf-a8e1-55b0cdbaffde/Volvo%20XC40%20(8).jpg', 20, '2025-05-08'),
(21, 'Citroen', 'C3', '2021', 'Citadine', 'Essence', 'Manuelle', 5, '260.00', 27000, 'https://th.bing.com/th/id/R.f9a883693410956f035abd9d86876b51?rik=IoE4acOIx3uW4A&pid=ImgRaw&r=0', 21, '2025-05-10'),
(22, 'Opel', 'Corsa', '2023', 'Citadine', 'Diesel', 'Automatique', 5, '265.00', 15000, 'https://th.bing.com/th/id/R.686faf533c66929dbe8710607fe9659d?rik=7VKv7qrEg3Y4Eg&pid=ImgRaw&r=0', 22, '2025-05-11'),
(23, 'Tesla', 'Model 3', '2022', 'Berline', 'Électrique', 'Automatique', 5, '700.00', 8000, 'https://images.carexpert.com.au/resize/3000/-/app/uploads/2024/02/Tesla-Model-3-RWD-Highland_HERO-16x9-1.jpg', 23, '2025-05-12'),
(24, 'Alfa Romeo', 'Giulia', '2021', 'Berline', 'Essence', 'Automatique', 5, '600.00', 33000, 'https://www.motortrend.com/uploads/2022/11/2024-Alfa-Romeo-Giulia-10.jpeg', 24, '2025-05-13'),
(25, 'Mini', 'Cooper', '2020', 'Citadine', 'Essence', 'Manuelle', 4, '350.00', 37000, 'https://www.motortrend.com/uploads/2022/11/2023-Mini-Cooper-SE-11.jpg', 25, '2025-05-14'),
(26, 'Audi', 'Q5', '2019', 'SUV', 'Diesel', 'Automatique', 5, '430.00', 90000, './imgs/voitures/66b1facbf279f2a56a38a8f13b50d096.jpg', 26, '2025-05-21');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
