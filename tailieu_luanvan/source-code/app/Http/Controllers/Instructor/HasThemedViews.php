<?php

namespace App\Http\Controllers\Instructor;

trait HasThemedViews
{
    /**
     * Render view based on active theme ('modern' or 'minimal')
     */
    protected function themeView(string $view, array $data = [])
    {
        $theme = session('ui_theme', 'minimal'); // Mặc định dùng giao diện Tinh gọn đồng bộ toàn hệ thống
        $fullPath = "instructor.{$theme}.{$view}";
        
        if (view()->exists($fullPath)) {
            return view($fullPath, $data);
        }

        return view("instructor.{$view}", $data);
    }
}
