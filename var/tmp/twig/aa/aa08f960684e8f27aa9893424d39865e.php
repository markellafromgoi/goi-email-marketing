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

/* @themes/capture/assets/lock-fill.png */
class __TwigTemplate_6d395f95a6ea256e105983eb75778c33 extends Template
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
IHDR\000\000\000\000\000\000\000\000\000àw=ø\000\000\000sRGB\000®Îé\000\000IDATHKíÔ¿+†QÆñÏKf¥FfJø«QÊbSlf”™ò/È`°±ø\$a´[ü”Å€ç­óP÷<çxßŞR<ÛyºÏõ½Îuîû4tùktY_`k˜Äx0t‰sìà¡Îd
°ˆ=ôGD°„ã¤°Šİ°ñû8ëéÂù
æÂz­ 1ÀnÑâÙ8Ü(şoâÃ¸¯ÖÅ\000M·Ë8Ä|¢N0‹ulåî0.õ*˜Á).0•xE_á¨·pö–\000àÏ­š!Ñ{MuYÉÖW®1Öáğ5gd¢Ô¨J\x272¾øïÊ§¢üLæ§ı¤²Ímß¶ïà÷n0šk3RWûTt¨ı}{îkÙ6ø‚§1‰Çw\000\000\000\000IEND®B`‚";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@themes/capture/assets/lock-fill.png";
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
        return new Source("", "@themes/capture/assets/lock-fill.png", "/var/www/html/mautic/themes/capture/assets/lock-fill.png");
    }
}
