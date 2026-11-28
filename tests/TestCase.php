<?php

namespace Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;
use Override;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    #[Override]
    protected function setUp(): void
    {
        parent::setUp();
        DB::delete("delete from addresses"); // opsional karena sudah menggunakan trait RefrashDatabase
        DB::delete("delete from contacts"); // opsional karena sudah menggunakan trait RefrashDatabase
        DB::delete("delete from users"); // opsional karena sudah menggunakan trait RefrashDatabase
    }
}
