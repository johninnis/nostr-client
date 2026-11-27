<?php

declare(strict_types=1);

namespace Innis\Nostr\Client\Tests\Support;

use Amp\Cancellation;
use Amp\Websocket\Client\WebsocketConnection;
use Amp\Websocket\Client\WebsocketConnector;
use Amp\Websocket\Client\WebsocketHandshake;
use Closure;
use Override;

final readonly class SuppliedWebsocketConnector implements WebsocketConnector
{
    /** @var Closure(): WebsocketConnection */
    private Closure $factory;

    /**
     * @param Closure(): WebsocketConnection $factory
     */
    public function __construct(Closure $factory)
    {
        $this->factory = $factory;
    }

    #[Override]
    public function connect(WebsocketHandshake $handshake, ?Cancellation $cancellation = null): WebsocketConnection
    {
        return ($this->factory)();
    }
}
