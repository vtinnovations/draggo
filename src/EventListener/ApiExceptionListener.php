<?php

declare(strict_types=1);

/*
 * Draggo
 *
 * Package: vtinnovations/draggo
 * Copyright: V&T Innovations Team
 * Licence: LGPL-3.0-or-later
 * Website: https://v-t.one
 */

namespace Vtinnovations\Draggo\EventListener;

use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\KernelEvents;
use Vtinnovations\Draggo\I18n\Lang;

/**
 * Uncaught errors in the editor API must still answer JSON: otherwise the
 * editor receives Symfony's HTML error page and can only say "unknown error"
 * (while the action may already have partly succeeded). Logged as usual.
 */
#[AsEventListener(event: KernelEvents::EXCEPTION, priority: 10)]
final class ApiExceptionListener
{
    public function __construct(private readonly ?LoggerInterface $logger = null)
    {
    }

    public function __invoke(ExceptionEvent $event): void
    {
        if (!str_starts_with($event->getRequest()->getPathInfo(), '/contao/draggo/api/')) {
            return;
        }
        $e = $event->getThrowable();
        $status = $e instanceof HttpExceptionInterface ? $e->getStatusCode() : 500;
        $this->logger?->error('Draggo API error: ' . $e->getMessage(), ['exception' => $e]);

        // An HTTP exception carries a message meant for the caller. Anything
        // else is an internal failure whose message is for the log, not the
        // browser: a DBAL error, for instance, put the raw SQL and the column
        // name in front of the user. The full detail is logged above.
        if ($e instanceof HttpExceptionInterface) {
            $msg = trim(preg_replace('/\s+/', ' ', $e->getMessage()) ?? '');
            $message = $msg !== '' ? mb_substr($msg, 0, 300) : 'Request failed.';
        } else {
            $message = Lang::t('err_server_generic');
        }

        $event->setResponse(new JsonResponse(
            ['error' => ['code' => 'server_error', 'message' => $message]],
            $status,
        ));
    }
}
