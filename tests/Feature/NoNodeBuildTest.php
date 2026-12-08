<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\File;
use Tests\TestCase;

class NoNodeBuildTest extends TestCase
{
    public function test_blade_views_do_not_depend_on_vite_or_mix(): void
    {
        foreach (File::allFiles(resource_path('views')) as $view) {
            $contents = $view->getContents();

            $this->assertDoesNotMatchRegularExpression('/@vite\s*\(|\bmix\s*\(|\/build\/manifest/', $contents, $view->getRelativePathname());
        }
    }

    public function test_composer_scripts_never_call_npm(): void
    {
        $scripts = json_decode(File::get(base_path('composer.json')), true)['scripts'];

        $this->assertStringNotContainsString('npm', json_encode($scripts));
    }
}
