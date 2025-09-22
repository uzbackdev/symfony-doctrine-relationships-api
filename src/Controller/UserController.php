<?php
namespace App\Controller;

use App\Entity\User;
use App\Entity\Address;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/users')]
class UserController extends AbstractController
{
    #[Route('', methods: ['GET'])]
    public function index(EntityManagerInterface $em): JsonResponse
    {
        $users = $em->getRepository(User::class)->findAll();

        $data = array_map(function(User $user) {
            return [
                'id' => $user->getId(),
                'name' => $user->getName(),
                'address' => $user->getAddress() ? $user->getAddress()->getStreet() . ', ' . $user->getAddress()->getCity() : null
            ];
        }, $users);

        return $this->json($data);
    }

    #[Route('', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $body = json_decode($request->getContent(), true);

        $user = new User();
        $user->setName($body['name']);

        if (isset($body['address_id'])) {
            $address = $em->getRepository(Address::class)->find($body['address_id']);
            if ($address) {
                $user->setAddress($address);
            }
        }

        $em->persist($user);
        $em->flush();

        $response = $this->json(
            ['message' => 'User created', 'id' => $user->getId()],
            201
        );
        $response->headers->set('Location', '/users/' . $user->getId());

        return $response;
    }
}
