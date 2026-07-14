<?php

namespace Tests\Feature;

use Illuminate\Support\ViewErrorBag;
use Tests\TestCase;

class ClienteViewTest extends TestCase
{
    public function test_index_view_handles_null_client_items_without_throwing(): void
    {
        view()->share('errors', new ViewErrorBag());

        $view = view('clientes.index', ['clientes' => [null]]);
        $html = $view->render();

        $this->assertStringContainsString('Nuevo Cliente', $html);
        $this->assertStringContainsString('Clientes', $html);
    }
}
