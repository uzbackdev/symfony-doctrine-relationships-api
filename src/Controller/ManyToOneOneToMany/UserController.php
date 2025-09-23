<?php
namespace App\Controller\ManyToOneOneToMany;

use App\Entity\ManyToOneOneToMany\Address;
use App\Entity\ManyToOneOneToMany\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/users')]
class UserController extends AbstractController
{
    private EntityManagerInterface $em;

    /**
     * @param EntityManagerInterface $em
     */
    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
    }

    #[Route('', methods: ['GET'])]
    public function index(): JsonResponse
    {
        $users = $this->em->getRepository(User::class)->findAll();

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
    public function create(Request $request): JsonResponse
    {
        $body = json_decode($request->getContent(), true);

        $user = new User();
        $user->setName($body['name']);

        if (isset($body['address_id'])) {
            $address = $this->em->getRepository(Address::class)->find($body['address_id']);
            if ($address) {
                $user->setAddress($address);
            }
        }

        $this->em->persist($user);
        $this->em->flush();

        $response = $this->json(
            ['message' => 'User created', 'id' => $user->getId()],
            201
        );
        $response->headers->set('Location', '/users/' . $user->getId());

        return $response;
    }
}
