<?php

namespace App\Exceptions;

use Illuminate\{
    Auth\AuthenticationException,
    Foundation\Exceptions\Handler as ExceptionHandler,
    Routing\Exceptions\UrlGenerationException
};
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Exception;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array
     */
    protected $dontFlash = [
        'password',
        'password_confirmation',
    ];

    /**
     * Report or log an exception.
     *
     * @param  \Throwable  $exception
     * @return void
     *
     * @throws \Exception
     */
    public function report(Throwable $exception)
    {
        parent::report($exception);
    }

    /**
     * Render an exception into an HTTP response.
     * Broken links (404) and missing route parameters are automatically
     * redirected to the localized homepage instead of crashing.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Throwable  $exception
     * @return \Symfony\Component\HttpFoundation\Response
     *
     * @throws \Throwable
     */
    public function render($request, Throwable $exception)
    {
        // Auto-redirect: 404 Not Found -> localized homepage
        if ($exception instanceof NotFoundHttpException) {
            $lang = app()->getLocale() ?: 'ar';
            return redirect('/' . $lang . '/');
        }

        // Auto-redirect: missing required route parameter (e.g. {lang}) -> localized homepage
        if ($exception instanceof UrlGenerationException) {
            $lang = app()->getLocale() ?: 'ar';
            return redirect('/' . $lang . '/');
        }

        return parent::render($request, $exception);
    }

    protected function unauthenticated($request, AuthenticationException $exception)
    {
        if ($request->is('admin') || $request->is('admin/*')) {
            return redirect()->guest('/admin/login');
        }
        if ($request->is('user') || $request->is('user/*')) {
            return redirect()->guest('/user/login');
        }
        return redirect()->guest(route('user.login'));
    }

}
