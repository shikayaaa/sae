<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Product;
use App\Repository\ProductRepository;

#[Route('/product')]
class ProductController extends AbstractController
{
    /**
     * Seller Dashboard – List of Properties
     */
    #[Route('/', name: 'product_index', methods: ['GET'])]
    #[Route('/dashboard', name: 'dashboard', methods: ['GET'])]
    public function index(EntityManagerInterface $em): Response
    {
        try {
            // Increased timeout to 60 seconds for database operations
            set_time_limit(60);
            
            // Optimize query - only fetch necessary fields and add pagination potential
            $qb = $em->getRepository(Product::class)->createQueryBuilder('p')
                ->select('p')
                ->orderBy('p.id', 'DESC')
                ->setMaxResults(1000); // Limit results to prevent memory issues
            
            $products = $qb->getQuery()->getResult();
            
            return $this->render('product/index.html.twig', [
                'products' => $products,
            ]);
        } catch (\Doctrine\DBAL\Exception\ConnectionException $e) {
            $this->addFlash('error', 'Database connection error. Please try again later.');
            return $this->render('product/index.html.twig', [
                'products' => [],
            ]);
        } catch (\Exception $e) {
            // Log the full error for debugging
            error_log('Dashboard error: ' . $e->getMessage());
            $this->addFlash('error', 'Unable to load properties. Please try again.');
            return $this->render('product/index.html.twig', [
                'products' => [],
            ]);
        }
    }

    /**
     * Create New Property
     */
    #[Route('/create', name: 'product_create', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST')) {
            try {
                set_time_limit(60);
                
                $product = new Product();
                $product->setTitle($request->request->get('title'));
                $product->setPrice((float)$request->request->get('price'));
                $product->setStatus($request->request->get('status') ?? 'available');
                $product->setDescription($request->request->get('description') ?? '');
                $product->setCity($request->request->get('city') ?? '');
                $product->setState($request->request->get('state') ?? '');
                $product->setAddress($request->request->get('address') ?? '');
                $product->setPropertyType($request->request->get('property_type') ?? '');
                
                $bedrooms = $request->request->get('bedrooms');
                if ($bedrooms !== '' && $bedrooms !== null) {
                    $product->setBedrooms((int)$bedrooms);
                }
                
                $bathrooms = $request->request->get('bathrooms');
                if ($bathrooms !== '' && $bathrooms !== null) {
                    $product->setBathrooms((int)$bathrooms);
                }
                
                $squareFeet = $request->request->get('square_feet');
                if ($squareFeet !== '' && $squareFeet !== null) {
                    $product->setSquareFeet((int)$squareFeet);
                }
                
                $product->setYearBuilt($request->request->get('year_built') ?? null);
                $product->setAmenities($request->request->get('amenities') ?? '');
                $product->setFeaturedProperty($request->request->get('featured_property') === 'on');

                // Handle file upload
                $imageFile = $request->files->get('image_file');
                if ($imageFile && $imageFile->isValid()) {
                    $uploadsDir = $this->getParameter('kernel.project_dir') . '/public/uploads';
                    if (!is_dir($uploadsDir)) {
                        mkdir($uploadsDir, 0755, true);
                    }
                    $fileName = uniqid() . '.' . $imageFile->guessExtension();
                    $imageFile->move($uploadsDir, $fileName);
                    $product->setImageUrl('/uploads/' . $fileName);
                } else {
                    $product->setImageUrl('/assets/default.jpg');
                }

                $em->persist($product);
                $em->flush();

                $this->addFlash('success', 'New property added successfully!');
                return $this->redirectToRoute('dashboard');
            } catch (\Exception $e) {
                error_log('Create property error: ' . $e->getMessage());
                $this->addFlash('error', 'Error saving property. Please try again.');
            }
        }

        return $this->render('product/create.html.twig', [
            'action' => 'Create New Property',
        ]);
    }

    /**
     * Show Property Details
     */
    #[Route('/{id}', name: 'product_show', methods: ['GET'])]
    public function show(Product $product): Response
    {
        return $this->render('product/show.html.twig', [
            'product' => $product,
        ]);
    }

    /**
     * Edit Property
     */
    #[Route('/{id}/edit', name: 'product_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Product $product, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST')) {
            try {
                set_time_limit(60);
                
                $product->setTitle($request->request->get('title'));
                $product->setPrice($request->request->get('price'));
                $product->setStatus($request->request->get('status') ?? 'available');
                $product->setDescription($request->request->get('description') ?? '');

                // Handle file upload for edit
                $imageFile = $request->files->get('image_file');
                if ($imageFile && $imageFile->isValid()) {
                    $uploadsDir = $this->getParameter('kernel.project_dir') . '/public/uploads';
                    if (!is_dir($uploadsDir)) {
                        mkdir($uploadsDir, 0755, true);
                    }
                    $fileName = uniqid() . '.' . $imageFile->guessExtension();
                    $imageFile->move($uploadsDir, $fileName);
                    $product->setImageUrl('/uploads/' . $fileName);
                }

                $em->flush();

                $this->addFlash('success', 'Property updated successfully!');
                return $this->redirectToRoute('dashboard');
            } catch (\Exception $e) {
                error_log('Edit property error: ' . $e->getMessage());
                $this->addFlash('error', 'Error updating property. Please try again.');
            }
        }

        return $this->render('product/edit.html.twig', [
            'product' => $product,
            'action' => 'Edit Property',
        ]);
    }

    /**
     * Delete Property
     */
    #[Route('/{id}/delete', name: 'product_delete', methods: ['POST'])]
    public function delete(Request $request, Product $product, EntityManagerInterface $em): Response
    {
        try {
            if ($this->isCsrfTokenValid('delete' . $product->getId(), $request->request->get('_token'))) {
                $em->remove($product);
                $em->flush();
                $this->addFlash('success', 'Property deleted successfully!');
            } else {
                $this->addFlash('error', 'Invalid security token.');
            }
        } catch (\Exception $e) {
            error_log('Delete property error: ' . $e->getMessage());
            $this->addFlash('error', 'Error deleting property. Please try again.');
        }

        return $this->redirectToRoute('dashboard');
    }
}