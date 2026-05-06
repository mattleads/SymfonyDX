<?php

declare(strict_types=1);

namespace App\Controller;

use App\Dto\UserRegistrationDto;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

class UserRegistrationController extends AbstractController
{
    #[Route('/api/register', name: 'api_register', methods: ['POST'])]
    public function register(
        #[MapRequestPayload] UserRegistrationDto $registrationDto
    ): JsonResponse {
        // --- XDEBUG TEST POINT ---
        // We will place our breakpoint on the line below!
        $emailToRegister = $registrationDto->email;

        // In a real application, you would hash the password and save to the DB here.
        $statusMessage = sprintf('User %s successfully registered.', $emailToRegister);

        return $this->json([
            'status' => 'success',
            'message' => $statusMessage,
        ], 201);
    }
}
