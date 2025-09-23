<?php
namespace App\Controller\ManyToOneOneToMany;

use App\Entity\ManyToOneOneToMany\Address;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/addresses')]
class AddressController extends AbstractController
{
    private EntityManagerInterface $em;

    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
    }
    #[Route('', methods: ['GET'])]
    public function index(): JsonResponse
    {
        $addresses = $this->em->getRepository(Address::class)->findAll();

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
    public function create(Request $request): JsonResponse
    {
        $body = json_decode($request->getContent(), true);

        $address = new Address();
        $address->setStreet($body['street']);
        $address->setCity($body['city']);

        $this->em->persist($address);
        $this->em->flush();
        $response = $this->json(
            ['message' => 'Address created', 'id' => $address->getId()],
            201
        );
        $response->headers->set('Location', '/addresses/' . $address->getId());

        return $response;
    }
}
