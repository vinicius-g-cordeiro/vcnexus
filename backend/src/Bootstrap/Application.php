<?php

/**
 * @brief
 * @author Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 * @version 1.0
 * @date 2026/09/14
 * @copyright Copyright (c) 2026 - Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 */

declare(strict_types=1);

namespace App\Bootstrap;

use App\Shared\Http\Request;
use App\Shared\Http\Response;
use App\Shared\Events\Container as EventContainer;
use App\Bootstrap\Routing\Router;
use App\Modules\Tenant\Events\TenantRegistered;
use App\Modules\Chat\Controllers\ChatController;
use App\Modules\Users\Controllers\UserController;
use App\Modules\Authentication\Events\UserLoggedIn;
use App\Modules\Tenant\Controllers\TenantController;
use App\Modules\Authentication\Events\UserRegistered;
use App\Shared\Events\Listeners\UserLoggedInListener;
use App\Shared\Events\Listeners\UserRegisteredListener;
use App\Modules\Approval\Controllers\ApprovalController;
use App\Modules\Authorization\Controllers\MenuController;
use App\Modules\Authorization\Controllers\RoleController;
use App\Shared\Events\Listeners\TenantRegisteredListener;
use App\Modules\Documents\Controllers\DocumentsController;
use App\Modules\References\Controllers\ReferencesController;
use App\Modules\Authorization\Controllers\PermissionController;
use App\Modules\Approval\Controllers\ApprovalWorkflowController;
use App\Modules\Organization\Controllers\OrganizationController;
use App\Modules\Authentication\Controllers\AuthenticationController;

final class Application
{

    protected ?Request $request = null;

    public function __construct(private readonly Router $router)
    {
        ini_set('display_errors', '1');
        ini_set('display_startup_errors', '1');
        error_reporting(E_ALL ^ E_USER_ERROR ^ E_USER_WARNING ^ E_USER_NOTICE ^ E_DEPRECATED ^ E_USER_DEPRECATED);

        define('APP_PATH', '/var/www/');
        define('PUBLIC_PATH', 'public/');
        define('BASE_URL', 'http://' . $_SERVER['HTTP_HOST']);
        define('STORAGE_PATH', APP_PATH . 'storage/app/');
        date_default_timezone_set(getenv('APP_TIMEZONE'));
        setlocale(LC_TIME, getenv('APP_LOCALE'), getenv('APP_LOCALE') . '.utf-8', getenv('APP_LOCALE') . '.utf-8');

        /// --------------
        /// REGISTER CONTROLLERS
        /// --------------
        $this->router->registerControllers(
            [
                UserController::class,
                AuthenticationController::class,
                TenantController::class,
                ChatController::class,
                MenuController::class,
                PermissionController::class,
                RoleController::class,
                ReferencesController::class,
                DocumentsController::class,
                ApprovalController::class,
                ApprovalWorkflowController::class,
                OrganizationController::class,
            ]
        );

        $events = EventContainer::getInstance();

        $eventListenerMap = [
            UserRegistered::class => [UserRegisteredListener::class],
            UserLoggedIn::class => [UserLoggedInListener::class],
            TenantRegistered::class => [TenantRegisteredListener::class],
        ];

        foreach($eventListenerMap as $eventClass => $listeners) {
            foreach($listeners as $listener) {
                $events->listen($eventClass, $listener);
            }
        }

        set_error_handler(function (int $errno, string $errstr, string $errfile, int $errline): bool {
            if ($errno === E_DEPRECATED || $errno === E_USER_DEPRECATED) {
                error_log(sprintf(
                    "[PHP DEPRECATED] %s in %s:%d",
                    $errstr,
                    $errfile,
                    $errline
                ));

                return false;
            }

            if ($errno === E_USER_ERROR) {
                error_log(sprintf(
                    "[PHP USER ERROR] %s in %s:%d",
                    $errstr,
                    $errfile,
                    $errline
                ));

                return false;
            }

            error_log(sprintf(
                "[PHP ERROR] %s in %s:%d",
                $errstr,
                $errfile,
                $errline
            ));

            return false;
        });
    }

    public function run(): void
    {
        $this->request = new Request();
        try {
            $this->router->dispatch($this->request);
        } catch (\Throwable $th) {
            // Get a valid HTTP status code not in the 200-399 range, for example avoiding the ADODB error codes which endup throwing 502 bad gateway, so we won't know the real error
            $code = $th->getCode();
            if ($code < 400) {
                $code = 500;
                // log the real error
                @error_log(sprintf("%s - %s %s", __METHOD__, $th->getMessage(), $th->getTraceAsString()), 1);
            } else {
                $code = $th->getCode();
            }
            Response::json(data: null, message: $th->getMessage())->send($code, [], true);
        }
    }
}
