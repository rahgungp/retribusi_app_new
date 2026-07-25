<?php
namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use App\Models\SecurityEventModel;

/**
 * AuthFilter — Layer 2 (Authentication & Authorization) of the MLSF.
 *
 * Implements the "[Decision] IF Authenticate(U) fails OR U lacks RBAC
 * permission THEN Deny access; Log(...)" branch of Algorithm 1. Every
 * denial is written to security_events so the decision is auditable,
 * not just an implicit redirect.
 */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (!session()->get('logged_in')) {
            $this->deny(
                eventType: 'UNAUTHORIZED_ACCESS',
                description: 'Percobaan akses tanpa sesi login aktif.',
                request: $request,
            );
            return redirect()->to('/login');
        }

        if ($arguments && !in_array(session()->get('role'), $arguments)) {
            $this->deny(
                eventType: 'UNAUTHORIZED_ACCESS',
                description: 'Role "' . session()->get('role') . '" tidak memiliki izin untuk resource ini.',
                request: $request,
                context: ['required_roles' => $arguments, 'user_role' => session()->get('role')],
            );
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak. Role tidak mencukupi.');
        }
    }

    private function deny(string $eventType, string $description, RequestInterface $request, array $context = []): void
    {
        (new SecurityEventModel())->record(
            eventType: $eventType,
            decision: 'DENIED',
            severity: 'high',
            description: $description,
            context: $context,
            userId: session()->get('user_id'),
            ipAddress: method_exists($request, 'getIPAddress') ? $request->getIPAddress() : null,
            requestPath: (string) $request->getUri()->getPath(),
        );
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        $response->setHeader('X-Content-Type-Options', 'nosniff');
        $response->setHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->setHeader('X-XSS-Protection', '1; mode=block');
        $response->setHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->setHeader('Permissions-Policy', 'geolocation=(), camera=(), microphone=()');

        return $response;
    }
}
