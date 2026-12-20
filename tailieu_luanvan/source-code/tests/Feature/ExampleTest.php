<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Test all instructor routes in both Modern and Minimal themes.
     */
    public function test_instructor_pages_return_successful_response(): void
    {
        $urls = [
            '/instructor',
            '/instructor/students',
            '/instructor/courses',
            '/instructor/courses/create',
            '/instructor/courses/1/edit',
            '/instructor/courses/1/curriculum',
            '/instructor/courses/1/preview',
            '/instructor/courses/1/preview?lesson=2',
            '/instructor/quizzes',
            '/instructor/quizzes/1/builder',
            '/instructor/reviews',
            '/instructor/wallet',
            '/instructor/profile',
            '/instructor/courses?status=published',
        ];

        // 1. Test Modern theme (Bản cũ)
        session(['ui_theme' => 'modern']);
        foreach ($urls as $url) {
            $response = $this->get($url);
            $response->assertStatus(200);
        }

        // 2. Test Minimal theme (Bản tinh gọn)
        session(['ui_theme' => 'minimal']);
        foreach ($urls as $url) {
            $response = $this->get($url);
            $response->assertStatus(200);
        }

        // 3. Test theme switch endpoint
        $response = $this->get('/instructor/switch-theme/minimal');
        $response->assertRedirect();
    }
}
