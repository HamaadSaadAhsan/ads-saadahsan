<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PortugalLandingPagesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Http::preventStrayRequests();
        Http::fake(['*' => Http::response([], 500)]);
    }

    /**
     * @return array<string, array{string, list<string>}>
     */
    public static function portugalPagesProvider(): array
    {
        return [
            'golden visa' => ['/portugal-golden-visa', ['Completion of qualifying investment', 'Submission of required documentation', 'Government review and compliance verification', 'Issuance of residence permit']],
            'golden visa pakistan' => ['/portugal-golden-visa-pakistan', ['Completion of qualifying investment', 'Preparation and submission of required documentation', 'Government compliance and background checks', 'Issuance of residence permit']],
            'residency by investment' => ['/portugal-residency-by-investment', ['Completion of Qualifying Investment', 'Submission of Required Documentation', 'Government Compliance and Background Checks', 'Issuance of Residence Permit']],
        ];
    }

    /**
     * @param  list<string>  $steps
     */
    #[DataProvider('portugalPagesProvider')]
    public function test_page_places_the_investment_before_the_application(string $uri, array $steps): void
    {
        $response = $this->get($uri);

        $response->assertOk();
        $response->assertSeeInOrder($steps);
        $response->assertSee('10 years');
    }

    /**
     * @return array<string, array{string}>
     */
    public static function noticePagesProvider(): array
    {
        return [
            'golden visa' => ['/portugal-golden-visa'],
            'golden visa pakistan' => ['/portugal-golden-visa-pakistan'],
            'golden visa requirements' => ['/portugal-golden-visa-requirements'],
            'residency by investment' => ['/portugal-residency-by-investment'],
        ];
    }

    #[DataProvider('noticePagesProvider')]
    public function test_page_shows_the_may_2027_rule_change(string $uri): void
    {
        $response = $this->get($uri);

        $response->assertOk();
        $response->assertSeeInOrder(['Program Update:', 'filed after 1 May 2027', 'at least 70%', '€250,000', 'on or before 1 May 2027']);
        $this->assertSame(1, substr_count($response->getContent(), 'class="programme-notice"'));
    }
}
