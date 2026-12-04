<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class DocumentationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
        $this->admin = User::query()->firstOrFail();
    }

    public function test_public_documentation_page_lists_activities_with_their_drive_gallery(): void
    {
        $this->fakeDriveFolder();

        $activity = Activity::factory()->create([
            'title' => 'Aksi Demo',
            'slug' => 'aksi-demo',
            'description' => 'Aksi mahasiswa menuntut transparansi.',
            'drive_url' => 'https://drive.google.com/drive/folders/1AbCdEfGhIjKlMnOpQrStUvWxYz',
        ]);

        $this->get(route('documentation.index'))
            ->assertOk()
            ->assertSee('Dokumentasi Kegiatan')
            ->assertSee('Aksi Demo')
            ->assertSee('Aksi mahasiswa menuntut transparansi.');

        $this->get(route('documentation.show', $activity))
            ->assertOk()
            ->assertSee('Aksi Demo')
            ->assertSee('2 media')
            ->assertSee('Foto Uji.jpg')
            ->assertSee('Video Uji.mp4')
            ->assertSee('data-type="video"', false)
            ->assertSee('https://drive.google.com/thumbnail?id=1FotoUji1234567890&amp;sz=w1200', false)
            ->assertSee('https://drive.google.com/file/d/1FotoUji1234567890/view', false)
            ->assertSee('https://drive.google.com/file/d/1VideoUji1234567890/view', false)
            ->assertDontSee('Undangan.pdf')
            ->assertDontSee('Buka di Google Drive')
            ->assertDontSee('Foto dimuat langsung dari album Google Drive')
            ->assertDontSee('<iframe', false);
    }

    public function test_detail_page_uses_a_dark_fallback_when_the_drive_folder_cannot_be_loaded(): void
    {
        Http::fake([
            'https://drive.google.com/embeddedfolderview*' => Http::response('Server error', 500),
        ]);

        $activity = Activity::factory()->create([
            'drive_url' => 'https://drive.google.com/drive/folders/1AbCdEfGhIjKlMnOpQrStUvWxYz',
        ]);

        $this->get(route('documentation.show', $activity))
            ->assertOk()
            ->assertSee('Album belum bisa ditampilkan')
            ->assertDontSee('Buka di Google Drive')
            ->assertDontSee('<iframe', false);
    }

    public function test_admin_can_create_update_and_delete_an_activity(): void
    {
        $this->fakeDriveFolder();

        $this->actingAs($this->admin)
            ->post(route('admin.activities.store'), [
                'title' => 'Ospek UII',
                'description' => 'Dokumentasi ospek mahasiswa baru.',
                'drive_url' => 'https://drive.google.com/drive/folders/1AbCdEfGhIjKlMnOpQrStUvWxYz',
                'sort_order' => 1,
            ])
            ->assertRedirect();

        $activity = Activity::query()->where('title', 'Ospek UII')->firstOrFail();

        $this->assertSame('ospek-uii', $activity->slug);
        $this->assertDatabaseHas('activities', [
            'title' => 'Ospek UII',
            'slug' => 'ospek-uii',
        ]);

        $this->get(route('documentation.show', $activity))
            ->assertOk()
            ->assertSee('Dokumentasi ospek mahasiswa baru.');

        $this->actingAs($this->admin)
            ->put(route('admin.activities.update', $activity), [
                'title' => 'Ospek UII 2026',
                'description' => 'Dokumentasi ospek terbaru.',
                'drive_url' => 'https://drive.google.com/drive/folders/1AbCdEfGhIjKlMnOpQrStUvWxYz',
                'sort_order' => 2,
            ])
            ->assertRedirect(route('admin.activities.edit', $activity));

        $this->assertSame('Ospek UII 2026', $activity->fresh()->title);

        $this->actingAs($this->admin)
            ->delete(route('admin.activities.destroy', $activity))
            ->assertRedirect(route('admin.activities.index'));

        $this->assertDatabaseMissing('activities', ['id' => $activity->id]);
    }

    public function test_drive_link_must_point_to_google_drive_and_contain_an_id(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.activities.store'), [
                'title' => 'Kegiatan Tautan Salah',
                'drive_url' => 'https://example.com/folder/foto',
            ])
            ->assertSessionHasErrors('drive_url');

        $this->actingAs($this->admin)
            ->post(route('admin.activities.store'), [
                'title' => 'Kegiatan Tautan Salah',
                'drive_url' => 'https://drive.google.com/drive/folders/',
            ])
            ->assertSessionHasErrors('drive_url');
    }

    private function fakeDriveFolder(): void
    {
        Http::fake([
            'https://drive.google.com/embeddedfolderview*' => Http::response($this->driveFolderHtml(), 200, [
                'Content-Type' => 'text/html; charset=UTF-8',
            ]),
        ]);
    }

    private function driveFolderHtml(): string
    {
        return <<<'HTML'
            <div class="flip-entries">
                <div class="flip-entry">
                    <div class="flip-entry-info">
                        <a href="https://drive.google.com/file/d/1FotoUji1234567890/view?usp=drive_web">
                            <div class="flip-entry-visual">
                                <div class="flip-entry-thumb">
                                    <img src="https://lh3.googleusercontent.com/contoh=s190" alt="JPEG Image">
                                </div>
                            </div>
                            <div class="flip-entry-title">Foto Uji.jpg</div>
                        </a>
                    </div>
                </div>
                <div class="flip-entry">
                    <div class="flip-entry-info">
                        <a href="https://drive.google.com/file/d/1VideoUji1234567890/view?usp=drive_web">
                            <div class="flip-entry-visual">
                                <div class="flip-entry-thumb">
                                    <img src="https://lh3.googleusercontent.com/video=s190" alt="Video">
                                </div>
                            </div>
                            <div class="flip-entry-title">Video Uji.mp4</div>
                        </a>
                    </div>
                </div>
                <div class="flip-entry">
                    <div class="flip-entry-info">
                        <a href="https://drive.google.com/file/d/1Dokumen123456789/view?usp=drive_web">
                            <div class="flip-entry-visual">
                                <div class="flip-entry-thumb">
                                    <img src="https://drive-thirdparty.googleusercontent.com/16/type/application/pdf" alt="">
                                </div>
                            </div>
                            <div class="flip-entry-title">Undangan.pdf</div>
                        </a>
                    </div>
                </div>
            </div>
            HTML;
    }
}
