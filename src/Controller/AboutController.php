<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AboutController extends AbstractController
{
    #[Route('/about', name: 'about')]
    public function index(): Response
    {
        $coreValues = [
            [
                'icon' => 'fa-heart',
                'title' => 'Trustworthy Service',
                'description' => 'We build lasting relationships through honest, transparent communication and reliable service.'
            ],
            [
                'icon' => 'fa-lightbulb',
                'title' => 'Modern Solutions',
                'description' => 'Leveraging cutting-edge technology and innovative approaches to streamline your real estate experience.'
            ],
            [
                'icon' => 'fa-bullseye',
                'title' => 'Lasting Value',
                'description' => 'Creating long-term value for our clients through strategic guidance and market expertise.'
            ]
        ];

        $trackRecord = [
            [
                'number' => '500+',
                'label' => 'Happy Clients'
            ],
            [
                'number' => '1000+',
                'label' => 'Properties Sold'
            ],
            [
                'number' => '15+',
                'label' => 'Years Experience'
            ],
            [
                'number' => '98%',
                'label' => 'Client Satisfaction'
            ]
        ];

        $whyChooseUs = [
            [
                'icon' => 'fa-users',
                'title' => 'Client-Centered Approach',
                'description' => 'We prioritize your needs and goals above all else, ensuring personalized service every step of the way.'
            ],
            [
                'icon' => 'fa-award',
                'title' => 'Proven Excellence',
                'description' => 'Our track record of successful transactions and satisfied clients speaks to our commitment to excellence.'
            ],
            [
                'icon' => 'fa-chart-line',
                'title' => 'Market Expertise',
                'description' => 'Deep knowledge of local markets and trends helps us provide strategic guidance for your investments.'
            ]
        ];

        return $this->render('about/about.html.twig', [
            'coreValues' => $coreValues,
            'trackRecord' => $trackRecord,
            'whyChooseUs' => $whyChooseUs
        ]);
    }
}