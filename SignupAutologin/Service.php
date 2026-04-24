<?php

declare(strict_types=1);

namespace Box\Mod\SignupAutologin;

class Service
{
    protected ?\Pimple\Container $di = null;

    public function setDi(\Pimple\Container $di): void
    {
        $this->di = $di;
    }

    public function getDi(): ?\Pimple\Container
    {
        return $this->di;
    }

    public static function onAfterClientSignUp(\Box_Event $event): bool
    {
        // This module adds auto_login to theme forms instead of using hooks
        // Kept for compatibility if hooks are needed elsewhere
        return true;
    }
}