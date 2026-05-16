<?php

/**
 * Vérifie qu'un champ n'est pas vide après nettoyage.
 * 
 * @param string $valeur La valeur à vérifier
 * @return bool true si le champ est valide, false sinon
 */
function champ_requis(string $valeur): bool
{
    return !empty(trim($valeur));
}

/**
 * Nettoie une valeur pour l'afficher sans risque dans du HTML.
 * 
 * @param string $valeur La valeur brute
 * @return string La valeur nettoyée
 */
function nettoyer(string $valeur): string
{
    return htmlspecialchars(trim($valeur));
}

/**
 * Vérifie si une chaîne est un nombre entier valide
 * 
 * @param string $valeur La valeur à vérifier
 * @return bool
 */
function est_numerique(string $valeur): bool
{
    return is_numeric($valeur) && $valeur > 0;
}

/**
 * Tableau des projets
 * @return array
 */
function get_projets(): array
{
    return [
        [
            'titre' => 'Projet Merise - Règles de gestions',
            'description' => 'C\'est un schéma qui permet de représenter les données d\'un système d\'information ainsi que les relations entre elles, sans se préoccuper encore de la programmation ou du type de base de données utilisé. C\'est un peu comme le schéma d\'une maison avant la construction : on prépare la structure avant de créer réellement la base de données.',
            'technologies' => ['Merise', 'MCD', 'MLD', 'UML'],
            'images' => ['image2.png']
        ],
        [
            'titre' => 'Poubelle intelligente - Arduino',
            'description' => 'Conception d\'une poubelle intelligente à base d\'Arduino. Ce système permet l\'ouverture automatique du couvercle grâce à un capteur de détection de présence, évitant ainsi le contact manuel et améliorant l\'hygiène. Le dispositif utilise différents composants électroniques tels qu\'un capteur ultrason, un servomoteur et une carte Arduino pour assurer le fonctionnement automatique du système.',
            'technologies' => ['Arduino', 'C++', 'IoT', 'Capteurs'],
            'images' => ['image5poubelle.jpg']
        ],
        [
            'titre' => 'Simulation d\'attaques SQL Injection et XSS',
            'description' => 'Ce projet consiste à étudier et mettre en pratique les attaques SQL Injection et XSS sur une application web vulnérable afin de comprendre leur fonctionnement et les solutions de sécurisation. L\'objectif est de comprendre le fonctionnement de ces attaques, leurs impacts sur la sécurité des systèmes ainsi que les différentes méthodes de protection.',
            'technologies' => ['PHP', 'MySQL', 'JavaScript', 'Sécurité Web', 'XSS', 'SQL Injection'],
            'images' => ['image4Sql.png', 'image6Sql.png', 'image7Sql.png']
        ],
        [
            'titre' => 'Système d\'irrigation intelligente',
            'description' => 'Irrigation, en tant que l\'un des projets de gestion nécessaires dans la production agricole, est un aspect clé de la gestion de la production agricole. Avec le développement continu de la technologie, les méthodes d\'irrigation sont également passées des méthodes traditionnelles à des modes d\'irrigation économes en eau. Le système permet un contrôle via appareils mobiles Android/iOS.',
            'technologies' => ['IoT', 'Arduino', 'Mobile', 'Android', 'iOS'],
            'images' => ['image8.jpg']
        ]
    ];
}
