<?php

namespace Tests\Feature;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class NormalizePersianInputTest extends TestCase
{
    public function test_persian_and_arabic_inputs_are_normalized_except_passwords(): void
    {
        Route::post('/_test/normalize', function (Request $request) {
            return response()->json($request->all());
        });

        $this->postJson('/_test/normalize', [
            'name' => 'علي كریمي',
            'mobile' => '۰۹۱۲۳۴۵۶۷۸۹',
            'code' => '١٢٣٤٥',
            'password' => 'رمز۱۲۳ك',
            'nested' => [
                'city' => 'كرمان',
                'zip' => '۹۸۷۶۵',
            ],
        ])
            ->assertOk()
            ->assertExactJson([
                'name' => 'علی کریمی',
                'mobile' => '09123456789',
                'code' => '12345',
                'password' => 'رمز۱۲۳ك',
                'nested' => [
                    'city' => 'کرمان',
                    'zip' => '98765',
                ],
            ]);
    }
}
