<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    #[Route('/home', name: 'app_home_alias')]
    public function index(): Response
    {
        return $this->render('home/index.html.twig');
    }

    #[Route('/showroom/{brand}', name: 'app_catalog')]
    public function catalog(string $brand): Response
    {
        // J'utilise le service 'wsrv.nl' pour forcer l'affichage des images Wikipédia
        $proxy = "https://wsrv.nl/?url=";

        $allCars = [
            'porsche' => [
                ['model' => '911 GT3 RS', 'price' => 253000, 'img' => $proxy . 'upload.wikimedia.org/wikipedia/commons/c/c2/Porsche_991_GT3_RS_%282015-03-03%29.jpg'],
                ['model' => 'Taycan Turbo S', 'price' => 195000, 'img' => $proxy . 'upload.wikimedia.org/wikipedia/commons/5/52/Porsche_Taycan_Turbo_S_IMG_3660.jpg'],
                ['model' => 'Panamera GTS', 'price' => 145000, 'img' => $proxy . 'upload.wikimedia.org/wikipedia/commons/f/f5/2018_Porsche_Panamera_4_E-Hybrid_Sports_Turismo_2.9_Front.jpg'],
            ],
            'ferrari' => [
                ['model' => 'SF90 Stradale', 'price' => 450000, 'img' => $proxy . 'upload.wikimedia.org/wikipedia/commons/e/e0/Ferrari_SF90_Stradale_front_20200302.jpg'],
                ['model' => 'F8 Tributo', 'price' => 236000, 'img' => $proxy . 'upload.wikimedia.org/wikipedia/commons/1/1d/Ferrari_F8_Tributo_Genf_2019_1Y7A5665.jpg'],
                ['model' => '812 Superfast', 'price' => 340000, 'img' => $proxy . 'upload.wikimedia.org/wikipedia/commons/5/51/Ferrari_812_Superfast_Genf_2017_1.jpg'],
            ],
            'lamborghini' => [
                ['model' => 'Revuelto', 'price' => 500000, 'img' => $proxy . 'upload.wikimedia.org/wikipedia/commons/5/56/Lamborghini_Revuelto_1.jpg'],
                ['model' => 'Urus', 'price' => 260000, 'img' => $proxy . 'upload.wikimedia.org/wikipedia/commons/1/11/Lamborghini_Urus_IMG_3681.jpg'],
                ['model' => 'Huracan EVO', 'price' => 200000, 'img' => $proxy . 'upload.wikimedia.org/wikipedia/commons/e/e2/Lamborghini_Huracan_Evo_IMG_1524.jpg'],
            ],
            'mercedes' => [
                ['model' => 'AMG GT', 'price' => 350000, 'img' => $proxy . 'upload.wikimedia.org/wikipedia/commons/3/30/Mercedes-AMG_GT_Black_Series_IMG_4021.jpg'],
                ['model' => 'G63 AMG', 'price' => 190000, 'img' => $proxy . 'upload.wikimedia.org/wikipedia/commons/2/25/Mercedes-AMG_G_63_W_463_IAA_2017_1.jpg'],
            ],
            'audi' => [
                ['model' => 'RS6 Avant', 'price' => 140000, 'img' => $proxy . 'upload.wikimedia.org/wikipedia/commons/3/3a/Audi_RS6_C8_IMG_3850.jpg'],
                ['model' => 'R8 V10', 'price' => 210000, 'img' => $proxy . 'upload.wikimedia.org/wikipedia/commons/6/69/Audi_R8_4S_Facelift_Performance_Spyder_IMG_2309.jpg'],
            ],
            'bmw' => [
                ['model' => 'M4 Comp', 'price' => 110000, 'img' => $proxy . 'upload.wikimedia.org/wikipedia/commons/e/ee/BMW_M4_Competition_G82_IAA_2021_1X7A0063.jpg'],
                ['model' => 'M8 Gran Coupe', 'price' => 160000, 'img' => $proxy . 'upload.wikimedia.org/wikipedia/commons/d/d9/BMW_M8_Gran_Coupe_at_IAA_2019_IMG_0859.jpg'],
            ],
            'bugatti' => [
                ['model' => 'Chiron', 'price' => 3200000, 'img' => $proxy . 'upload.wikimedia.org/wikipedia/commons/c/c2/Bugatti_Chiron_Super_Sport_300%2B_IMG_3892.jpg'],
                ['model' => 'Divo', 'price' => 5000000, 'img' => $proxy . 'upload.wikimedia.org/wikipedia/commons/8/8c/Bugatti_Divo%2C_GIMS_2019%2C_Le_Grand-Saconnex_%28GIMS0029%29.jpg'],
            ],
            'astonmartin' => [
                ['model' => 'Vantage F1', 'price' => 170000, 'img' => $proxy . 'upload.wikimedia.org/wikipedia/commons/1/1a/Aston_Martin_Vantage_F1_Edition_Goodwood_Festival_of_Speed_2021_%281%29.jpg'],
                ['model' => 'DBS', 'price' => 300000, 'img' => $proxy . 'upload.wikimedia.org/wikipedia/commons/1/19/Aston_Martin_DBS_Superleggera_IMG_3665.jpg'],
            ],
            'maserati' => [
                ['model' => 'MC20', 'price' => 220000, 'img' => $proxy . 'upload.wikimedia.org/wikipedia/commons/b/b3/Maserati_MC20_2021_1X7A6261.jpg'],
                ['model' => 'GranTurismo', 'price' => 180000, 'img' => $proxy . 'upload.wikimedia.org/wikipedia/commons/9/97/Maserati_GranTurismo_Folgore_IMG_6888.jpg'],
            ],
            'koenigsegg' => [
                ['model' => 'Jesko', 'price' => 3000000, 'img' => $proxy . 'upload.wikimedia.org/wikipedia/commons/0/06/Koenigsegg_Jesko_Absolut_Genf_2019_1Y7A5638.jpg'],
                ['model' => 'Gemera', 'price' => 1700000, 'img' => $proxy . 'upload.wikimedia.org/wikipedia/commons/8/87/Koenigsegg_Gemera_at_Geneva_International_Motor_Show_2020_Qatar_02.jpg'],
            ]
        ];

        $brandKey = strtolower($brand);
        $cars = $allCars[$brandKey] ?? [];

        return $this->render('home/catalog.html.twig', [
            'brand' => ucfirst($brand),
            'cars' => $cars
        ]);
    }
}