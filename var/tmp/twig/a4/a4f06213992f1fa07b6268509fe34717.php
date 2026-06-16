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

/* @themes/reachout/assets/map-pin-2-line.png */
class __TwigTemplate_5610c7b53225e151e8e65869f2dca95d extends Template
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
IHDR\000\000\000\000\000\000\000\000\000àw=ø\000\000\000sRGB\000®Îé\000\0003IDATHKµÕIèMqğ1\"Ê‚P„…D+‘!\"¬+‘\$D¢P’\"IVØR(2¦¡ŒKSdˆ2%âwô{ú»İ÷î³pëõzïw~ç;œá¶òŸŸVÿ9¿f\000†a&`0~¤ßpGq¯ÉF\000}±S*TÇb<+‹«0gÑï°×qm1£±]ğ“²²¿pÊ\000ºâ6BÁ1,Àë:*zâ`Ÿ†G‘\tı\t/8Œ¹ØŸ˜-l²\t\$‹æãPš×òN`d¶á)à{“\000í³‚^Š»µ{E€ğz–`O“Éka«°›±µõ\0009
Ü?3j‰1[ğ+q²@ ˜Gí®äø}\\Tğ9±è˜X´+±ç%zä¤³…-1º%åoqQüR€ohƒğ´èÿôÉ÷£_AA´ô«*€Z’°é~!ÁtlÃ—ôYS…óñ8›UOAŒşl¬OJ6şc‘÷&‹°;`©Espor¡?6\tÒ;7EÔn.ÕSĞ:ûÀ<Å3›kÂ¢‹ù»á\$J{år’]±Ë+@j³A}Şh’kg±¢Cf,²¹ïËp¶c>¤å8wŠAÖu,®si“Æò‹[S¸\\cş>‘™ˆ[eª^8¾v.€lÎ­ú)µ4yÙ\$—‘ˆ½:Í@§4ù°.ÙÉ\x27ãj£U)¨İƒ3IE‡üG¬”°åZU—5y\"á‰œ0˜G§U>ÿÉ¦âk.~eòøÏõhœ–qJ\000\000\000\000IEND®B`‚";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@themes/reachout/assets/map-pin-2-line.png";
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
        return new Source("", "@themes/reachout/assets/map-pin-2-line.png", "/var/www/html/mautic/themes/reachout/assets/map-pin-2-line.png");
    }
}
