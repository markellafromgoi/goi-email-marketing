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

/* @bundles/CoreBundle/Controller/ThemeController.php */
class __TwigTemplate_3f419386e0d0a83217712152bc86e311 extends Template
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
        yield "<?php

namespace Mautic\\CoreBundle\\Controller;

use Mautic\\CoreBundle\\Exception\\BadConfigurationException;
use Mautic\\CoreBundle\\Exception\\FileNotFoundException;
use Mautic\\CoreBundle\\Form\\Type\\ThemeUploadType;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\Helper\\PathsHelper;
use Mautic\\CoreBundle\\Helper\\ThemeHelperInterface;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\IntegrationsBundle\\Helper\\BuilderIntegrationsHelper;
use Symfony\\Component\\Filesystem\\Exception\\IOException;
use Symfony\\Component\\Form\\FormError;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;

class ThemeController extends FormController
{
    /**
     * @return JsonResponse|Response
     */
    public function indexAction(Request \$request, ThemeHelperInterface \$themeHelper, BuilderIntegrationsHelper \$builderIntegrationsHelper, PathsHelper \$pathsHelper)
    {
        // set some permissions
        \$permissions = \$this->security->isGranted([
            \x27core:themes:view\x27,
            \x27core:themes:create\x27,
            \x27core:themes:edit\x27,
            \x27core:themes:delete\x27,
        ], \x27RETURN_ARRAY\x27);

        if (!\$permissions[\x27core:themes:view\x27]) {
            return \$this->accessDenied();
        }

        \$dir    = \$pathsHelper->getSystemPath(\x27themes\x27, true);
        \$action = \$this->generateUrl(\x27mautic_themes_index\x27);
        \$form   = \$this->formFactory->create(ThemeUploadType::class, [], [\x27action\x27 => \$action]);

        if (\x27POST\x27 === \$request->getMethod()) {
            if (!\$this->isFormCancelled(\$form)) {
                if (\$this->isFormValid(\$form)) {
                    \$fileData = \$form[\x27file\x27]->getData();

                    if (!\$fileData) {
                        \$form->addError(
                            new FormError(
                                \$this->translator->trans(\x27mautic.core.theme.upload.empty\x27, [], \x27validators\x27)
                            )
                        );
                    } else {
                        \$fileName  = InputHelper::filename(\$fileData->getClientOriginalName());
                        \$themeName = basename(\$fileName, \x27.zip\x27);

                        if (!empty(\$fileData)) {
                            \$extension = pathinfo(\$fileName, PATHINFO_EXTENSION);

                            if (\x27zip\x27 === \$extension) {
                                try {
                                    \$fileData->move(\$dir, \$fileName);
                                    \$themeHelper->install(\$dir.\x27/\x27.\$fileName);
                                    \$this->addFlashMessage(\x27mautic.core.theme.installed\x27, [\x27%name%\x27 => \$themeName]);
                                } catch (\\Exception \$e) {
                                    \$form->addError(
                                        new FormError(
                                            \$this->translator->trans(\$e->getMessage(), [], \x27validators\x27)
                                        )
                                    );
                                }
                            } else {
                                \$form->addError(
                                    new FormError(
                                        \$this->translator->trans(\x27mautic.core.not.allowed.file.extension\x27, [\x27%extension%\x27 => \$extension], \x27validators\x27)
                                    )
                                );
                            }
                        } else {
                            \$form->addError(
                                new FormError(
                                    \$this->translator->trans(\x27mautic.dashboard.upload.filenotfound\x27, [], \x27validators\x27)
                                )
                            );
                        }
                    }
                } else {
                    \$form->addError(new FormError(\$form->getErrors(true)));
                }
            }
        }

        return \$this->delegateView([
            \x27viewParameters\x27 => [
                \x27items\x27         => \$themeHelper->getInstalledThemes(\x27all\x27, true, true),
                \x27builders\x27      => \$builderIntegrationsHelper->getBuilderNames(),
                \x27defaultThemes\x27 => \$themeHelper->getDefaultThemes(),
                \x27form\x27          => \$form->createView(),
                \x27permissions\x27   => \$permissions,
                \x27security\x27      => \$this->security,
            ],
            \x27contentTemplate\x27 => \x27@MauticCore/Theme/list.html.twig\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_themes_index\x27,
                \x27mauticContent\x27 => \x27theme\x27,
                \x27route\x27         => \$this->generateUrl(\x27mautic_themes_index\x27),
            ],
        ]);
    }

    /**
     * Download a theme.
     *
     * @return JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    public function downloadAction(Request \$request, ThemeHelperInterface \$themeHelper, string \$objectId)
    {
        \$flashes = [];
        \$error   = false;

        if (!\$this->security->isGranted(\x27core:themes:view\x27)) {
            return \$this->accessDenied();
        }

        \$themeName = \$objectId;
        if (!\$themeHelper->exists(\$themeName)) {
            \$flashes[] = [
                \x27type\x27    => \x27error\x27,
                \x27msg\x27     => \x27mautic.core.theme.error.notfound\x27,
                \x27msgVars\x27 => [\x27%theme%\x27 => \$themeName],
            ];
            \$error = true;
        }

        try {
            \$zipPath = \$themeHelper->zip(\$themeName);
        } catch (\\Exception \$e) {
            \$flashes[] = [
                \x27type\x27 => \x27error\x27,
                \x27msg\x27  => \$e->getMessage(),
            ];
            \$error = true;
        }

        if (!\$error && !\$zipPath) {
            \$flashes[] = [
                \x27type\x27 => \x27error\x27,
                \x27msg\x27  => \x27mautic.core.permission.issue\x27,
            ];
            \$error = true;
        }

        if (\$error) {
            return \$this->postActionRedirect(
                array_merge(\$this->getIndexPostActionVars(), [
                    \x27flashes\x27 => \$flashes,
                ])
            );
        }

        \$response = new Response();
        \$response->headers->set(\x27Content-Type\x27, \x27application/octet-stream\x27);
        \$response->headers->set(\x27Content-Length\x27, (string) filesize(\$zipPath));

        \$stream = \$request->get(\x27stream\x27, 0);

        if (!\$stream) {
            \$response->headers->set(\x27Content-Disposition\x27, \x27attachment;filename=\"\x27.\$themeName.\x27.zip\"\x27);
        }

        \$response->setContent(file_get_contents(\$zipPath));

        return \$response;
    }

    /**
     * Deletes the theme.
     */
    public function deleteAction(Request \$request, ThemeHelperInterface \$themeHelper, string \$objectId): Response
    {
        \$flashes = [];

        \$themeName = \$objectId;
        if (\x27POST\x27 === \$request->getMethod()) {
            \$flashes = \$this->deleteTheme(\$themeHelper, \$themeName);
        }

        return \$this->postActionRedirect(
            array_merge(\$this->getIndexPostActionVars(), [
                \x27flashes\x27 => \$flashes,
            ])
        );
    }

    /**
     * Deletes a group of themes.
     */
    public function batchDeleteAction(Request \$request, ThemeHelperInterface \$themeHelper): Response
    {
        \$flashes = [];
        \$error   = [];

        if (\x27POST\x27 === \$request->getMethod()) {
            \$themeNames = json_decode(\$request->query->get(\x27ids\x27, \x27{}\x27));

            foreach (\$themeNames as \$themeName) {
                \$flash = \$this->deleteTheme(\$themeHelper, \$themeName)[0];

                if (\x27error\x27 === \$flash[\x27type\x27]) {
                    \$error[] = \$flash;
                } else {
                    \$flashes[] = \$flash;
                }
            }

            if (count(\$flashes) > 1) {
                \$flashNumber = count(\$flashes);
                unset(\$flashes);

                \$flashes[] = [
                    \x27type\x27    => \x27notice\x27,
                    \x27msg\x27     => \x27mautic.core.theme.notice.batch_deleted\x27,
                    \x27msgVars\x27 => [
                        \x27%count%\x27 => \$flashNumber,
                    ],
                ];
            }

            if (\$error) {
                \$flashes = array_merge(\$flashes, \$error);
            }
        }

        return \$this->postActionRedirect(
            array_merge(\$this->getIndexPostActionVars(), [
                \x27flashes\x27 => \$flashes,
            ])
        );
    }

    /**
     * Deletes a theme.
     *
     * @return array
     */
    public function deleteTheme(ThemeHelperInterface \$themeHelper, \$themeName)
    {
        \$flashes = [];

        if (!\$themeHelper->exists(\$themeName)) {
            \$flashes[] = [
                \x27type\x27    => \x27error\x27,
                \x27msg\x27     => \x27mautic.core.theme.error.notfound\x27,
                \x27msgVars\x27 => [\x27%theme%\x27 => \$themeName],
            ];
        } elseif (!\$this->security->isGranted(\x27core:themes:delete\x27)) {
            return \$this->accessDenied();
        } elseif (in_array(\$themeName, \$themeHelper->getDefaultThemes())) {
            \$flashes[] = [
                \x27type\x27    => \x27error\x27,
                \x27msg\x27     => \x27mautic.core.theme.cannot.be.removed\x27,
                \x27msgVars\x27 => [\x27%theme%\x27 => \$themeName],
            ];
        } else {
            try {
                \$theme = \$themeHelper->getTheme(\$themeName);
                \$themeHelper->delete(\$themeName);
            } catch (\\Exception \$e) {
                \$flashes[] = [
                    \x27type\x27    => \x27error\x27,
                    \x27msg\x27     => \x27mautic.core.error.delete.error\x27,
                    \x27msgVars\x27 => [\x27%error%\x27 => \$e->getMessage()],
                ];
            }

            \$flashes[] = [
                \x27type\x27    => \x27notice\x27,
                \x27msg\x27     => \x27mautic.core.notice.deleted\x27,
                \x27msgVars\x27 => [
                    \x27%name%\x27 => \$theme->getName(),
                    \x27%id%\x27   => \$themeName,
                ],
            ];
        }

        return \$flashes;
    }

    /**
     * A helper method to keep the code DRY.
     */
    public function getIndexPostActionVars(): array
    {
        return [
            \x27returnUrl\x27       => \$this->generateUrl(\x27mautic_themes_index\x27),
            \x27contentTemplate\x27 => \x27Mautic\\CoreBundle\\Controller\\ThemeController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27mautic_themes_index\x27,
                \x27mauticContent\x27 => \x27theme\x27,
            ],
        ];
    }

    /**
     * Change default theme\x27s visibility.
     */
    public function visibilityAction(string \$objectId, Request \$request, CorePermissions \$corePermissions, ThemeHelperInterface \$themeHelper): Response
    {
        if (!\$corePermissions->isGranted(\x27core:themes:view\x27)) {
            return \$this->accessDenied();
        }

        \$flashes = [];

        if (Request::METHOD_POST === \$request->getMethod()) {
            \$flashes = \$this->visibility(\$objectId, \$themeHelper);
        }

        return \$this->postActionRedirect(
            array_merge(\$this->getIndexPostActionVars(), [
                \x27flashes\x27 => \$flashes,
            ])
        );
    }

    /**
     * @return array<mixed>
     */
    private function visibility(string \$themeName, ThemeHelperInterface \$themeHelper): array
    {
        if (!\$themeHelper->exists(\$themeName)) {
            return [
                [
                    \x27type\x27    => \x27error\x27,
                    \x27msg\x27     => \x27mautic.core.theme.error.notfound\x27,
                    \x27msgVars\x27 => [\x27%theme%\x27 => \$themeName],
                ],
            ];
        }

        if (!in_array(\$themeName, \$themeHelper->getDefaultThemes())) {
            return [
                [
                    \x27type\x27    => \x27error\x27,
                    \x27msg\x27     => \x27mautic.core.theme.cannot.change.visibility\x27,
                    \x27msgVars\x27 => [\x27%theme%\x27 => \$themeName],
                ],
            ];
        }

        \$flashes = [];

        try {
            \$theme = \$themeHelper->getTheme(\$themeName);
            \$themeHelper->toggleVisibility(\$themeName);
            \$flashes[] = [
                \x27type\x27    => \x27notice\x27,
                \x27msg\x27     => \x27mautic.core.theme.visibility.changed\x27,
                \x27msgVars\x27 => [\x27%theme%\x27 => \$theme->getName()],
            ];
        } catch (IOException) {
            \$flashes[] = [
                \x27type\x27    => \x27error\x27,
                \x27msg\x27     => \x27mautic.core.theme.visibility.error\x27,
                \x27msgVars\x27 => [\x27%error%\x27 => \x27Failed to change the theme visibility\x27],
            ];
        } catch (BadConfigurationException) {
            \$flashes[] = [
                \x27type\x27    => \x27error\x27,
                \x27msg\x27     => \x27mautic.core.theme.visibility.error\x27,
                \x27msgVars\x27 => [\x27%error%\x27 => sprintf(\x27Theme %s not configured properly: builder property in the config.json\x27, \$themeName)],
            ];
        } catch (FileNotFoundException) {
            \$flashes[] = [
                \x27type\x27    => \x27error\x27,
                \x27msg\x27     => \x27mautic.core.theme.visibility.error\x27,
                \x27msgVars\x27 => [\x27%error%\x27 => sprintf(\x27Theme %s not found\x27, \$themeName)],
            ];
        }

        return \$flashes;
    }
}
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Controller/ThemeController.php";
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
        return new Source("", "@bundles/CoreBundle/Controller/ThemeController.php", "/var/www/html/mautic/app/bundles/CoreBundle/Controller/ThemeController.php");
    }
}
