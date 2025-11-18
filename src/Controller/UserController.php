<?php

declare(strict_types=1);

namespace App\Controller;

use App\Controller\ResponseTrait;
use App\Entity\User;
use App\Form\Type\UserType;
use App\Repository\UserRepository;
use FOS\RestBundle\Controller\AbstractFOSRestController;
use Nelmio\ApiDocBundle\Annotation\Model;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use OpenApi\Attributes as OA;

class UserController extends AbstractFOSRestController
{
    use ResponseTrait;

    public function __construct(
        private readonly UserRepository $userRepository,
    ) {
    }

    #[Route('/api/users', methods: ['POST'])]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(ref: new Model(type: UserType::class)),
    )]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Successful operation: User registered',
        content: new OA\JsonContent(
            ref: new Model(type: User::class, groups: [
                'user',
            ]),
            type: 'object'
        )
    )]
    #[OA\Response(
        response: Response::HTTP_BAD_REQUEST,
        description: 'Validation failed'
    )]
    #[OA\Response(
        response: Response::HTTP_NOT_FOUND,
        description: 'User not found by the provided identifier'
    )]
    #[OA\Tag('Users')]
    public function create(): Response
    {
        $user = new User();
        $form = $this->createForm(UserType::class, $user);
        $form->handleRequest($this->request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->userRepository->save($user, true);

            return $this->response($user, [
                'user',
            ]);
        }

        return $this->formError($form);
    }

    #[Route('/api/users/me', methods: [Request::METHOD_GET])]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Returns the current user',
        content: new OA\JsonContent(ref: new Model(type: User::class, groups: ['user']))
    )]
    public function me(): Response
    {
        return $this->response($this->getUser(), groups: ['user']);
    }
}
