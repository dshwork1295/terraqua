<?php

namespace Tests\Feature;

use App\ApplicationStatus;
use App\ComplaintStatus;
use App\DocumentStatus;
use App\Filament\Resources\ContentRevisions\Pages\ListContentRevisions;
use App\Filament\Resources\Inquiries\Pages\EditInquiry;
use App\Filament\Resources\PageTranslations\Pages\EditPageTranslation;
use App\InquiryStatus;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\Complaint;
use App\Models\ComplaintEvent;
use App\Models\ContentRevision;
use App\Models\Document;
use App\Models\Inquiry;
use App\Models\InquiryEvent;
use App\Models\MediaAsset;
use App\Models\PageTranslation;
use App\Models\ServiceAttachment;
use App\Models\User;
use App\Models\Vacancy;
use App\PartnershipType;
use App\RevisionStatus;
use App\Services\PrivateUploadService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class P2ServicesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    private function admin(): User
    {
        $user = User::factory()->admin()->create();
        $user->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

        return $user;
    }

    private function publikasi(): User
    {
        $user = User::factory()->publikasi()->create();
        $user->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

        return $user;
    }

    public function test_anonymous_complaint_can_be_tracked_privately(): void
    {
        $response = $this->post('/id/contact/complaints', [
            'category' => 'lingkungan',
            'location' => 'Area tambak blok B',
            'occurred_on' => now()->subDay()->toDateString(),
            'description' => 'Ada genangan air di sekitar saluran tambak yang perlu diperiksa.',
            'anonymous' => '1',
            'privacy' => '1',
        ]);

        $complaint = Complaint::query()->firstOrFail();

        $response->assertRedirect(route('complaints.received', ['locale' => 'id']));
        $this->assertSame(ComplaintStatus::New, $complaint->status);
        $this->assertTrue($complaint->anonymous);
        $this->assertNull($complaint->name);
        $this->assertNotNull($complaint->resolution_due_at);

        $code = session('complaint_code');
        $this->assertNotEmpty($code);

        $this->post('/id/contact/complaints/track', [
            'ticket' => $complaint->ticket_number,
            'code' => $code,
        ])->assertOk()->assertSee($complaint->ticket_number);

        $this->post('/id/contact/complaints/track', [
            'ticket' => $complaint->ticket_number,
            'code' => 'salah',
        ])->assertOk()->assertSee('tidak cocok');
    }

    public function test_tracking_only_shows_approved_public_responses(): void
    {
        $complaint = Complaint::create([
            'ticket_number' => 'TQ-CMP-DEMO-001',
            'access_token_hash' => hash('sha256', 'kode-uji'),
            'category' => 'lingkungan',
            'location' => 'Blok B',
            'description' => 'Deskripsi laporan untuk pengujian tracking.',
            'anonymous' => true,
            'status' => ComplaintStatus::InProgress,
            'privacy_version' => 'v1',
            'consent_at' => now(),
        ]);

        ComplaintEvent::create([
            'complaint_id' => $complaint->id,
            'from_status' => ComplaintStatus::New->value,
            'to_status' => ComplaintStatus::InProgress->value,
            'internal_note' => 'CATATAN INTERNAL RAHASIA',
            'public_response' => 'Laporan sedang diperiksa tim lapangan.',
            'response_approved_at' => now(),
        ]);

        $this->post('/id/contact/complaints/track', [
            'ticket' => $complaint->ticket_number,
            'code' => 'kode-uji',
        ])
            ->assertOk()
            ->assertSee('Laporan sedang diperiksa tim lapangan.')
            ->assertDontSee('CATATAN INTERNAL RAHASIA');
    }

    public function test_tracking_displays_event_time_in_jakarta_timezone(): void
    {
        $complaint = Complaint::create([
            'ticket_number' => 'TQ-CMP-TZ-001',
            'access_token_hash' => hash('sha256', 'kode-zona-waktu'),
            'category' => 'lingkungan',
            'location' => 'Blok D',
            'description' => 'Deskripsi laporan untuk pengujian zona waktu.',
            'anonymous' => true,
            'status' => ComplaintStatus::InProgress,
            'privacy_version' => 'v1',
            'consent_at' => now(),
        ]);

        $event = ComplaintEvent::create([
            'complaint_id' => $complaint->id,
            'from_status' => ComplaintStatus::New->value,
            'to_status' => ComplaintStatus::InProgress->value,
            'public_response' => 'Laporan sedang diperiksa tim lapangan.',
            'response_approved_at' => now(),
        ]);

        $event->forceFill(['created_at' => Carbon::parse('2026-12-09 12:00:00', 'UTC')])->save();

        $this->post('/id/contact/complaints/track', [
            'ticket' => $complaint->ticket_number,
            'code' => 'kode-zona-waktu',
        ])
            ->assertOk()
            ->assertSee('09 Des 2026 19:00');
    }

    public function test_audit_log_displays_timestamps_in_jakarta_timezone(): void
    {
        $admin = $this->admin();

        $auditLog = AuditLog::create([
            'actor_id' => $admin->getKey(),
            'action' => 'test.jakarta_timezone',
            'summary' => 'Pengujian zona waktu tampilan.',
            'request_id' => (string) Str::uuid(),
        ]);

        $auditLog->forceFill(['created_at' => Carbon::parse('2026-12-09 12:00:00', 'UTC')])->save();

        $this->actingAs($admin)
            ->get('/admin/audit-logs')
            ->assertOk()
            ->assertSee('09 Des 2026 19:00:00');
    }

    public function test_publikasi_cannot_access_private_service_data(): void
    {
        $user = $this->publikasi();

        foreach (['/admin/inquiries', '/admin/complaints', '/admin/applications', '/admin/audit-logs'] as $uri) {
            $this->actingAs($user)->get($uri)->assertForbidden();
        }

        $this->actingAs($user)->get('/admin/analytics')->assertForbidden();
    }

    public function test_admin_can_access_service_resources_and_analytics(): void
    {
        $user = $this->admin();

        foreach (['/admin/inquiries', '/admin/complaints', '/admin/applications', '/admin/audit-logs', '/admin/analytics', '/admin/documents', '/admin/vacancies'] as $uri) {
            $this->actingAs($user)->get($uri)->assertOk();
        }
    }

    public function test_admin_forms_for_p2_resources_render(): void
    {
        $admin = $this->admin();
        $vacancy = Vacancy::query()->firstOrFail();
        $application = Application::create([
            'vacancy_id' => $vacancy->id,
            'reference' => 'TQ-JOB-FORM-001',
            'full_name' => 'Pelamar Form',
            'email' => 'form@example.com',
            'phone' => '0812000000',
            'status' => ApplicationStatus::Received,
            'privacy_version' => 'v1',
            'consent_at' => now(),
            'received_at' => now(),
        ]);
        $complaint = Complaint::create([
            'ticket_number' => 'TQ-CMP-FORM-001',
            'access_token_hash' => hash('sha256', 'kode'),
            'category' => 'lingkungan',
            'location' => 'Blok C',
            'description' => 'Deskripsi laporan untuk pengujian form admin.',
            'anonymous' => true,
            'status' => ComplaintStatus::New,
            'privacy_version' => 'v1',
            'consent_at' => now(),
        ]);

        $this->actingAs($admin)->get('/admin/vacancies/create')->assertOk();
        $this->actingAs($admin)->get('/admin/vacancies/'.$vacancy->getRouteKey().'/edit')->assertOk();
        $this->actingAs($admin)->get('/admin/documents/create')->assertOk();
        $this->actingAs($admin)->get('/admin/applications/'.$application->getRouteKey().'/edit')->assertOk();
        $this->actingAs($admin)->get('/admin/complaints/'.$complaint->getRouteKey().'/edit')->assertOk();
        $this->actingAs($admin)->get('/admin/content-revisions')->assertOk();
        $this->actingAs($admin)->get('/admin/sla-policies')->assertOk();
    }

    public function test_application_with_cv_is_stored_privately_and_admin_can_download(): void
    {
        Storage::fake('local');

        $response = $this->post('/id/careers/staff-operasional-tambak/apply', [
            'full_name' => 'Pelamar Uji',
            'email' => 'pelamar@example.com',
            'phone' => '+62 812 0000 0000',
            'domicile' => 'Belitung',
            'experience' => 'Dua tahun di tambak udang.',
            'cv' => UploadedFile::fake()->create('cv.pdf', 120, 'application/pdf'),
            'privacy' => '1',
        ]);

        $application = Application::query()->firstOrFail();

        $response->assertRedirect(route('jobs.received', ['locale' => 'id']));
        $this->assertSame(ApplicationStatus::Received, $application->status);
        $this->assertNotNull($application->cv);
        $this->assertSame('local', $application->cv->disk);
        Storage::disk('local')->assertExists($application->cv->storage_key);

        $admin = $this->admin();
        $this->actingAs($admin)
            ->get(route('applications.cv', ['application' => $application->id]))
            ->assertOk();

        $publikasi = $this->publikasi();
        $this->actingAs($publikasi)
            ->get(route('applications.cv', ['application' => $application->id]))
            ->assertForbidden();
    }

    public function test_closed_vacancy_rejects_applications(): void
    {
        $vacancy = Vacancy::query()->firstOrFail();
        $vacancy->update(['status' => 'closed']);

        $this->post('/id/careers/staff-operasional-tambak/apply', [
            'full_name' => 'Pelamar Uji',
            'email' => 'pelamar@example.com',
            'phone' => '+62 812 0000 0000',
            'cv' => UploadedFile::fake()->create('cv.pdf', 120, 'application/pdf'),
            'privacy' => '1',
        ])->assertNotFound();

        $this->assertSame(0, Application::query()->count());
    }

    public function test_document_download_is_blocked_after_revocation(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('documents/uji.pdf', '%PDF-1.4 test');

        $document = Document::create([
            'title' => 'Dokumen Uji',
            'version' => '1.0',
            'file_path' => 'documents/uji.pdf',
            'status' => DocumentStatus::Published,
            'published_at' => now(),
        ]);

        $this->get('/id/downloads/'.$document->id)->assertOk();
        $this->get('/id/downloads')->assertSee('Dokumen Uji');

        $document->update(['status' => DocumentStatus::Revoked]);

        $this->get('/id/downloads/'.$document->id)->assertNotFound();
        $this->get('/id/downloads')->assertDontSee('Dokumen Uji');
    }

    public function test_publikasi_revision_keeps_live_content_until_admin_publishes(): void
    {
        $publikasi = $this->publikasi();
        $translation = PageTranslation::query()
            ->where('locale', 'id')
            ->whereHas('page', fn ($query) => $query->where('page_key', 'about'))
            ->firstOrFail();

        $liveTitle = $translation->title;

        Livewire::actingAs($publikasi)
            ->test(EditPageTranslation::class, ['record' => $translation->getRouteKey()])
            ->fillForm([
                'title' => 'Judul Revisi Publikasi',
                'slug' => $translation->slug,
                'blocks' => $translation->blocks,
            ])
            ->call('save');

        $revision = ContentRevision::query()->firstOrFail();

        $this->assertSame(RevisionStatus::Review, $revision->status);
        $this->assertSame($liveTitle, $translation->fresh()->title);
        $this->assertTrue(Gate::forUser($publikasi)->denies('approve', $revision));

        $admin = $this->admin();
        $this->assertTrue(Gate::forUser($admin)->allows('approve', $revision));

        Livewire::actingAs($admin)
            ->test(ListContentRevisions::class)
            ->callTableAction('approve', $revision)
            ->callTableAction('publish', $revision->fresh());

        $this->assertSame('Judul Revisi Publikasi', $translation->fresh()->title);
        $this->assertTrue(AuditLog::query()->where('action', 'revision.published')->exists());
    }

    public function test_private_proposal_is_stored_and_only_admin_can_download(): void
    {
        Storage::fake('local');

        $this->post('/id/partnership', [
            'name' => 'Mitra Proposal',
            'company' => 'PT Proposal',
            'email' => 'proposal@example.com',
            'partnership_type' => PartnershipType::BuyerDistributor->value,
            'message' => 'Kami melampirkan proposal kemitraan untuk ditinjau.',
            'privacy' => '1',
            'idempotency_key' => (string) Str::uuid(),
            'proposal' => UploadedFile::fake()->create('proposal.pdf', 200, 'application/pdf'),
        ])->assertSessionHasNoErrors();

        $attachment = ServiceAttachment::query()->firstOrFail();

        $this->actingAs($this->admin())
            ->get(route('private-files.show', ['attachment' => $attachment->id]))
            ->assertOk();

        $this->actingAs($this->publikasi())
            ->get(route('private-files.show', ['attachment' => $attachment->id]))
            ->assertForbidden();
    }

    public function test_inquiry_status_changes_are_logged(): void
    {
        $admin = $this->admin();
        $inquiry = Inquiry::create([
            'reference' => 'TQ-INQ-LOG-001',
            'name' => 'Mitra Log',
            'company' => 'PT Log',
            'email' => 'log@example.com',
            'partnership_type' => PartnershipType::Other,
            'message' => 'Pesan untuk pengujian log status inquiry.',
            'status' => InquiryStatus::New,
            'privacy_version' => 'v1',
            'consent_at' => now(),
        ]);

        Livewire::actingAs($admin)
            ->test(EditInquiry::class, ['record' => $inquiry->getRouteKey()])
            ->fillForm([
                'status' => InquiryStatus::Closed->value,
                'admin_note' => 'Sudah dihubungi.',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame(1, InquiryEvent::query()->where('inquiry_id', $inquiry->id)->count());
        $this->assertTrue(AuditLog::query()->where('action', 'inquiry.updated')->exists());
    }

    public function test_exports_are_admin_only_and_neutralize_formulas(): void
    {
        Inquiry::create([
            'reference' => 'TQ-INQ-EXPORT-001',
            'name' => '=SUM(A1)',
            'company' => 'PT Export',
            'email' => 'export@example.com',
            'partnership_type' => PartnershipType::Other,
            'message' => 'Pesan untuk pengujian ekspor CSV.',
            'status' => InquiryStatus::New,
            'privacy_version' => 'v1',
            'consent_at' => now(),
        ]);

        $admin = $this->admin();
        $response = $this->actingAs($admin)->get(route('exports.inquiries'));
        $response->assertOk();
        $this->assertStringContainsString("'=SUM(A1)", $response->streamedContent());

        $this->actingAs($this->publikasi())->get(route('exports.inquiries'))->assertForbidden();
    }

    public function test_retention_command_removes_expired_records_and_private_files(): void
    {
        Storage::fake('local');

        $inquiry = Inquiry::create([
            'reference' => 'TQ-INQ-OLD-001',
            'name' => 'Lama',
            'company' => 'PT Lama',
            'email' => 'lama@example.com',
            'partnership_type' => PartnershipType::Other,
            'message' => 'Pesan lama yang harus dihapus oleh retensi.',
            'status' => InquiryStatus::Closed,
            'privacy_version' => 'v1',
            'consent_at' => now()->subDays(400),
        ]);
        $inquiry->forceFill(['created_at' => now()->subDays(400), 'updated_at' => now()->subDays(400)])->save();

        app(PrivateUploadService::class)->store(
            UploadedFile::fake()->create('lampiran.pdf', 80, 'application/pdf'),
            $inquiry,
        );

        $media = MediaAsset::query()->where('disk', 'local')->firstOrFail();
        Storage::disk('local')->assertExists($media->storage_key);

        $this->artisan('app:prune-service-data', ['--days' => 365])->assertSuccessful();

        $this->assertSame(0, Inquiry::query()->count());
        Storage::disk('local')->assertMissing($media->storage_key);
        $this->assertTrue(AuditLog::query()->where('action', 'retention.cleanup')->exists());
    }
}
