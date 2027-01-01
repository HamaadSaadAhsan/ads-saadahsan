<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ProgrammeNoticeTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Http::preventStrayRequests();
        Http::fake(['*' => Http::response([], 500)]);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function caribbeanPagesProvider(): array
    {
        $dominica = 'The Government of Dominica has announced the closure';
        $stLucia = 'The St Lucia Citizenship by Investment Unit has announced';

        return [
            'antigua' => ['/antigua-and-barbuda-citizenship-by-investment', 'The Antigua and Barbuda citizenship by investment program will continue'],
            'st kitts' => ['/st-kitts-citizenship-by-investment', 'The St Kitts and Nevis citizenship by investment program is scheduled'],
            'dominica citizenship by investment' => ['/dominica-citizenship-by-investment', $dominica],
            'citizenship by investment dominica' => ['/citizenship-by-investment-dominica', $dominica],
            'dominica citizenship' => ['/dominica-citizenship', $dominica],
            'dominica passport' => ['/dominica-passport-by-investment', $dominica],
            'st lucia' => ['/st-lucia-citizenship-by-investment', $stLucia],
            'saint lucia' => ['/saint-lucia-citizenship-by-investment', $stLucia],
            'citizenship by investment st lucia' => ['/citizenship-by-investment-st-lucia', $stLucia],
        ];
    }

    #[DataProvider('caribbeanPagesProvider')]
    public function test_caribbean_page_shows_its_closure_notice(string $uri, string $notice): void
    {
        $response = $this->get($uri);

        $response->assertOk();
        $response->assertSeeInOrder(['Program Update:', $notice]);
        $response->assertSee('31 January 2029');
        $response->assertSee('1 January 2030');
        $this->assertSame(1, substr_count($response->getContent(), 'class="programme-notice"'));
    }

    public function test_argentina_page_does_not_promise_a_past_opening_window(): void
    {
        $response = $this->get('/argentina-citizenship-by-investment');

        $response->assertOk();
        $response->assertDontSee('Q4 2026');
        $this->assertSame(3, substr_count($response->getContent(), 'An official opening date for applications has not yet been confirmed.'));
    }

    /**
     * @return array<string, array{string}>
     */
    public static function argentinaInvestorPagesProvider(): array
    {
        return [
            'citizenship by investment' => ['/argentina-citizenship-by-investment'],
            'citizenship requirements' => ['/argentina-citizenship-requirements'],
            'citizenship' => ['/argentina-citizenship'],
            'immigration' => ['/argentina-immigration'],
            'nationality' => ['/argentina-nationality'],
            'argentinian passport' => ['/argentinian-passport'],
        ];
    }

    #[DataProvider('argentinaInvestorPagesProvider')]
    public function test_argentina_page_states_the_investor_residence_rule(string $uri): void
    {
        $response = $this->get($uri);

        $response->assertOk();
        $response->assertSee('before citizenship is granted');
        $response->assertDontSee('regardless of');
    }

    public function test_argentina_pages_state_the_qualifying_amounts(): void
    {
        foreach (['/argentina-citizenship-by-investment', '/argentina-citizenship-requirements'] as $uri) {
            $this->get($uri)->assertSee('US$500,000')->assertSee('US$1,000,000');
        }
    }

    public function test_general_citizenship_page_states_the_caribbean_deadline(): void
    {
        $this->get('/citizenship-by-investment')->assertSee('31 January 2029');
    }
}
