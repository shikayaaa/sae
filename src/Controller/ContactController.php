<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ContactController extends AbstractController
{
    #[Route('/contact', name: 'contact')]
    public function index(): Response
    {
        $contactInfo = [
            [
                'icon' => 'fa-phone',
                'title' => 'Phone',
                'main' => '(555) 123-4567',
                'sub' => 'Call us during business hours'
            ],
            [
                'icon' => 'fa-envelope',
                'title' => 'Email',
                'main' => 'info@saecasaco.com',
                'sub' => "We'll respond within 24 hours"
            ],
            [
                'icon' => 'fa-location-dot',
                'title' => 'Office',
                'main' => '123 Main Street, Suite 100',
                'sub' => 'Downtown Business District'
            ],
            [
                'icon' => 'fa-clock',
                'title' => 'Hours',
                'main' => 'Mon-Fri: 9AM-6PM',
                'sub' => 'Weekend by appointment'
            ]
        ];

        $interests = [
            'Buying a Property',
            'Selling a Property',
            'Property Management',
            'Investment Consultation',
            'Market Analysis',
            'General Inquiry'
        ];

        return $this->render('contact/contact.html.twig', [
            'contactInfo' => $contactInfo,
            'interests' => $interests
        ]);
    }
}