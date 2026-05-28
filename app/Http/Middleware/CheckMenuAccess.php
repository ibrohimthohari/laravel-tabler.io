<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Menu;
use App\Repositories\MenuRepository;

class CheckMenuAccess
{
    protected MenuRepository $menuRepository;

    public function __construct(MenuRepository $menuRepository)
    {
        $this->menuRepository = $menuRepository;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();
        
        // If not logged in, pass through (let auth middleware handle it)
        if (!$user) {
            return $next($request);
        }

        $currentPath = trim($request->path(), '/');

        // Exclude root/dashboard, profile, and auth routes
        $excludedPaths = ['', 'dashboard', 'profile', 'logout'];
        foreach ($excludedPaths as $excluded) {
            if ($currentPath === $excluded || str_starts_with($currentPath, $excluded . '/')) {
                return $next($request);
            }
        }

        // Fetch all active menus that have a valid URL/route path (not empty, not '#', and not '/')
        $menus = Menu::active()
            ->whereNotNull('route')
            ->where('route', '!=', '#')
            ->where('route', '!=', '/')
            ->get();

        $matchingMenu = null;
        $maxLength = -1;

        foreach ($menus as $menu) {
            $menuPath = trim($menu->route, '/');
            if ($menuPath === '') {
                continue;
            }

            if ($currentPath === $menuPath || str_starts_with($currentPath, $menuPath . '/')) {
                // Find the most specific (longest) matching menu path
                $len = strlen($menuPath);
                if ($len > $maxLength) {
                    $maxLength = $len;
                    $matchingMenu = $menu;
                }
            }
        }

        // If the path matches a registered menu, check if user has access to it
        if ($matchingMenu) {
            $accessibleMenuIds = $this->menuRepository->getAccessibleMenuIds($user);
            
            if (!in_array($matchingMenu->id, $accessibleMenuIds)) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Anda tidak mempunyai akses ke halaman tersebut'
                    ], 403);
                }

                return redirect()->route('dashboard')
                    ->with('error', 'Anda tidak mempunyai akses ke halaman tersebut');
            }
        }

        return $next($request);
    }
}
