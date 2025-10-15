<?php

namespace App\Controller;

use App\Entity\Product;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PropertyController extends AbstractController
{
    /**
     * Public Properties Listing Page - Shows properties from DATABASE
     */
    #[Route('/property', name: 'property', methods: ['GET'])]
    public function index(EntityManagerInterface $em): Response
    {
        try {
            set_time_limit(60);
            
            // Get all available properties from database
            $properties = $em->getRepository(Product::class)->findBy(
                ['status' => 'available'],
                ['featuredProperty' => 'DESC', 'created_at' => 'DESC']
            );
            
            return $this->render('property/property.html.twig', [
                'properties' => $properties,
                'propertyCount' => count($properties)
            ]);
        } catch (\Exception $e) {
            error_log('Properties listing error: ' . $e->getMessage());
            $this->addFlash('error', 'Unable to load properties at the moment.');
            return $this->render('property/property.html.twig', [
                'properties' => [],
                'propertyCount' => 0
            ]);
        }
    }

    /**
     * Property Detail Page - Shows individual property details
     */
    #[Route('/property/{id}', name: 'property_detail', methods: ['GET'])]
    public function detail(Product $product): Response
    {
        return $this->render('property/property_detail.html.twig', [
            'property' => $product
        ]);
    }

    
}