<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
    public function __construct(private readonly UserPasswordHasherInterface $userPasswordHasher) {}

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        for ($i = 0; $i < 4; $i++) {
            $user = new User();
            $user
                ->setEmail($faker->email())
                ->setFirstName($faker->firstName())
                ->setLastName($faker->lastName())
                ->setRoles(['ROLE_USER'])
                ->setPassword($this->userPasswordHasher->hashPassword(
                    $user,
                    'password'
                ))
            ;

            $this->addReference('user_' . $i, $user);

            $manager->persist($user);
        }

        $user = new User();
        $user
            ->setEmail('user@mail.com')
            ->setFirstName($faker->firstName())
            ->setLastName($faker->lastName())
            ->setRoles(['ROLE_USER'])
            ->setPassword($this->userPasswordHasher->hashPassword($user, 'password'))
        ;
        $this->addReference('user_4', $user);
        $manager->persist($user);

        $admin = new User();
        $admin
            ->setEmail('admin@mail.com')
            ->setFirstName($faker->firstName())
            ->setLastName($faker->lastName())
            ->setRoles(['ROLE_ADMIN'])
            ->setPassword($this->userPasswordHasher->hashPassword($admin, 'adminpassword'))
        ;
        $this->addReference('admin', $admin);
        $manager->persist($admin);

        $manager->flush();
    }
}
