<?php

namespace App\Controller;
use App\Entity\Biblioteque;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Doctrine\Persistence\ManagerRegistry;

#[Route('/biblioteque')]

final class BibliotequeController extends AbstractController
{
    #[Route('/', name: 'biblioteque_index')]
    public function listAction(ManagerRegistry $doctrine): Response
    {
        $entityManager= $doctrine->getManager();
        $biblioteques = $entityManager->getRepository(Biblioteque::class)->findAll();
        
        //dump($todos);
        
        return $this->render('biblioteque/index.html.twig',
            [ 'biblioteques' => $biblioteques ]
            );
    }
    
    /**
     * Show a biblioteque
     *
     * @param Integer $id (note that the id must be an integer)
     */
    #[Route('/{id}', name: 'biblioteque_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function showAction(Biblioteque $biblioteque): Response
    {
        return $this->render('biblioteque/show.html.twig',
            [ 'biblioteque' => $biblioteque ]
            );
    }
}
