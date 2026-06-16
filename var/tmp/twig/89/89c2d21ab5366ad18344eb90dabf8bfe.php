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

/* @themes/reachout/assets/mail-send-line.png */
class __TwigTemplate_a133c3c23a8fcd3db097dbbf50a6810b extends Template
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
IHDR\000\000\000\000\000\000\000\000\000àw=ø\000\000\000sRGB\000®Îé\000\000MIDATHK½Õ¿+EaÇñ×
V³Â\"‹ü±QÊÂ ¤d62b±[”2˜\$YRşŠLRf£lÄ}ô=·ÛıÕ9×½ÎòœÏçó~>Ï÷{Î)éòQê²¿<b¢C‰î0•¼ª|wÈ<³ùõ®<ciœÁkAà0n0º:À®1‰7Ìâ>\x27\$i’6y4Mâ\"|`1„­8s8Ç\000.±Ğ,AfÒ‡S,á«qİ²‚ôÄ¸šÊö·jÓCl†ë6ökéŞnÜÛÃNœgÍR©A£îÉÀ[åèÑÇXó#¤Õ&íÒuv\$ÑrÄï½N[8_^ñg<;«IVÈÓ(Ó¸BL~bŞ6·H>Y+&ƒô<4YYÛ€ä7¦/-bçªAµ¾èñÿyŠ\\dÎŸjÔĞõÏõÆó,1Çœ†?œºâSŠ¶`aB×?<7;/©Í6\000\000\000\000IEND®B`‚";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@themes/reachout/assets/mail-send-line.png";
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
        return new Source("", "@themes/reachout/assets/mail-send-line.png", "/var/www/html/mautic/themes/reachout/assets/mail-send-line.png");
    }
}
