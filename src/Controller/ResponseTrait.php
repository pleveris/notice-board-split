<?php

declare(strict_types=1);

namespace App\Controller;

use Doctrine\ORM\QueryBuilder;
use Doctrine\ORM\Tools\Pagination\Paginator;
use FOS\RestBundle\Context\Context;
use Symfony\Component\Form\FormError;
use Symfony\Component\Form\FormErrorIterator;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Contracts\Service\Attribute\Required;
use Symfony\Contracts\Translation\TranslatorInterface;

trait ResponseTrait
{
    protected Request $request;

    private TranslatorInterface $translator;

    private ?int $limit;

    private ?int $offset;

    #[Required]
    public function setRequestStack(RequestStack $requestStack): self
    {
        $this->request = $requestStack->getCurrentRequest();

        $this->limit = (int) $this->request->get('limit') > 0 ? (int) $this->request->get('limit') : 25;
        $this->offset = (int) $this->request->get('offset');

        return $this;
    }

    #[Required]
    public function setTranslator(TranslatorInterface $translator): self
    {
        $this->translator = $translator;

        return $this;
    }

    /**
     * @param array<string>         $groups
     * @param array<string, string> $headers
     */
    protected function response(mixed $data = ['success' => true], ?array $groups = null, int $statusCode = 200, array $headers = []): Response
    {
        $view = $this->view($data, $statusCode, $headers);
        if (false === is_null($groups)) {
            $context = (new Context())
                ->setSerializeNull(true)
            ;
            $context->addGroups($groups)
                ->enableMaxDepth()
            ;
            $view->setContext($context);
        }

        return $this->handleView($view->setFormat('json'));
    }

    /**
     * @param array<string> $serializerGroups
     */
    protected function pagination(QueryBuilder $builder, array $serializerGroups = []): Response
    {
        $builder = $this->addLimits($builder);

        $paginator = new Paginator($builder, false);
        $data = [
            'count' => $paginator->count(),
            'items' => $builder->getQuery()->getResult(),
            'page' => (int) (floor($this->offset / $this->limit) + 1),
            'pages' => (int) (ceil($paginator->count() / $this->limit)),
        ];

        return $this->response($data, $serializerGroups);
    }

    protected function addLimits(QueryBuilder $builder): QueryBuilder
    {
        return $builder
            ->setFirstResult($this->offset)
            ->setMaxResults($this->limit)
        ;
    }

    /**
     * @param array<mixed> $requestData
     * @param FormInterface<mixed> $form
     */
    protected function formError(FormInterface $form, array $requestData = []): Response
    {
        $errors = [];
        $message = null;
        /** @var FormErrorIterator<FormError> $formErrors */
        $formErrors = $form->getErrors(true);

        /** @var FormError $error */
        foreach ($formErrors as $error) {
            if (is_null($message)) {
                $message = $error->getMessage();
            }

            $errors[] = [
                'message' => $error->getMessage(),
                'field' => $error->getOrigin()->getName(),
            ];
        }

        if ($form->getConfig()->getOption('allow_extra_fields') === false) {
            $this->checkExtraFields($form, $requestData, $errors);
        }

        return $this->response(
            [
                'message' => 'Validation failed',
                'errors' => $errors,
            ],
            null,
            Response::HTTP_BAD_REQUEST
        );
    }

    /**
     * @param array<mixed> $requestData
     * @param array<mixed> $errors
     * @param FormInterface<mixed> $form
     */
    private function checkExtraFields(FormInterface $form, array $requestData, array &$errors, string $prefix = ''): void
    {
        foreach ($requestData as $key => $value) {
            $key = (string) $key;
            $fieldPath = $prefix ? $prefix.'['.$key.']' : $key;

            if (!$form->has($key)) {
                $errors[] = [
                    'message' => 'field not allowed',
                    'field' => $fieldPath,
                ];
                continue;
            }

            if (is_array($value) && $form->get($key)->getConfig()->getCompound()) {
                $this->checkExtraFields($form->get($key), $value, $errors, $fieldPath);
            }
        }
    }
}
