<?php
namespace App\Controller;

use App\Entity\Address;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/addresses')]
class AddressController extends AbstractController
{
    #[Route('', methods: ['GET'])]
    public function index(EntityManagerInterface $em): JsonResponse
    {
        $addresses = $em->getRepository(Address::class)->findAll();

        $data = array_map(function(Address $address) {
            return [
                'id' => $address->getId(),
                'street' => $address->getStreet(),
                'city' => $address->getCity(),
            ];
        }, $addresses);

        return $this->json($data);
    }

    #[Route('', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $body = json_decode($request->getContent(), true);

        $address = new Address();
        $address->setStreet($body['street']);
        $address->setCity($body['city']);

        $em->persist($address);
        $em->flush();

        $response = $this->json(
            ['message' => 'Address created', 'id' => $address->getId()],
            201
        );
        $response->headers->set('Location', '/addresses/' . $address->getId());

        return $response;
    }
}
