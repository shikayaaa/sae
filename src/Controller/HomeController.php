<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Product;

class HomeController extends AbstractController
{
    #[Route('/home', name: 'home')]
    public function index(): Response
    {
        return $this->render('home/home.html.twig');
    }

    #[Route('/property', name: 'property')]
    public function properties(): Response
    {
        return $this->render('home/property.html.twig', [
            'properties' => [],
            'propertyCount' => 0
        ]);
    }

   // #[Route('/about', name: 'about')]
   // public function about(): Response
   // {
   //     return $this->render('home/about.html.twig');
    //}

   // #[Route('/contact', name: 'contact')]
   // public function contact(): Response
   // {
   //     return $this->render('home/contact.html.twig');
  //  }
}