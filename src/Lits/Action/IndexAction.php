<?php

declare(strict_types=1);

namespace Lits\Action;

use Lits\Action;
use Lits\Config\ButtonConfig;
use Lits\Config\LibAnswersConfig;
use Lits\Exception\InvalidDataException;
use Lits\Service\ActionService;
use Lits\Springshare\LibAnswers;
use Slim\Exception\HttpInternalServerErrorException;
use Slim\Http\Response;
use Slim\Http\ServerRequest;

final class IndexAction extends Action
{
    private string $host;
    private int $dataset_id;
    private string $owner_email;

    /** @var array<ButtonConfig> $buttons */
    private array $buttons;

    /** @throws HttpInternalServerErrorException */
    public function __construct(
        ActionService $service,
        private LibAnswers $libanswers,
    ) {
        parent::__construct($service);

        if (!($this->settings['libanswers'] instanceof LibAnswersConfig)) {
            throw new HttpInternalServerErrorException($this->request);
        }

        $this->host = $this->settings['libanswers']->host;
        $this->dataset_id = $this->settings['libanswers']->dataset_id;
        $this->owner_email = $this->settings['libanswers']->owner_email;
        $this->buttons = $this->settings['libanswers']->buttons;
    }

    /** @throws HttpInternalServerErrorException */
    #[\Override]
    public function action(): void
    {
        $context = [
            'host' => $this->host,
            'dataset_id' => $this->dataset_id,
            'buttons' => $this->buttons,
            'transaction' => $this->session->get('transaction'),
        ];

        try {
            $this->render($this->template(), $context);
        } catch (\Throwable $exception) {
            throw new HttpInternalServerErrorException(
                $this->request,
                null,
                $exception,
            );
        }
    }

    /**
     * @param array<string, string> $data
     * @throws HttpInternalServerErrorException
     */
    public function post(
        ServerRequest $request,
        Response $response,
        array $data,
    ): Response {
        $this->setup($request, $response, $data);
        $this->redirect();

        $post = $this->request->getParsedBody();

        if (!\is_array($post)) {
            throw new HttpInternalServerErrorException($this->request);
        }

        try {
            $transactionId = $this->recordTransaction($post);

            $this->session->set('transaction', [
                'id' => $transactionId,
                'date' => \date(\DateTimeInterface::W3C),
                'label' => $post['label'] ?? null,
            ]);
        } catch (InvalidDataException $exception) {
            $this->message('failure', $exception->getMessage());
        } catch (\Throwable $exception) {
            throw new HttpInternalServerErrorException(
                $this->request,
                'Could not process posted data',
                $exception,
            );
        }

        return $this->response;
    }

    /**
     * @param array<mixed> $post
     * @throws InvalidDataException
     */
    private function recordTransaction(array $post): int
    {
        /** @var array<int, int>|null $field */
        $field = $post['field'] ?? null;

        $result = $this->libanswers->raDatasetTransaction(
            $this->dataset_id,
            $this->owner_email,
            field: $field,
        );

        $transactionId = $result->json()['transactionId'] ?? null;

        if (!\is_int($transactionId)) {
            throw new InvalidDataException('A transaction was not recorded');
        }

        return $transactionId;
    }
}
