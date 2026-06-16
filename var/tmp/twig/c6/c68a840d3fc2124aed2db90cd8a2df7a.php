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

/* @themes/capture/assets/chat-quote-line.png */
class __TwigTemplate_b6b1a1c7f05c9626a61d7520b8f6fdd8 extends Template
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
        yield "‰PNG

\000\000\000
IHDR\000\000\000\000\000\000\000\000\000àw=ø\000\000\000sRGB\000®Îé\000\0007IDATHKÍ•=/Q†Ÿ\x27BO¥Õm\"
*…Ö
¿B\"­?C!
‰†D­HT:fqìnf6cv7v>VLùÞÜç½ï=çÌ•Ž˜ÏßDÄ=0WS¢;u¡Íê&ˆˆ¨\tÞÁ¨vAºPÖ,=èÿ2ˆˆ\t`Y½H“õÓÚk…DÄ4pì©Ç\t¤GËwj9ÔEÄp\\ªÛ\t¼GËÖ«P‚Vë®´Z÷ØÕf?­ŠÁp\000Þ€y`=¯©Ïe¯h8Éœphæ5õ¨¬Á8Ðžðð,¯yM}*eu˜nÔÏAZiƒ¢]¨‹ŠÂ‡4`
8–Ê¤{ðÌT¿þ®¯5õ½¢Qß÷`¿Õë;êWUxþ=ø\0006Õ³:ÀÝZdú·¡>Ô\tÿ‘ npÊû¬1Ó¯~;\000\000\000\000IEND®B`‚";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@themes/capture/assets/chat-quote-line.png";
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
        return new Source("", "@themes/capture/assets/chat-quote-line.png", "/var/www/html/mautic/themes/capture/assets/chat-quote-line.png");
    }
}
