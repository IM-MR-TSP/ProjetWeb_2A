<?php

namespace App\Controller;
use App\Entity\JeuVideo;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Doctrine\Persistence\ManagerRegistry;


final class JeuVideoControlller extends AbstractController
{
    #[Route('/jeuvideo/{id}', name: 'jeu_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function showAction(JeuVideo $jeu): Response
    {
        return $this->render('jeu_video/show.html.twig',
            [ 'jeu' => $jeu ]
            );
    }
}
