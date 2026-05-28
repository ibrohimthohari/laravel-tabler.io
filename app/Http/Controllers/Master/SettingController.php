<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Services\SettingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    protected SettingService $settingService;

    public function __construct(SettingService $settingService)
    {
        $this->settingService = $settingService;
    }

    public function index(): View
    {
        $settings = $this->settingService->getGrouped();
        return view('pages.master.settings.index', compact('settings'));
    }

    public function update(Request $request): JsonResponse
    {
        try {
            $settings = $request->except('_token', '_method', 'app_logo', 'app_icon', 'delete_app_logo', 'delete_app_icon');

            // Handle app_logo deletion
            if ($request->input('delete_app_logo') == '1') {
                $oldLogo = $this->settingService->get('app_logo');
                if ($oldLogo) {
                    deleteFile($oldLogo);
                }
                $settings['app_logo'] = '';
            }

            // Handle app_logo file upload
            if ($request->hasFile('app_logo')) {
                $file = $request->file('app_logo');
                $oldLogo = $this->settingService->get('app_logo');
                if ($oldLogo) {
                    deleteFile($oldLogo);
                }
                $path = uploadFile($file, 'settings');
                if ($path) {
                    $settings['app_logo'] = $path;
                }
            }

            // Handle app_icon deletion
            if ($request->input('delete_app_icon') == '1') {
                $oldIcon = $this->settingService->get('app_icon');
                if ($oldIcon) {
                    deleteFile($oldIcon);
                }
                $settings['app_icon'] = '';
            }

            // Handle app_icon file upload
            if ($request->hasFile('app_icon')) {
                $file = $request->file('app_icon');
                $oldIcon = $this->settingService->get('app_icon');
                if ($oldIcon) {
                    deleteFile($oldIcon);
                }
                $path = uploadFile($file, 'settings');
                if ($path) {
                    $settings['app_icon'] = $path;
                }
            }

            $this->settingService->update($settings);
            return $this->respondSuccess(null, 'Settings updated successfully.');
        } catch (\Exception $e) {
            return $this->respondServerError($e);
        }
    }
}
