<?php

declare(strict_types=1);

namespace App;

use Smarty\Smarty;

final class View
{
    public function __construct(private Smarty $smarty) {}

    public function render(string $template, array $data = []): void
    {
        foreach ($data as $key => $value)
            $this->smarty->assign($key, $value);

        $this->smarty->assign("currentYear", date("Y"));
        $this->smarty->display($template);
    }
}
