<?php

namespace App\EventListener;

use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Twig\Environment;

class ErrorListener
{
    public function __construct(private Environment $twig) {}

    public function onKernelException(ExceptionEvent $event): void
    {
        $exception = $event->getThrowable();

        $statusCode = $exception instanceof HttpExceptionInterface
            ? $exception->getStatusCode()
            : 500;

        $templates = [
            400 => 'errors/error400.html.twig',
            401 => 'errors/error401.html.twig',
            404 => 'errors/error404.html.twig',
            307 => 'errors/error307.html.twig',
            500 => 'errors/error500.html.twig',
        ];

        $template = $templates[$statusCode] ?? 'errors/error500.html.twig';

        $content = $this->twig->render($template, [
            'message' => $exception->getMessage(),
            'status_code' => $statusCode,
        ]);

        $response = new Response($content);
        $response->setStatusCode($statusCode);

        $event->setResponse($response);
    }
}