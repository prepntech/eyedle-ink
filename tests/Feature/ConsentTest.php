<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ConsentTest extends TestCase
{
    use RefreshDatabase;

    public function test_submission_is_encrypted_and_the_alert_contains_no_client_details(): void
    {
        config(['consent.alert_to' => 'staff@example.test', 'mail.default' => 'array']);
        $image = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+aXiwAAAAASUVORK5CYII=');

        $this->post(route('consent.store'), [
            'name' => 'Synthetic Client',
            'dob' => '1990-01-01',
            'phone' => '555-0100',
            'email' => 'client@example.test',
            'placement' => 'Upper arm',
            'description' => 'Test design',
            'photos_release' => 'no',
            'signature' => 'Synthetic Client',
            ...array_fill_keys(array_keys(config('consent.statements')), '1'),
            'identification' => UploadedFile::fake()->createWithContent('test.png', $image),
        ])->assertRedirectToRoute('consent.received');

        $record = DB::table('consent_records')->first();
        $this->assertStringNotContainsString('Synthetic Client', $record->answers);
        $this->assertStringNotContainsString(base64_encode($image), $record->identification);
        $messages = Mail::mailer()->getSymfonyTransport()->messages();
        $this->assertCount(1, $messages);
        $message = $messages->first()->getOriginalMessage();
        $this->assertSame('staff@example.test', $message->getTo()[0]->getAddress());
        $this->assertSame('A new Eyedle Ink consent form is available. Sign in to the staff area to view it.', $message->getTextBody());
        $this->assertSame([], $message->getAttachments());

        $this->get(route('staff.record', $record->id))->assertRedirectToRoute('login');
        $this->actingAs(User::factory()->create())->get(route('staff.identification', $record->id))->assertForbidden();
        $this->post(route('staff.logout'))->assertRedirectToRoute('login');
        $staff = User::factory()->create(['is_consent_staff' => true]);
        $this->post(route('staff.login'), ['email' => $staff->email, 'password' => 'password'])->assertRedirectToRoute('staff.records');
        $this->get(route('staff.records'))->assertOk();
        $response = $this->get(route('staff.record', $record->id))->assertOk()->assertSee('Synthetic Client')->assertSee(config('consent.photo_options.no'));
        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
        $this->get(route('staff.download', $record->id))->assertOk()->assertDownload('consent-'.$record->id.'.txt')->assertSee('Synthetic Client')->assertSee(config('consent.photo_options.no'));
        $this->get(route('staff.identification', $record->id))->assertOk()->assertDownload('identification-'.$record->id.'.png')->assertContent($image);
        $this->post(route('staff.logout'))->assertRedirectToRoute('login');
        $this->get(route('staff.download', $record->id))->assertRedirectToRoute('login');
    }

    public function test_validation_does_not_store_or_flash_submitted_personal_information(): void
    {
        $this->get(route('consent.form'))->assertOk()->assertSee('Government-issued photo ID');
        $this->from(route('consent.form'))->post(route('consent.store'), ['name' => 'Unstored Client'])
            ->assertRedirectToRoute('consent.form')->assertSessionHasErrors(['identification', 'signature', 'photos_release', ...array_keys(config('consent.statements'))])
            ->assertSessionMissing('_old_input');
        $this->assertDatabaseCount('consent_records', 0);
    }
}
