<?php

namespace App\Controller\OneToOneDirectional;

use App\Entity\OneToOneUnidirectional\Product;
use App\Entity\OneToOneUnidirectional\Shipment;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ProductController extends AbstractController
{
    #[Route('/product/create', name: 'product_create')]
    public function create(EntityManagerInterface $em): Response
    {
        $shipment = new Shipment();
        $shipment->setTrackingNumber('TRK123456');

        $product = new Product();
        $product->setName('Phone');
        $product->setShipment($shipment);

        $em->persist($shipment);
        $em->persist($product);
        $em->flush();

        return new Response('Product va Shipment yaratildi: Product ID '.$product->getId());
    }

    #[Route('/product/{id}', name: 'product_show')]
    public function show(Product $product): Response
    {
        $shipment = $product->getShipment();
        return new Response(
            'Product: '.$product->getName().' | Shipment: '.$shipment?->getTrackingNumber()
        );
    }
}
