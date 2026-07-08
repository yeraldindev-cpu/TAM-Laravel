<?php

namespace Tests\Feature;

use Tests\TestCase;

class MobileAppPageTest extends TestCase
{
    public function test_mobile_app_page_exposes_the_download_link_when_the_apk_exists(): void
    {
        $response = $this->get('/aplicacion-movil');

        $response->assertOk();
        $response->assertSee('Descargar APK');
        $response->assertSee(asset('assets/movil/Tam_v1.6.apk'));
    }
}
