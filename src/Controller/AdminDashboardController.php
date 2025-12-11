<?php

namespace App\Controller;

use App\Repository\ProductRepository;
use App\Repository\OrderRepository;
use App\Repository\CustomerRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AdminDashboardController extends AbstractController
{
    #[Route('/admin/dashboard', name: 'app_admin_dashboard')]
    public function index(
        ProductRepository $productRepository,
        OrderRepository $orderRepository,
        CustomerRepository $customerRepository
    ): Response {
        // Fetch counts from the database
        $totalProducts = $productRepository->count([]);
        $pendingOrders = $orderRepository->count([]); // Later you can filter only pending ones
        $totalUsers = $customerRepository->count([]);

        return $this->render('admin_dashboard/index.html.twig', [
            'totalProducts' => $totalProducts,
            'pendingOrders' => $pendingOrders,
            'totalUsers' => $totalUsers,
        ]);
    }
}
