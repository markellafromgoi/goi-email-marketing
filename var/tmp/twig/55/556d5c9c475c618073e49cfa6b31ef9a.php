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

/* @themes/capture/assets/double-quotes-l.png */
class __TwigTemplate_78a77ec239d7a3bd061288b5a051a279 extends Template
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
IHDR\000\000\000\000\000\000\000\000\000àw=ø\000\000\000sRGB\000®Îé\000\000(IDATHKíÕ±+FQÇñÏd’Å\")ƒÁ(“É&V’MƒáU,ƒM6“’MÙˆÍ!\$Ñ©£ÞœsÜSz\x27ÎvÏóíùÞ~ç>ç¶tyµºÜßßôã¯
qf¹¦ˆV°‹=ìü (r%ÁŽ0›n£4r9Á ®1Ž\x27,á\"Ó¼ŠË\tŽ±sŸÅU!š*î»`·±á&¶
Ík¹d°Žgã¥ ¨åÁ#ÆpAîp#ûòÕr‰ |ë}™·çÎ#ÌCXoè­àAˆ\$Ln­á0j¹Dð€‰‚à±VË%‚}lç˜‹µZ.ŒÆCÈHVãt‡R-—½®§p‚‘Ix^ÄGÇ^Wº‹Âþ¦qƒËBl\\ÓmúëÞ¿ 1Â®Gô\t¬L\x27RÚ_\000\000\000\000IEND®B`‚";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@themes/capture/assets/double-quotes-l.png";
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
        return new Source("", "@themes/capture/assets/double-quotes-l.png", "/var/www/html/mautic/themes/capture/assets/double-quotes-l.png");
    }
}
