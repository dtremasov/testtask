<?php

declare(strict_types=1);

namespace Core\View;

use Smarty\Exception;
use Smarty\Smarty;

final class View
{
    private readonly Smarty $smarty;

    public function __construct()
    {
        $this->smarty = new Smarty();
        $this->smarty->setTemplateDir(dirname(__DIR__, 2) . '/templates');
        $this->smarty->setCompileDir(sys_get_temp_dir() . '/smarty');
        $this->smarty->setEscapeHtml(true);
    }

    /**
     * @param string $template
     * @param array $data
     * @return string
     * @throws Exception
     */
    public function render(string $template, array $data = []): string
    {
        $template = $this->smarty->createTemplate($template);
        $template->assign($data);

        return $template->fetch();
    }
}
