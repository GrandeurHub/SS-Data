<?php

namespace Tests\Feature;

use App\Models\DataTable;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** The editable "Available Data Tables" table under Directories: everyone reads, only administrators edit. */
class DataTableTest extends TestCase
{
    use RefreshDatabase;

    private function administrator(): User
    {
        return User::factory()->create(['role' => User::ROLE_ADMINISTRATOR]);
    }

    public function test_the_excel_sheet_is_loaded_when_the_table_is_created(): void
    {
        $this->assertGreaterThan(100, DataTable::count());
        $this->assertSame(1, DataTable::orderBy('no')->first()->no);
    }

    public function test_everyone_can_read_the_table(): void
    {
        $this->getJson('/data-tables')
            ->assertOk()
            ->assertJsonPath('rows.0.no', 1)
            ->assertJsonStructure(['rows' => [['id', 'no', 'title', 'tags', 'earliest', 'latest', 'time_scale',
                'frequency', 'dissemination', 'source', 'date_browsed', 'date_downloaded', 'url', 'remarks']]]);
    }

    public function test_guests_and_clients_cannot_change_the_table(): void
    {
        $row = DataTable::first();
        $client = User::factory()->create();

        $this->postJson('/data-tables', ['title' => 'X'])->assertUnauthorized();
        $this->putJson("/data-tables/{$row->id}", ['title' => 'X'])->assertUnauthorized();
        $this->deleteJson("/data-tables/{$row->id}")->assertUnauthorized();

        $this->actingAs($client)->postJson('/data-tables', ['title' => 'X'])->assertForbidden();
        $this->actingAs($client)->putJson("/data-tables/{$row->id}", ['title' => 'X'])->assertForbidden();
        $this->actingAs($client)->deleteJson("/data-tables/{$row->id}")->assertForbidden();

        $this->assertNotSame('X', $row->fresh()->title);
    }

    public function test_administrator_can_edit_a_cell(): void
    {
        $row = DataTable::first();

        $this->actingAs($this->administrator())
            ->putJson("/data-tables/{$row->id}", ['remarks' => 'Checked again', 'date_browsed' => '2026-12-01'])
            ->assertOk()
            ->assertJsonPath('remarks', 'Checked again')
            ->assertJsonPath('date_browsed', '2026-12-01');

        $this->assertSame('Checked again', $row->fresh()->remarks);
    }

    public function test_a_title_cannot_be_emptied(): void
    {
        $row = DataTable::first();

        $this->actingAs($this->administrator())
            ->putJson("/data-tables/{$row->id}", ['title' => ''])
            ->assertUnprocessable();
    }

    public function test_administrator_can_add_and_delete_a_row(): void
    {
        $admin = $this->administrator();
        $lastNumber = DataTable::max('no');

        $id = $this->actingAs($admin)
            ->postJson('/data-tables', ['title' => 'New data table'])
            ->assertCreated()
            ->assertJsonPath('no', $lastNumber + 1)
            ->json('id');

        $this->actingAs($admin)->deleteJson("/data-tables/{$id}")->assertOk();

        $this->assertSoftDeleted('data_tables', ['id' => $id]);
        $this->assertNotContains($id, collect($this->getJson('/data-tables')->json('rows'))->pluck('id')->all());
    }
}
