<?php

namespace App\Controller\Api;

use App\Entity\Pizza;
use App\Repository\PizzaRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/pizzas')]
class PizzaController extends AbstractController
{
    #[Route('', methods: ['GET'])]
    public function index(
        PizzaRepository $pizzaRepository,
        SerializerInterface $serializer
    ): JsonResponse {
        $pizzas = $pizzaRepository->findAll();

        return $this->json($pizzas, 200, [], [
            'groups' => ['pizza:read', 'timestamp:read'],
        ]);
    }

    #[Route('/{id}', methods: ['GET'])]
    public function show(
        #[MapEntity(id: 'id')] Pizza $pizza,
        SerializerInterface $serializer
    ): JsonResponse {
        return $this->json($pizza, 200, [], [
            'groups' => ['pizza:read', 'timestamp:read'],
        ]);
    }

    #[Route('', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function create(
        #[MapRequestPayload(
            serializationContext: ['groups' => ['pizza:create']],
        )] Pizza $pizza,
        EntityManagerInterface $em,
    ): JsonResponse {
        $em->persist($pizza);
        $em->flush();

        return $this->json($pizza, 201, [], [
            'groups' => ['pizza:read', 'timestamp:read'],
        ]);
    }

    #[Route('/{id}', methods: ['PUT'])]
    #[IsGranted('ROLE_ADMIN')]
    public function update(
        Request $request,
        #[MapEntity(id: 'id')] Pizza $pizza,
        EntityManagerInterface $em,
        SerializerInterface $serializer,
        ValidatorInterface $validator
    ): JsonResponse {
        $serializer->deserialize($request->getContent(), Pizza::class, 'json',
            [
                AbstractNormalizer::OBJECT_TO_POPULATE => $pizza,
                AbstractNormalizer::GROUPS => ['pizza:update'],
            ]
        );

        $errors = $validator->validate($pizza);
        if (count($errors) > 0) {
            return $this->json($errors, 400);
        }
        $em->persist($pizza);
        $em->flush();

        return $this->json($pizza, 201, [], [
            'groups' => ['pizza:read', 'timestamp:read'],
        ]);
    }

    #[Route('/{id}', methods: ['DELETE'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(
        #[MapEntity(id: 'id')] Pizza $pizza,
        EntityManagerInterface $em
    ): JsonResponse {
        $em->remove($pizza);
        $em->flush();

        return new JsonResponse(null, 204);
    }
}
