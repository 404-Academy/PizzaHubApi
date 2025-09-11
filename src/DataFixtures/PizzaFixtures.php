<?php

namespace App\DataFixtures;

use App\Entity\Pizza;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class PizzaFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $pizzas = [
            ['name' => 'Margherita', 'price' => 9.5],
            ['name' => '4 Fromages', 'price' => 11.0],
            ['name' => 'Reine', 'price' => 10.0],
            ['name' => 'Calzone', 'price' => 12.5],
            ['name' => 'Végétarienne', 'price' => 9.0],
        ];

        foreach ($pizzas as $data) {
            $pizza = new Pizza();
            $pizza
                ->setName($data['name'])
                ->setDescription($data['name'] . ' délicieuse')
                ->setPrice($data['price'])
                ->setIsAvailable(true)
            ;
            $manager->persist($pizza);
        }

        $manager->flush();
    }
}
