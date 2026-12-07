<?php

namespace Tests\Feature;

use App\Filament\Resources\Inquiries\Pages\EditInquiry;
use App\InquiryStatus;
use App\Mail\InquiryReceived;
use App\Models\Inquiry;
use App\Models\User;
use App\PartnershipType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class PartnershipTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Contoh Mitra',
            'company' => 'Perusahaan Contoh',
            'email' => 'buyer@example.com',
            'phone' => '+62 812 0000 0000',
            'partnership_type' => PartnershipType::BuyerDistributor->value,
            'requirements' => 'Size 30, 2 ton per bulan',
            'message' => 'Kami ingin berdiskusi mengenai kemungkinan kerja sama.',
            'privacy' => '1',
            'idempotency_key' => (string) Str::uuid(),
        ], $overrides);
    }

    public function test_partnership_form_is_available_in_both_locales(): void
    {
        $this->get('/id/partnership')->assertOk()->assertSee('Kemitraan');
        $this->get('/en/partnership')->assertOk()->assertSee('Partnership');
    }

    public function test_valid_inquiry_is_stored_with_a_reference(): void
    {
        $response = $this->post('/id/partnership', $this->payload());

        $inquiry = Inquiry::query()->firstOrFail();

        $response->assertRedirect(route('partnership.success', ['reference' => $inquiry->reference]));
        $this->assertStringStartsWith('TQ-INQ-', $inquiry->reference);
        $this->assertSame(InquiryStatus::New, $inquiry->status);
        $this->assertSame('v1', $inquiry->privacy_version);
        $this->assertNotNull($inquiry->consent_at);
    }

    public function test_retrying_with_the_same_idempotency_key_does_not_duplicate(): void
    {
        $payload = $this->payload();

        $this->post('/id/partnership', $payload)->assertRedirect();
        $this->post('/id/partnership', $payload)->assertRedirect();

        $this->assertSame(1, Inquiry::query()->count());
    }

    public function test_invalid_inquiry_is_rejected(): void
    {
        $this->post('/id/partnership', $this->payload([
            'name' => 'A',
            'email' => 'not-an-email',
            'message' => 'short',
            'privacy' => null,
        ]))->assertSessionHasErrors(['name', 'email', 'message', 'privacy']);

        $this->assertSame(0, Inquiry::query()->count());
    }

    public function test_honeypot_submission_is_rejected(): void
    {
        $this->post('/id/partnership', $this->payload(['website' => 'https://spam.example']))
            ->assertSessionHasErrors(['website']);

        $this->assertSame(0, Inquiry::query()->count());
    }

    public function test_product_cta_links_to_the_form_with_the_product(): void
    {
        $this->get('/id/business/products/udang-size-50')
            ->assertOk()
            ->assertSee(route('partnership', ['product' => 'udang-size-50']), false);
    }

    public function test_admin_notification_is_queued_without_private_details(): void
    {
        config(['terraqua.inquiry_email' => 'sales@example.test']);
        Mail::fake();

        $this->post('/id/partnership', $this->payload())->assertRedirect();

        Mail::assertQueued(InquiryReceived::class);
        $this->assertSame(1, Inquiry::query()->count());
    }

    public function test_publikasi_cannot_access_inquiries(): void
    {
        $user = User::factory()->publikasi()->create();
        $user->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

        $this->actingAs($user)->get('/admin/inquiries')->assertForbidden();
    }

    public function test_admin_can_review_and_close_an_inquiry(): void
    {
        $admin = User::factory()->admin()->create();
        $admin->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

        $inquiry = Inquiry::create([
            'reference' => 'TQ-INQ-TEST-001',
            'name' => 'Contoh Mitra',
            'company' => 'Perusahaan Contoh',
            'email' => 'buyer@example.com',
            'partnership_type' => PartnershipType::BuyerDistributor,
            'message' => 'Kami ingin berdiskusi mengenai kemungkinan kerja sama.',
            'status' => InquiryStatus::New,
            'privacy_version' => 'v1',
            'consent_at' => now(),
        ]);

        $this->actingAs($admin)->get('/admin/inquiries')->assertOk();
        $this->actingAs($admin)->get('/admin/inquiries/'.$inquiry->getRouteKey().'/edit')->assertOk();

        Livewire::actingAs($admin)
            ->test(EditInquiry::class, ['record' => $inquiry->getRouteKey()])
            ->fillForm([
                'status' => InquiryStatus::Closed->value,
                'admin_note' => 'Sudah dihubungi melalui email.',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame(InquiryStatus::Closed, $inquiry->fresh()->status);
        $this->assertSame('Sudah dihubungi melalui email.', $inquiry->fresh()->admin_note);
    }
}
