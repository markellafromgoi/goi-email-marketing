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

/* @bundles/NotificationBundle/Assets/css/notification.css */
class __TwigTemplate_ce9753462f1ead1d34bee0ec0aeb0c09 extends Template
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
        yield ".notification-preview__before {
\ttop: -275.039px;
\tleft: calc(50% - 50vw);
\tposition: absolute;
\twidth: 100vw;
\theight: 100vh;
    pointer-events: none;
\tz-index: -1;
\tbackground: #B27247 url(\x27../img/sand-dunes-day-GeReAnOMiZ8.jpg\x27) no-repeat center center / cover;
}

:root[theme=\"dark\"] .notification-preview__before {
\tbackground: #151F33 url(\x27../img/sand-dunes-night-0O6ZE9oX68k.jpg\x27) no-repeat center center / cover;
}

.notification-preview {
\t--notification-border-radius: 16px;
    will-change: opacity, transform;
    perspective: 800px;
}

.notification-preview__body {
\tposition: relative;
}

.notification-preview__body:nth-child(1) {
\tz-index: 3;
}

.notification-preview__body:nth-child(1) .notification-preview__notification {
\tbackground-color: rgba(0, 0, 0, 0.5);
}

.notification-preview__body:nth-child(1) .notification-preview__notification .notification-preview__before {
\tfilter: saturate(160%);
}

.notification-preview__body:nth-child(2) {
    margin-top: -100px;
\ttransform: translateZ(calc(-16px*4));
\tz-index: 2;
}

.notification-preview__body:nth-child(2) .notification-preview__notification {
\tbackground-color: rgba(0, 0, 0, 0.4);
}

.notification-preview__body:nth-child(3) {
    margin-top: -100px;
\ttransform: translateZ(calc(-16px*8));
\tz-index: 1;
}

.notification-preview__body:nth-child(3) .notification-preview__notification {
\tbackground-color: rgba(0, 0, 0, 0.3);
}

.notification-preview__container {
\tbox-shadow: rgba(0, 0, 0, 0.12) 0px 1px 3px, rgba(0, 0, 0, 0.24) 0px 1px 2px;
\tborder-radius: var(--notification-border-radius);
}

.notification-preview__notification {
\tposition: relative;
\toverflow: hidden;
\tmin-height: 116px;
\tpadding: 16px;
\tborder-radius: var(--notification-border-radius);
\tbackground-color: rgba(0, 0, 0, 0.9);
\tcolor: white;
}

.notification-preview__notification--web {
\tmin-height: auto;
}

.notification-preview__header,
.notification-preview__more {
\topacity: 0.75;
}

.notification-preview__header {
\tdisplay: flex;
\tjustify-content: space-between;
\tpadding-bottom: 8px;
\tfont-size: 12px;
}

.notification-preview__timestamp {
\ttext-transform: lowercase;
}

.notification-preview__content {
\tdisplay: grid;
}

.notification-preview__content span {
\tdisplay: block;
\tline-height: 1.4;
}

.notification-preview__message {
\twhite-space: nowrap;
\toverflow: hidden;
\ttext-overflow: ellipsis;
}

.notification-preview__more {
\tmargin-top: 4px;
}

.notification-preview__icon {
\tflex-shrink: 0;
\twidth: 52px;
\taspect-ratio: 1;
\tbackground: var(--background);
\tcolor: var(--text-primary);
\tborder-radius: 20%;
\tdisplay: flex;
\talign-items: center;
\tjustify-content: center;
\tbox-shadow: rgba(0, 0, 0, 0.12) 0px 1px 3px, rgba(0, 0, 0, 0.24) 0px 1px 2px;
\tfont-size: 26px;
}

.notification-preview__button {
    padding: 8px 16px;
    background-color: rgb(from var(--background) r g b / 0.15);
    border-radius: 10px;
    margin-top: 15px;
    text-align: center;
}
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/NotificationBundle/Assets/css/notification.css";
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
        return new Source("", "@bundles/NotificationBundle/Assets/css/notification.css", "/var/www/html/mautic/app/bundles/NotificationBundle/Assets/css/notification.css");
    }
}
