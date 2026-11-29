<?php

namespace Tests\Feature;

use App\Http\Middleware\CheckBidangAccess;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class BidangAccessTest extends TestCase
{
    public function test_bidang_permissions_for_readers_writers_and_inactive_users(): void
    {
        $writers = [
            '1' => ['pelaksana_pengumpulan', 'pelaksana_pelaporan_perencanaan'],
            '2' => ['pelaksana_pendistribusian', 'pelaksana_pendayagunaan'],
            '3' => ['pelaksana_keuangan', 'pelaksana_pelaporan_keuangan'],
            '4' => ['pelaksana_administrasi'],
        ];

        foreach ($writers as $bidang => $roles) {
            $bidang = (string) $bidang;
            $readers = ['ketua'];
            if ($bidang !== '4') {
                $readers[] = 'waka_' . $bidang;
            }
            if (in_array($bidang, ['1', '2'])) {
                $readers = array_merge($readers, ['waka_3', 'pelaksana_keuangan', 'pelaksana_pelaporan_keuangan']);
            }

            foreach (array_merge($readers, $roles, ['admin']) as $role) {
                foreach (['GET', 'HEAD', 'OPTIONS', 'POST', 'PUT', 'PATCH', 'DELETE'] as $method) {
                    $allowed = in_array($method, ['GET', 'HEAD', 'OPTIONS'])
                        || in_array($role, $roles) || $role === 'admin';
                    $this->assertSame($allowed ? 200 : 403, $this->accessStatus($role, $bidang, $method), "$role $method bidang $bidang");
                }
            }

            $this->assertSame(403, $this->accessStatus('admin', $bidang, 'GET', false));
            $this->assertSame(403, $this->accessStatus('admin', $bidang, 'POST', false));
            $this->assertSame(403, $this->accessStatus(null, $bidang, 'GET'));
            $outsider = $bidang === '4' ? 'pelaksana_pengumpulan' : 'pelaksana_administrasi';
            $this->assertSame(403, $this->accessStatus($outsider, $bidang, 'GET'));
            $this->assertSame(403, $this->accessStatus($outsider, $bidang, 'POST'));
        }
    }

    public function test_all_bidang_write_routes_use_the_access_middleware(): void
    {
        $covered = [];
        foreach (app('router')->getRoutes() as $route) {
            if (!preg_match('/^bidang-([1-4])\//', $route->uri(), $match)
                || !array_intersect(['POST', 'PUT', 'PATCH', 'DELETE'], $route->methods())) {
                continue;
            }

            $this->assertContains('auth', $route->gatherMiddleware(), $route->uri());
            // Multi-bidang flexible tables enforce per-scope division RBAC inside ArsipDataMasterController::authorizeScope().
            if (str_starts_with($route->uri(), 'bidang-2/data-master')) {
                continue;
            }
            $this->assertContains('bidang.access:' . $match[1], $route->gatherMiddleware(), $route->uri());
            $covered[$match[1]] = true;
        }

        $this->assertCount(4, $covered);
    }

    private function accessStatus(?string $role, string $bidang, string $method, bool $active = true): int
    {
        $user = $role === null ? null : new User(['is_active' => $active]);
        $user?->setRelation('role', new Role(['name' => $role]));
        $request = Request::create('/bidang-' . $bidang, $method);
        $request->setUserResolver(fn () => $user);

        try {
            return (new CheckBidangAccess)->handle($request, fn () => new Response(), $bidang)->getStatusCode();
        } catch (HttpException $exception) {
            return $exception->getStatusCode();
        }
    }
}
