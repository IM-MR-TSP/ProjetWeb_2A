<?php

namespace App\DataFixtures;

use App\Entity\Biblioteque;
use App\Entity\JeuVideo;
use App\Entity\Member;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{   
    private UserPasswordHasherInterface $hasher;
    
    public function __construct(UserPasswordHasherInterface $hasher)
    {
        $this->hasher = $hasher;
    }
    /**
     * Generates initialization data for members :
     *  [email, plain text password]
     * @return \\Generator
     */
    private function membersGenerator()
    {
        yield ['olivier@localhost','123456'];
        yield ['slash@localhost','123456'];
    }
    public function load(ObjectManager $manager): void
    {
        $bibliotheque1 = new Biblioteque();
        $bibliotheque1->setNom('Ma Bibliothèque Retro');
        $bibliotheque1->setDescription('Une collection de jeux vidéo classiques.');
        
        $manager->persist($bibliotheque1);
        
        $jeu1 = new JeuVideo();
        $jeu1->setNom('Super Mario Bros')
        ->setDescription('Jeu de plateforme classique')
        ->setCategorie('Plateforme')
        ->setPlatforme('NES')
        ->setAnneeSortie(1985)
        ->setBiblioteque($bibliotheque1);
        
        $manager->persist($jeu1);
        
        $jeu2 = new JeuVideo();
        $jeu2->setNom('The Legend of Zelda')
        ->setDescription('Jeu d’aventure')
        ->setCategorie('Aventure')
        ->setPlatforme('NES')
        ->setAnneeSortie(1986)
        ->setBiblioteque($bibliotheque1);
        
        $manager->persist($jeu2);
        
        $jeu3 = new JeuVideo();
        $jeu3->setNom('Tetris')
        ->setDescription('Puzzle légendaire')
        ->setCategorie('Puzzle')
        ->setPlatforme('Game Boy')
        ->setAnneeSortie(1989)
        ->setBiblioteque($bibliotheque1);
        
        $manager->persist($jeu3);
        
        $bibliotheque2 = new Biblioteque();
        $bibliotheque2->setNom('Ma Bibliothèque Moderne')
        ->setDescription('Collection de jeux récents.');
        
        $manager->persist($bibliotheque2);
        
        $jeu4 = new JeuVideo();
        $jeu4->setNom('Elden Ring')
        ->setDescription('RPG action aventure')
        ->setCategorie('RPG')
        ->setPlatforme('PS5')
        ->setAnneeSortie(2022)
        ->setBiblioteque($bibliotheque2);
        
        $manager->persist($jeu4);
        
        foreach ($this->membersGenerator() as [$email, $plainPassword]) {
            $user = new Member();
            $password = $this->hasher->hashPassword($user, $plainPassword);
            $user->setEmail($email);
            $user->setPassword($password);
            $user->setNom('Utilisateur ' . $email);
            // $roles = array();
            // $roles[] = $role;
            // $user->setRoles($roles);
            
            $manager->persist($user);
        }
        $manager->flush();
    }
}
