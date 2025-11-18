<?php

declare(strict_types=1);

namespace App\Controller;

use App\Controller\ResponseTrait;
use App\Entity\Post;
use App\Entity\User;
use App\Form\Type\PostType;
use App\Repository\PostRepository;
use FOS\RestBundle\Controller\AbstractFOSRestController;
use Nelmio\ApiDocBundle\Annotation\Model;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use OpenApi\Attributes as OA;

class PostController extends AbstractFOSRestController
{
    use ResponseTrait;

    public function __construct(
        private readonly PostRepository $postRepository,
    ) {
    }

    #[Route('/api/posts', methods: ['GET'])]
    #[OA\Get(
        path: '/api/posts',
        description: 'This endpoint returns all available posts.',
        summary: 'Retrieves a list of all posts',
        tags: ['Posts'],
        parameters: [
            new OA\Parameter(
                name: 'limit',
                description: 'Limit the number of items per page',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'integer')
            ),
            new OA\Parameter(
                name: 'offset',
                description: 'The offset or the starting point to fetch the list of posts',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OA\Response(
                response: Response::HTTP_OK,
                description: 'Successful operation: Returns a list of posts',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'count',
                            description: 'Total count of items',
                            type: 'integer'
                        ),
                        new OA\Property(
                            property: 'items',
                            description: 'Array of posts',
                            type: 'array',
                            items: new OA\Items(ref: new Model(type: Post::class, groups: [
                                'posts',
                            ]))
                        ),
                        new OA\Property(
                            property: 'page',
                            description: 'Current page number',
                            type: 'integer'
                        ),
                        new OA\Property(
                            property: 'pages',
                            description: 'Total number of pages',
                            type: 'integer'
                        ),
                    ],
                    type: 'object'
                )
            ),
        ],
    )]
    public function getAll(): Response
    {
        return $this->pagination($this->postRepository->findAllPosts(), ['post']);
    }

    #[Route('/api/posts/{id}', methods: ['GET'])]
    #[OA\Parameter(
        name: 'id',
        description: 'ID of the post',
        in: 'path',
        required: true,
        schema: new OA\Schema(
            type: 'integer',
            format: 'int64'
        )
    )]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Successful operation: Returns post details',
        content: new OA\JsonContent(
            ref: new Model(type: Post::class, groups: [
                'post',
            ]),
            description: 'Post details',
            type: 'object'
        )
    )]
    #[OA\Tag(name: 'Posts')]
    public function show(Post $post): Response
    {
        return $this->response(
            $post,
            [
                'post',
            ]
        );
    }

    #[Route('/api/posts/{id}', methods: ['PUT'])]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(ref: new Model(type: PostType::class)),
    )]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Successful operation: Returns updated post',
        content: new OA\JsonContent(
            ref: new Model(type: Post::class, groups: [
                'post',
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
        description: 'post not found by the provided identifier'
    )]
    #[OA\Tag('Posts')]
    public function update(Post $post): Response
    {
        $form = $this->createForm(PostType::class, $post, [
            'method' => $this->request->getMethod(),
        ]);
        $form->handleRequest($this->request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->postRepository->save($post, true);

            return $this->response($post, [
                'post',
            ]);
        }

        return $this->formError($form);
    }

    #[Route('/api/posts', methods: ['POST'])]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(ref: new Model(type: PostType::class)),
    )]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Successful operation: Returns created post',
        content: new OA\JsonContent(
            ref: new Model(type: Post::class, groups: [
                'post',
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
        description: 'Post not found by the provided identifier'
    )]
    #[OA\Tag('Posts')]
    public function create(): Response
    {
        $post = new Post();
        $form = $this->createForm(PostType::class, $post);
        $form->handleRequest($this->request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->postRepository->save($post, true);

            return $this->response($post, [
                'post',
            ]);
        }

        return $this->formError($form);
    }

    #[Route('/api/posts/{id}', methods: ['DELETE'])]
    #[OA\Response(
        response: Response::HTTP_NO_CONTENT,
        description: 'Successful operation: Post deleted'
    )]
    #[OA\Response(
        response: Response::HTTP_NOT_FOUND,
        description: 'Post not found by the provided identifier'
    )]
    #[OA\Tag('Posts')]
    public function delete(Post $post): Response
    {
        $this->postRepository->remove($post, true);

        return $this->response(statusCode: Response::HTTP_NO_CONTENT);
    }
}
