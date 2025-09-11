<?php

namespace App\Controller\Api;

use App\Dto\OrderInput;
use App\Entity\Order;
use App\Repository\OrderRepository;
use App\Repository\PizzaRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/orders', name: 'api_order_')]
final class OrderController extends AbstractController
{
    #[Route('', name: 'list', methods: ['GET'])]
    #[IsGranted('ROLE_USER')]
    public function list(OrderRepository $orderRepository): JsonResponse
    {
        $orders = $orderRepository->findBy(['user' => $this->getUser()]);

        return $this->json($orders, 200, [], ['groups' => ['order:read', 'timestamp:read']]);
    }

    #[Route('', name: 'create', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function create(
        #[MapRequestPayload] OrderInput $data,
        PizzaRepository $pizzaRepo,
        EntityManagerInterface $em
    ): JsonResponse {
        $pizzas = $pizzaRepo->findBy(['id' => $data->pizzaIds]);

        if (count($pizzas) === 0) {
            return $this->json(['error' => 'Invalid pizza IDs'], 400);
        }

        $order = new Order();
        $order->setCustomer($this->getUser());
        foreach ($pizzas as $pizza) {
            $order->addPizza($pizza);
        }

        $em->persist($order);
        $em->flush();

        return $this->json($order, 201, [], ['groups' => [
            'order:read',
            'pizza:read',
            'user:read',
            'timestamp:read'
        ]]);
    }
}
