<?php

namespace App\DataFixtures;

use App\Entity\Car;
use App\Entity\Image;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $cars = [
            [
                'file' => 'vw-golf', 'brand' => 'Volkswagen', 'model' => 'Golf 8', 'year' => 2021,
                'km' => 48500, 'price' => 18900, 'owners' => 1, 'engine' => 1498, 'power' => 130,
                'fuel' => 'Essence', 'transmission' => 'Manuelle',
                'description' => "Golf 8 en excellent état, première main et entretien complet en concession. Intérieur très soigné, aucun défaut de carrosserie. Idéale pour la ville comme pour les longs trajets.",
                'options' => "GPS, Apple CarPlay, régulateur adaptatif, caméra de recul, phares LED",
            ],
            [
                'file' => 'peugeot-208', 'brand' => 'Peugeot', 'model' => '208', 'year' => 2020,
                'km' => 62000, 'price' => 13500, 'owners' => 2, 'engine' => 1199, 'power' => 100,
                'fuel' => 'Essence', 'transmission' => 'Manuelle',
                'description' => "Citadine moderne et économique, carnet d'entretien à jour. Très bien équipée, avec un tableau de bord numérique. Contrôle technique vierge.",
                'options' => "i-Cockpit 3D, climatisation automatique, aide au stationnement, jantes alu 16\"",
            ],
            [
                'file' => 'renault-clio', 'brand' => 'Renault', 'model' => 'Clio V', 'year' => 2022,
                'km' => 31200, 'price' => 15900, 'owners' => 1, 'engine' => 999, 'power' => 90,
                'fuel' => 'Essence', 'transmission' => 'Manuelle',
                'description' => "Clio V quasi neuve, très faible kilométrage. Parfaite pour un premier achat ou comme seconde voiture. Garantie constructeur encore valable.",
                'options' => "Écran tactile 9,3\", Bluetooth, radar de recul, feux LED",
            ],
            [
                'file' => 'bmw-serie3', 'brand' => 'BMW', 'model' => 'Série 3', 'year' => 2019,
                'km' => 89400, 'price' => 24900, 'owners' => 2, 'engine' => 1995, 'power' => 190,
                'fuel' => 'Diesel', 'transmission' => 'Automatique',
                'description' => "Berline sportive et confortable, boîte automatique et motorisation diesel économique. Entretien régulier chez BMW, historique complet disponible.",
                'options' => "Sièges chauffants, GPS Professional, toit ouvrant, phares LED adaptatifs",
            ],
            [
                'file' => 'audi-a3', 'brand' => 'Audi', 'model' => 'A3 Sportback', 'year' => 2021,
                'km' => 41000, 'price' => 25500, 'owners' => 1, 'engine' => 1498, 'power' => 150,
                'fuel' => 'Essence', 'transmission' => 'Automatique',
                'description' => "A3 Sportback première main, finition haut de gamme et conduite agréable. Entretien suivi, aucune réparation à prévoir.",
                'options' => "Virtual Cockpit, sièges sport, caméra de recul, démarrage sans clé",
            ],
            [
                'file' => 'toyota-yaris', 'brand' => 'Toyota', 'model' => 'Yaris Hybride', 'year' => 2022,
                'km' => 22800, 'price' => 17900, 'owners' => 1, 'engine' => 1490, 'power' => 116,
                'fuel' => 'Hybride', 'transmission' => 'Automatique',
                'description' => "Yaris hybride très sobre, idéale pour la ville. Faible kilométrage et garantie Toyota encore en cours. Fiabilité reconnue.",
                'options' => "Aide au maintien de voie, écran tactile, caméra de recul, climatisation",
            ],
            [
                'file' => 'ford-fiesta', 'brand' => 'Ford', 'model' => 'Fiesta', 'year' => 2018,
                'km' => 74000, 'price' => 9800, 'owners' => 2, 'engine' => 998, 'power' => 100,
                'fuel' => 'Essence', 'transmission' => 'Manuelle',
                'description' => "Fiesta agile et économique, parfaite pour débuter. Entretien régulier, petits défauts esthétiques normaux pour l'âge. Prête à rouler.",
                'options' => "Bluetooth, régulateur de vitesse, vitres électriques, jantes alu",
            ],
            [
                'file' => 'mercedes-classe-a', 'brand' => 'Mercedes', 'model' => 'Classe A', 'year' => 2020,
                'km' => 55600, 'price' => 26900, 'owners' => 1, 'engine' => 1332, 'power' => 163,
                'fuel' => 'Essence', 'transmission' => 'Automatique',
                'description' => "Classe A au confort et à la finition premium, boîte automatique 7 vitesses. Première main, historique d'entretien complet.",
                'options' => "Écran MBUX, éclairage d'ambiance, sièges chauffants, caméra de recul",
            ],
            [
                'file' => 'dacia-duster', 'brand' => 'Dacia', 'model' => 'Duster', 'year' => 2021,
                'km' => 38900, 'price' => 16400, 'owners' => 1, 'engine' => 999, 'power' => 100,
                'fuel' => 'GPL', 'transmission' => 'Manuelle',
                'description' => "Duster bi-carburation essence et GPL, très économique à l'usage. SUV robuste et spacieux, parfait pour la famille.",
                'options' => "Climatisation, écran multimédia, barres de toit, radar de recul",
            ],
            [
                'file' => 'citroen-c3', 'brand' => 'Citroën', 'model' => 'C3', 'year' => 2019,
                'km' => 68000, 'price' => 10900, 'owners' => 2, 'engine' => 1199, 'power' => 83,
                'fuel' => 'Essence', 'transmission' => 'Manuelle',
                'description' => "C3 confortable et personnalisée, idéale en ville. Entretien à jour, pneus récents. Très bon rapport qualité prix.",
                'options' => "Écran tactile, Bluetooth, vitres arrière électriques, capteurs de stationnement",
            ],
            [
                'file' => 'skoda-octavia', 'brand' => 'Škoda', 'model' => 'Octavia', 'year' => 2020,
                'km' => 97500, 'price' => 17800, 'owners' => 2, 'engine' => 1968, 'power' => 150,
                'fuel' => 'Diesel', 'transmission' => 'Automatique',
                'description' => "Octavia très spacieuse, parfaite pour les grands trajets. Diesel économique, boîte automatique DSG et entretien régulier.",
                'options' => "Grand coffre, GPS, régulateur adaptatif, sièges chauffants, attelage",
            ],
            [
                'file' => 'mini-cooper', 'brand' => 'Mini', 'model' => 'Cooper', 'year' => 2019,
                'km' => 52000, 'price' => 17400, 'owners' => 1, 'engine' => 1499, 'power' => 136,
                'fuel' => 'Essence', 'transmission' => 'Automatique',
                'description' => "Mini Cooper au caractère affirmé, très agréable à conduire. Première main, entretien suivi, état général remarquable.",
                'options' => "Toit noir, GPS, sièges sport, climatisation automatique, jantes alu 17\"",
            ],
        ];

        
        $imagesDir = dirname(__DIR__, 2).'/public/images/cars/';
        $captions = [2 => 'Vue intérieure', 3 => 'Vue arrière'];

        foreach ($cars as $data) {
            $cover = '/images/cars/'.$data['file'].'.jpg';

            $car = new Car();
            $car->setBrand($data['brand'])
                ->setModel($data['model'])
                ->setCoverImage($cover)
                ->setKm($data['km'])
                ->setPrice($data['price'])
                ->setOwners($data['owners'])
                ->setEngineSize($data['engine'])
                ->setPower($data['power'])
                ->setFuel($data['fuel'])
                ->setYear($data['year'])
                ->setTransmission($data['transmission'])
                ->setDescription($data['description'])
                ->setOptions($data['options']);

            $manager->persist($car);

            
            $gallery = [[$cover, 'Vue avant']];
            foreach ($captions as $number => $caption) {
                if (file_exists($imagesDir.$data['file'].'-'.$number.'.jpg')) {
                    $gallery[] = ['/images/cars/'.$data['file'].'-'.$number.'.jpg', $caption];
                }
            }

            foreach ($gallery as [$url, $caption]) {
                $image = new Image();
                $image->setUrl($url)
                    ->setCaption($caption)
                    ->setCar($car);
                $manager->persist($image);
            }
        }

        $manager->flush();
    }
}