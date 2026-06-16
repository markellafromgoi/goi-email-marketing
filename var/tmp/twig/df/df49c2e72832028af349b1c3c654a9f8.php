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

/* @themes/attract/assets/icon1.png */
class __TwigTemplate_01bb721584d2fdb67fa743bf8b0baa00 extends Template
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
IHDR\000\000\000 \000\000\000 \000\000\000szzô\000\000\000sRGB\000®Îé\000\000IDATXGíÖOÈLaÇñÏ+BRJ”…² ¤,”l,ü)D”\$(ek£,X°PŠ­…·¤äßBI¤°°yJvR,„sêÜº3ïÜ™;ê•æWÓÜ{ç<ç|ïyç7Ï˜)ÖØ€õ—áŞõ›g€µx\000[ñ²ˆ~¶ãffÑØ{½Bôpã˜ÖRì7ãr/½œÄ™,s<¯Ï¡Èu¢Ñ™³u!êDÜEÉÄ¿p\000×ò~®4à¦çıÍõÑ‘¥ÀŒ,´+3}ÃN<jÉ¼·1;ŸÜAüìDĞ
`îbC&ù„mÏ«Š¤kpóó÷§Ø¯U\000â!Våà÷ØXcÏ/Å,ÎqØ„€Ÿ¤*€%úø½Íâj.®E\t±<ãÃ¨>^¢Ií\000Vâ1¢¡ˆ}ÿ¹fñ\"l^úBV(à·àu9O+ÀzÜÁÜRP,ªï=/Âg!m¡/ù2Ï‹e€XåWKîÖ.¦ğ‹²š\\³\000Xó%3Y9ªÛNéU\000|Ä›×<†‰ªä7ÓÛ#~X\000‘sO+í?p½D[öt¾Ñ©†Y=«˜‹b
n`ï0;íĞP\\G‹Û©\000úŒ\000Fø¿;PöªıV–
‹
«m§uù°\x27ˆãÔ\$Óèfú]~œûëQ¯/
X°uxœãàÚ¤AÿhfLyşTÁy!µÇı™\000\000\000\000IEND®B`‚";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@themes/attract/assets/icon1.png";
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
        return new Source("", "@themes/attract/assets/icon1.png", "/var/www/html/mautic/themes/attract/assets/icon1.png");
    }
}
