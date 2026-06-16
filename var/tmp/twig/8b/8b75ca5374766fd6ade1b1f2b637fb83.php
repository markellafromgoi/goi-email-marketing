<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* @bundles/MessengerBundle/README.md */
class __TwigTemplate_e736937048117917345524b87d97ce34 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "# Messenger Bundle

The bundle makes use of [Symfony\x27s messenger component](https://symfony.com/doc/5.4/messenger.html) to dispatch and handle messages. 

## Transports

It creates `synchronous` transport only, it is necessary for processing in case external messenger is not used. 

https://symfony.com/doc/current/messenger.html#transports-async-queued-messages

The only thing you need to do is to map the routing key to the transport you wish to use.

https://symfony.com/doc/current/messenger.html#routing-messages-to-a-transport

By default, the transport is set to **synchronous**, meaning no AMQP/Doctrine or whatsoever is used and the request is handled directly and the message is marked as synchronous process if it implements **RequestStatusInterface**.

[Currently defined routes](MauticMessengerRoutes.php) are EMAIL, FAILED, SYNC and HIT although in default configuration only the SYNC is used.

> https://symfony.com/doc/5.4/messenger.html#routing-messages-to-a-transport

Here [a sample configuration](#sample-configuration)

## Notifications

Currently, 2 messages are defined.
 * [EmailHitNotification](app/bundles/MessengerBundle/Message/EmailHitNotification.php)
 * [PageHitNotification](app/bundles/MessengerBundle/Message/PageHitNotification.php)

## Configuring transports
> there is new serializer available, that uses JSON and has smaller payload than native php **\x27messenger.transport.jms_serializer\x27** that is recommended to use. You can place the following configuration sample to any config file where `\$container` is available. For example `config/config_local.php`
```php
\$container->loadFromExtension(\x27framework\x27, [
    \x27messenger\x27 => [
        \x27routing\x27   => [
            \\Mautic\\MessengerBundle\\Message\\PageHitNotification::class  => \\Mautic\\MessengerBundle\\MauticMessengerTransports::HIT,
            \\Mautic\\MessengerBundle\\Message\\EmailHitNotification::class => \\Mautic\\MessengerBundle\\MauticMessengerTransports::HIT,
        ],
        \x27failure_transport\x27 => \x27failed\x27, // Define other than default if you wish
        \x27transports\x27 => [
            \x27failed\x27 => [
                \x27dsn\x27 => \x27doctrine://default?queue_name=failed\x27,
            ],
            \\Mautic\\MessengerBundle\\MauticMessengerTransports::SYNC      => \x27sync://\x27,
            \\Mautic\\MessengerBundle\\MauticMessengerTransports::HIT => [
                \x27dsn\x27            => \x27%env(MAUTIC_MESSENGER_TRANSPORT_DSN)%\x27,
                \x27serializer\x27     => \x27messenger.transport.jms_serializer\x27,
                \x27options\x27        => [
                    \x27heartbeat\x27  => 1,
                    \x27persistent\x27 => true,
                    \x27vhost\x27      => \x27/\x27,
                    \x27exchange\x27   => [
                        \x27name\x27                        => \x27mautic\x27,
                        \x27type\x27                        => \x27direct\x27,
                        \x27default_publish_routing_key\x27 => \x27hit\x27,
                    ],
                    \x27queues\x27     => [
                        \x27hits\x27 => [
                            \x27binding_keys\x27 => [\x27hit\x27],
                            \x27arguments\x27    => [
                                \x27x-expires\x27 => 60 * 60 * 24 * 21 * 1000, // queue ttl without consumer using it
                            ],
                        ],
                    ],
                ],
                \x27serializer\x27     => \x27messenger.transport.native_php_serializer\x27,
                \x27retry_strategy\x27 => [
                    \x27max_retries\x27 => 3,
                    \x27delay\x27       => 500,
                    \x27multiplier\x27  => 3,
                    \x27max_delay\x27   => 0,
                ],
            ],
        ],
    ],
]);
```

## Usage

In order to run consumer, simply run: 

```shell
sudo -uwww-data bin/console messenger:consume hit
```

> Where *hit* stands for your transport\x27s name. In the example above; it is the value of `\\Mautic\\MessengerBundle\\MauticMessengerTransports::HIT`


";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/MessengerBundle/README.md";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@bundles/MessengerBundle/README.md", "/var/www/html/mautic/app/bundles/MessengerBundle/README.md");
    }
}
